// Copies the variable woff2 files the theme bundles from @fontsource into lystral/assets/fonts.
import { copyFileSync, mkdirSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const out = join( root, 'lystral', 'assets', 'fonts' );

mkdirSync( out, { recursive: true } );

for ( const family of [ 'manrope', 'outfit' ] ) {
	for ( const subset of [ 'latin', 'latin-ext' ] ) {
		const file = `${ family }-${ subset }-wght-normal.woff2`;
		copyFileSync(
			join( root, 'node_modules', '@fontsource-variable', family, 'files', file ),
			join( out, file )
		);
		console.log( `copied ${ file }` );
	}
}
