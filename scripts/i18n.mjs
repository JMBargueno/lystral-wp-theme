// Builds the translation files of the theme and of the companion plugin:
//
// - lystral/languages from i18n/<locale>.json
// - lystral-sliders/languages from i18n/lystral-sliders/<locale>.json
//
// Each gets a .po, .mo and .l10n.php per locale, plus the per-script JSON files the block
// editor loads. Run with --list to print every source string found (context and msgid
// separated by "|").
import { mkdirSync, readFileSync, readdirSync, writeFileSync, existsSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const SEP = '\u0004';

const read = ( file ) => readFileSync( file, 'utf8' );
const files = ( dir, ext ) =>
	existsSync( dir )
		? readdirSync( dir, { withFileTypes: true } ).flatMap( ( entry ) =>
				entry.isDirectory()
					? files( join( dir, entry.name ), ext )
					: entry.name.endsWith( ext )
					? [ join( dir, entry.name ) ]
					: []
		  )
		: [];

// Translation sources of one project: only the .json files directly in the folder, so the
// theme's i18n/ does not pick up the plugin's i18n/lystral-sliders/.
const sources = ( dir ) =>
	existsSync( dir )
		? readdirSync( dir, { withFileTypes: true } )
				.filter( ( entry ) => entry.isFile() && entry.name.endsWith( '.json' ) )
				.map( ( entry ) => join( dir, entry.name ) )
		: [];

const unquote = ( s ) => s.replace( /\\'/g, "'" ).replace( /\\\\/g, '\\' );
const escapeRegExp = ( s ) => s.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );

/**
 * Collects the translatable strings of a project.
 *
 * @param {Object}   project
 * @param {string}   project.domain    Text domain.
 * @param {string[]} project.phpFiles  PHP files to scan.
 * @param {string[]} project.patterns  Pattern files, whose headers are translated too.
 * @param {string}   project.blocksDir Folder with one sub-folder per block (block.json + JS).
 * @param {string[]} project.jsonFiles theme.json and style variations.
 * @param {string[]} project.headers   Main plugin files, whose name and description are translated.
 */
function collect( { domain, phpFiles, patterns = [], blocksDir, jsonFiles = [], headers = [] } ) {
	const php = new Set();

	// Plugin headers that WordPress translates on the Plugins screen.
	for ( const file of headers ) {
		for ( const field of [ 'Plugin Name', 'Description' ] ) {
			const value = read( file ).match( new RegExp( `^\\s*\\*\\s*${ field }:\\s*(.+)$`, 'm' ) );
			if ( value ) {
				php.add( value[ 1 ].trim() );
			}
		}
	}

	const js = {}; // block folder => Set of msgids
	const d = escapeRegExp( domain );

	const CALL = new RegExp( `(?:esc_html_e|esc_html__|esc_attr__|esc_attr_e|__|_e)\\(\\s*'((?:[^'\\\\]|\\\\.)*)'\\s*,\\s*'${ d }'\\s*\\)`, 'g' );
	const JS_CALL = new RegExp( `__\\(\\s*(?:'((?:[^'\\\\]|\\\\.)*)'|"((?:[^"\\\\]|\\\\.)*)")\\s*,\\s*'${ d }'\\s*\\)`, 'g' );

	for ( const file of phpFiles ) {
		const source = read( file );
		for ( const match of source.matchAll( CALL ) ) {
			php.add( unquote( match[ 1 ] ) );
		}
	}

	// Pattern file headers.
	for ( const file of patterns ) {
		const source = read( file );
		const title = source.match( /^\s*\*\s*Title:\s*(.+)$/m );
		const description = source.match( /^\s*\*\s*Description:\s*(.+)$/m );
		if ( title ) {
			php.add( `Pattern title${ SEP }${ title[ 1 ].trim() }` );
		}
		if ( description ) {
			php.add( `Pattern description${ SEP }${ description[ 1 ].trim() }` );
		}
	}

	for ( const dir of readdirSync( blocksDir ) ) {
		const set = ( js[ dir ] = new Set() );
		for ( const file of files( join( blocksDir, dir ), '.js' ) ) {
			for ( const match of read( file ).replace( /\s+/g, ' ' ).matchAll( JS_CALL ) ) {
				set.add( unquote( match[ 1 ] ?? match[ 2 ] ) );
			}
		}
		const block = JSON.parse( read( join( blocksDir, dir, 'block.json' ) ) );
		php.add( `block title${ SEP }${ block.title }` );
		php.add( `block description${ SEP }${ block.description }` );
		for ( const keyword of block.keywords ?? [] ) {
			php.add( `block keyword${ SEP }${ keyword }` );
		}
	}

	// theme.json and style variations.
	const named = ( list, context ) => ( list ?? [] ).forEach( ( item ) => php.add( `${ context }${ SEP }${ item.title ?? item.name }` ) );

	for ( const file of jsonFiles ) {
		const data = JSON.parse( read( file ) );
		const settings = data.settings ?? {};
		if ( data.title ) {
			php.add( `Style variation name${ SEP }${ data.title }` );
		}
		named( settings.color?.palette, 'Color name' );
		named( settings.color?.gradients, 'Gradient name' );
		named( settings.color?.duotone, 'Duotone name' );
		named( settings.typography?.fontSizes, 'Font size name' );
		named( settings.typography?.fontFamilies, 'Font family name' );
		named( settings.spacing?.spacingSizes, 'Space size name' );
		named( settings.shadow?.presets, 'Shadow name' );
		named( data.customTemplates, 'Custom template name' );
		named( data.templateParts, 'Template part name' );
	}

	return { php, js };
}

const phpString = ( s ) => `'${ s.replace( /\\/g, '\\\\' ).replace( /'/g, "\\'" ) }'`;
const poString = ( s ) => `"${ s.replace( /\\/g, '\\\\' ).replace( /"/g, '\\"' ) }"`;

/**
 * Writes .po, .mo, .l10n.php and the editor script JSON files for every locale.
 *
 * @param {Object}   project
 * @param {string}   project.name      Project name for the .po header.
 * @param {string}   project.domain    Text domain.
 * @param {Set}      project.php       Strings used from PHP.
 * @param {Object}   project.js        Block folder => strings used from its scripts.
 * @param {string}   project.i18nDir   Folder with <locale>.json translation sources.
 * @param {string}   project.out       Output folder.
 * @param {Function} project.fileName  ( locale ) => base name of the .po/.mo/.l10n.php files.
 * @param {Function} project.blockName ( dir ) => block name, for the script handle.
 */
function build( { name, domain, php, js, i18nDir, out, fileName, blockName } ) {
	mkdirSync( out, { recursive: true } );

	for ( const file of sources( i18nDir ) ) {
		const locale = file.replace( /^.*[\\/]/, '' ).replace( '.json', '' );
		const map = JSON.parse( read( file ) ); // "context|msgid" or "msgid" => translation
		const lookup = ( key ) => map[ key.replace( SEP, '|' ) ] ?? map[ key.split( SEP ).pop() ];
		const base = fileName( locale );

		const missing = [];
		const entries = [];

		for ( const key of [ ...php ].sort() ) {
			const translation = lookup( key );
			if ( translation ) {
				entries.push( [ key, translation ] );
			} else {
				missing.push( key.replace( SEP, '|' ) );
			}
		}

		const header = `Project-Id-Version: ${ name }\nLanguage: ${ locale }\nMIME-Version: 1.0\nContent-Type: text/plain; charset=UTF-8\nContent-Transfer-Encoding: 8bit\nPlural-Forms: nplurals=2; plural=(n != 1);\n`;

		// .po
		let po = `msgid ""\nmsgstr ${ poString( header ).replace( /\\n/g, '\\n"\n"' ).replace( /\n""$/, '' ) }\n`;
		for ( const [ key, translation ] of entries ) {
			const [ id, context ] = key.split( SEP ).reverse();
			po += `\n${ context ? `msgctxt ${ poString( context ) }\n` : '' }msgid ${ poString( id ) }\nmsgstr ${ poString( translation ) }\n`;
		}
		writeFileSync( join( out, `${ base }.po` ), po );

		// .l10n.php
		const messages = entries.map( ( [ key, translation ] ) => `\t\t${ phpString( key ).replace( SEP, "' . \"\\4\" . '" ) } => ${ phpString( translation ) },` ).join( '\n' );
		writeFileSync(
			join( out, `${ base }.l10n.php` ),
			`<?php\nreturn array(\n\t'domain'       => '${ domain }',\n\t'plural-forms' => 'nplurals=2; plural=(n != 1);',\n\t'language'     => '${ locale }',\n\t'messages'     => array(\n${ messages }\n\t),\n);\n`
		);

		// .mo
		const pairs = [ [ '', header ], ...entries ]
			.map( ( [ k, v ] ) => [ Buffer.from( k, 'utf8' ), Buffer.from( v, 'utf8' ) ] )
			.sort( ( a, b ) => Buffer.compare( a[ 0 ], b[ 0 ] ) );
		const count = pairs.length;
		const tableSize = count * 8;
		let offset = 28 + tableSize * 2;
		const originals = Buffer.alloc( tableSize );
		const translations = Buffer.alloc( tableSize );
		const chunks = [];
		pairs.forEach( ( [ k ], i ) => {
			originals.writeUInt32LE( k.length, i * 8 );
			originals.writeUInt32LE( offset, i * 8 + 4 );
			chunks.push( k, Buffer.from( [ 0 ] ) );
			offset += k.length + 1;
		} );
		pairs.forEach( ( [ , v ], i ) => {
			translations.writeUInt32LE( v.length, i * 8 );
			translations.writeUInt32LE( offset, i * 8 + 4 );
			chunks.push( v, Buffer.from( [ 0 ] ) );
			offset += v.length + 1;
		} );
		const head = Buffer.alloc( 28 );
		head.writeUInt32LE( 0x950412de, 0 );
		head.writeUInt32LE( 0, 4 );
		head.writeUInt32LE( count, 8 );
		head.writeUInt32LE( 28, 12 );
		head.writeUInt32LE( 28 + tableSize, 16 );
		head.writeUInt32LE( 0, 20 );
		head.writeUInt32LE( 28 + tableSize * 2, 24 );
		writeFileSync( join( out, `${ base }.mo` ), Buffer.concat( [ head, originals, translations, ...chunks ] ) );

		// Block editor scripts: one Jed JSON per editor script handle.
		for ( const [ dir, set ] of Object.entries( js ) ) {
			const data = { '': { domain: 'messages', lang: locale, 'plural-forms': 'nplurals=2; plural=(n != 1);' } };
			for ( const id of set ) {
				if ( map[ id ] ) {
					data[ id ] = [ map[ id ] ];
				} else {
					missing.push( `js ${ dir }: ${ id }` );
				}
			}
			const handle = `${ blockName( dir ).replace( '/', '-' ) }-editor-script`;
			writeFileSync(
				join( out, `${ domain }-${ locale }-${ handle }.json` ),
				JSON.stringify( { domain: 'messages', locale_data: { messages: data } } )
			);
		}

		console.log( `${ name } ${ locale }: ${ entries.length } strings${ missing.length ? `, ${ missing.length } missing:\n  ${ missing.join( '\n  ' ) }` : '' }` );
	}
}

// ---- projects ----
const theme = join( root, 'lystral' );
const plugin = join( root, 'lystral-sliders' );
const compare = join( root, 'lystral-compare' );

const projects = [
	{
		name: 'Lystral',
		domain: 'lystral',
		...collect( {
			domain: 'lystral',
			phpFiles: [
				...files( join( theme, 'inc' ), '.php' ),
				...files( join( theme, 'patterns' ), '.php' ),
				...files( join( root, 'src', 'blocks' ), '.php' ),
			],
			patterns: files( join( theme, 'patterns' ), '.php' ),
			blocksDir: join( root, 'src', 'blocks' ),
			jsonFiles: [ join( theme, 'theme.json' ), ...files( join( theme, 'styles' ), '.json' ) ],
		} ),
		i18nDir: join( root, 'i18n' ),
		out: join( theme, 'languages' ),
		fileName: ( locale ) => locale,
		blockName: ( dir ) => `lystral/${ dir }`,
	},
	{
		name: 'Lystral Sliders',
		domain: 'lystral-sliders',
		...collect( {
			domain: 'lystral-sliders',
			phpFiles: [
				...files( join( plugin, 'inc' ), '.php' ),
				join( plugin, 'lystral-sliders.php' ),
				...files( join( root, 'src', 'lystral-sliders' ), '.php' ),
			],
			blocksDir: join( root, 'src', 'lystral-sliders' ),
			headers: [ join( plugin, 'lystral-sliders.php' ) ],
		} ),
		i18nDir: join( root, 'i18n', 'lystral-sliders' ),
		out: join( plugin, 'languages' ),
		fileName: ( locale ) => `lystral-sliders-${ locale }`,
		blockName: ( dir ) => `lystral-sliders/${ dir }`,
	},
	{
		name: 'Lystral Compare',
		domain: 'lystral-compare',
		...collect( {
			domain: 'lystral-compare',
			phpFiles: [
				join( compare, 'lystral-compare.php' ),
				...files( join( root, 'src', 'lystral-compare' ), '.php' ),
			],
			blocksDir: join( root, 'src', 'lystral-compare' ),
			headers: [ join( compare, 'lystral-compare.php' ) ],
		} ),
		i18nDir: join( root, 'i18n', 'lystral-compare' ),
		out: join( compare, 'languages' ),
		fileName: ( locale ) => `lystral-compare-${ locale }`,
		blockName: ( dir ) => `lystral-compare/${ dir }`,
	},
];

if ( process.argv.includes( '--list' ) ) {
	for ( const { name, php, js } of projects ) {
		console.log( `=== ${ name } ===` );
		console.log( [ ...php ].map( ( s ) => s.replace( SEP, '|' ) ).join( '\n' ) );
		console.log( '--- js ---' );
		for ( const [ dir, set ] of Object.entries( js ) ) {
			console.log( [ ...set ].map( ( s ) => `${ dir }: ${ s }` ).join( '\n' ) );
		}
	}
	process.exit( 0 );
}

projects.forEach( build );
