// Sets and removes the site logo from outside the browser (spec 0027). The Customizer needs a signed-in
// administrator, so the tests use WP-CLI through the compose stack, as the seed scripts do. The image is a plain
// PNG generated here, so a wide or a tall logo needs no file in the repository.
const { execFileSync } = require( 'node:child_process' );
const zlib = require( 'node:zlib' );
const path = require( 'node:path' );

const root = path.resolve( __dirname, '..', '..' );

function chunk( type, data ) {
	const body = Buffer.concat( [ Buffer.from( type ), data ] );
	const length = Buffer.alloc( 4 );
	length.writeUInt32BE( data.length );
	const checksum = Buffer.alloc( 4 );
	checksum.writeUInt32BE( zlib.crc32( body ) );
	return Buffer.concat( [ length, body, checksum ] );
}

/**
 * Builds a solid-colour PNG.
 *
 * @param {number} width  Width in pixels.
 * @param {number} height Height in pixels.
 * @return {Buffer} PNG bytes.
 */
function png( width, height ) {
	const header = Buffer.alloc( 13 );
	header.writeUInt32BE( width, 0 );
	header.writeUInt32BE( height, 4 );
	header[ 8 ] = 8; // Bit depth.
	header[ 9 ] = 2; // Colour type: RGB.
	const row = Buffer.concat( [
		Buffer.from( [ 0 ] ), // Filter type: none.
		Buffer.alloc( width * 3, 0x33 ),
	] );
	const pixels = Buffer.concat( Array( height ).fill( row ) );
	return Buffer.concat( [
		Buffer.from( [ 0x89, 0x50, 0x4e, 0x47, 0x0d, 0x0a, 0x1a, 0x0a ] ),
		chunk( 'IHDR', header ),
		chunk( 'IDAT', zlib.deflateSync( pixels ) ),
		chunk( 'IEND', Buffer.alloc( 0 ) ),
	] );
}

function wp( code ) {
	return execFileSync(
		'docker',
		[ 'compose', 'run', '--rm', '-T', 'wpcli', 'wp', 'eval-file', '-' ],
		{ cwd: root, input: code, encoding: 'utf8' }
	);
}

/** Deletes the test logo attachments and clears the theme mod. */
function removeLogo() {
	wp( `<?php
remove_theme_mod( 'custom_logo' );
foreach ( get_posts( array( 'post_type' => 'attachment', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 's' => 'storekit-test-logo' ) ) as $id ) {
	wp_delete_attachment( $id, true );
}
` );
}

/**
 * Uploads a generated PNG and makes it the site logo.
 *
 * @param {number} width  Width in pixels.
 * @param {number} height Height in pixels.
 */
function setLogo( width, height ) {
	removeLogo();
	const data = png( width, height ).toString( 'base64' );
	wp( `<?php
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
$tmp = wp_tempnam( 'storekit-test-logo.png' );
file_put_contents( $tmp, base64_decode( '${ data }' ) );
$id = media_handle_sideload( array( 'name' => 'storekit-test-logo.png', 'tmp_name' => $tmp ), 0 );
if ( is_wp_error( $id ) ) {
	fwrite( STDERR, $id->get_error_message() );
	exit( 1 );
}
set_theme_mod( 'custom_logo', $id );
` );
}

module.exports = { setLogo, removeLogo };
