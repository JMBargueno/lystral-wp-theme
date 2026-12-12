// Packages the theme and the companion plugin as installable zips in the project root:
// lystral.zip (from lystral/), lystral-sliders.zip (from lystral-sliders/) and
// lystral-compare.zip (from lystral-compare/).
import { createWriteStream } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import archiver from 'archiver';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );

const pack = ( folder ) =>
	new Promise( ( resolve, reject ) => {
		const target = join( root, `${ folder }.zip` );
		const output = createWriteStream( target );
		const archive = archiver( 'zip', { zlib: { level: 9 } } );

		output.on( 'close', () => {
			console.log( `${ folder }.zip: ${ ( archive.pointer() / 1024 ).toFixed( 0 ) } KiB` );
			resolve();
		} );
		archive.on( 'error', reject );

		archive.pipe( output );
		archive.directory( join( root, folder ), folder );
		archive.finalize();
	} );

await pack( 'lystral' );
await pack( 'lystral-sliders' );
await pack( 'lystral-compare' );
