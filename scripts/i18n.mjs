// Builds lystral/languages from i18n/<locale>.json: .po, .mo, .l10n.php and the
// per-script JSON files the block editor loads. Run with --list to print every
// source string found in the theme (context and msgid separated by "|").
import { mkdirSync, readFileSync, readdirSync, writeFileSync, existsSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const theme = join( root, 'lystral' );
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

const unquote = ( s ) => s.replace( /\\'/g, "'" ).replace( /\\\\/g, '\\' );

// ---- collect source strings ----
const php = new Set();
const js = {}; // block folder => Set of msgids

const CALL = /(?:esc_html_e|esc_html__|esc_attr__|esc_attr_e|__|_e)\(\s*'((?:[^'\\]|\\.)*)'\s*,\s*'lystral'\s*\)/g;

for ( const file of [ ...files( join( theme, 'inc' ), '.php' ), ...files( join( theme, 'patterns' ), '.php' ), ...files( join( root, 'src' ), '.php' ) ] ) {
	const source = read( file );
	for ( const match of source.matchAll( CALL ) ) {
		php.add( unquote( match[ 1 ] ) );
	}
	// Pattern file headers.
	const title = source.match( /^\s*\*\s*Title:\s*(.+)$/m );
	const description = source.match( /^\s*\*\s*Description:\s*(.+)$/m );
	if ( title && file.includes( 'patterns' ) ) {
		php.add( `Pattern title${ SEP }${ title[ 1 ].trim() }` );
	}
	if ( description && file.includes( 'patterns' ) ) {
		php.add( `Pattern description${ SEP }${ description[ 1 ].trim() }` );
	}
}

const JS_CALL = /__\(\s*(?:'((?:[^'\\]|\\.)*)'|"((?:[^"\\]|\\.)*)")\s*,\s*'lystral'\s*\)/g;

for ( const dir of readdirSync( join( root, 'src', 'blocks' ) ) ) {
	const set = ( js[ dir ] = new Set() );
	for ( const file of files( join( root, 'src', 'blocks', dir ), '.js' ) ) {
		for ( const match of read( file ).replace( /\s+/g, ' ' ).matchAll( JS_CALL ) ) {
			set.add( unquote( match[ 1 ] ?? match[ 2 ] ) );
		}
	}
	const block = JSON.parse( read( join( root, 'src', 'blocks', dir, 'block.json' ) ) );
	php.add( `block title${ SEP }${ block.title }` );
	php.add( `block description${ SEP }${ block.description }` );
	for ( const keyword of block.keywords ?? [] ) {
		php.add( `block keyword${ SEP }${ keyword }` );
	}
}

// theme.json and style variations.
const named = ( list, context ) => ( list ?? [] ).forEach( ( item ) => php.add( `${ context }${ SEP }${ item.title ?? item.name }` ) );

for ( const file of [ join( theme, 'theme.json' ), ...files( join( theme, 'styles' ), '.json' ) ] ) {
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

if ( process.argv.includes( '--list' ) ) {
	console.log( [ ...php ].map( ( s ) => s.replace( SEP, '|' ) ).join( '\n' ) );
	console.log( '--- js ---' );
	for ( const [ dir, set ] of Object.entries( js ) ) {
		console.log( [ ...set ].map( ( s ) => `${ dir }: ${ s }` ).join( '\n' ) );
	}
	process.exit( 0 );
}

// ---- build ----
const out = join( theme, 'languages' );
mkdirSync( out, { recursive: true } );

const phpString = ( s ) => `'${ s.replace( /\\/g, '\\\\' ).replace( /'/g, "\\'" ) }'`;
const poString = ( s ) => `"${ s.replace( /\\/g, '\\\\' ).replace( /"/g, '\\"' ) }"`;

for ( const file of files( join( root, 'i18n' ), '.json' ) ) {
	const locale = file.replace( /^.*[\\/]/, '' ).replace( '.json', '' );
	const map = JSON.parse( read( file ) ); // "context|msgid" or "msgid" => translation
	const lookup = ( key ) => map[ key.replace( SEP, '|' ) ] ?? map[ key.split( SEP ).pop() ];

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

	const header = `Project-Id-Version: Lystral\nLanguage: ${ locale }\nMIME-Version: 1.0\nContent-Type: text/plain; charset=UTF-8\nContent-Transfer-Encoding: 8bit\nPlural-Forms: nplurals=2; plural=(n != 1);\n`;

	// .po
	let po = `msgid ""\nmsgstr ${ poString( header ).replace( /\\n/g, '\\n"\n"' ).replace( /\n""$/, '' ) }\n`;
	for ( const [ key, translation ] of entries ) {
		const [ id, context ] = key.split( SEP ).reverse();
		po += `\n${ context ? `msgctxt ${ poString( context ) }\n` : '' }msgid ${ poString( id ) }\nmsgstr ${ poString( translation ) }\n`;
	}
	writeFileSync( join( out, `${ locale }.po` ), po );

	// .l10n.php
	const messages = entries.map( ( [ key, translation ] ) => `\t\t${ phpString( key ).replace( SEP, "' . \"\\4\" . '" ) } => ${ phpString( translation ) },` ).join( '\n' );
	writeFileSync(
		join( out, `${ locale }.l10n.php` ),
		`<?php\nreturn array(\n\t'domain'       => 'lystral',\n\t'plural-forms' => 'nplurals=2; plural=(n != 1);',\n\t'language'     => '${ locale }',\n\t'messages'     => array(\n${ messages }\n\t),\n);\n`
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
	writeFileSync( join( out, `${ locale }.mo` ), Buffer.concat( [ head, originals, translations, ...chunks ] ) );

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
		writeFileSync(
			join( out, `lystral-${ locale }-lystral-${ dir }-editor-script.json` ),
			JSON.stringify( { domain: 'messages', locale_data: { messages: data } } )
		);
	}

	console.log( `${ locale }: ${ entries.length } strings${ missing.length ? `, ${ missing.length } missing:\n  ${ missing.join( '\n  ' ) }` : '' }` );
}
