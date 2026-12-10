// Packages the lystral/ folder as an installable lystral.zip in the project root.
import { createWriteStream } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import archiver from 'archiver';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const target = join( root, 'lystral.zip' );

const output = createWriteStream( target );
const archive = archiver( 'zip', { zlib: { level: 9 } } );

output.on( 'close', () => console.log( `lystral.zip: ${ ( archive.pointer() / 1024 ).toFixed( 0 ) } KiB` ) );
archive.on( 'error', ( error ) => {
	throw error;
} );

archive.pipe( output );
archive.directory( join( root, 'lystral' ), 'lystral' );
await archive.finalize();
