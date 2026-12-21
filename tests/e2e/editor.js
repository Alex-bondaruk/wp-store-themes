// Opens the block editor from outside WordPress (spec 0030). The editor needs a signed-in administrator, so the test
// creates a temporary one through WP-CLI (compose stack), with a random password that is never printed or stored.
// It edits the seeded front page (built from the theme's home patterns), which the front end renders without a
// container, as the editor canvas does. removeEditorFixture() deletes the user.
const { execFileSync } = require( 'node:child_process' );
const crypto = require( 'node:crypto' );
const path = require( 'node:path' );

const root = path.resolve( __dirname, '..', '..' );
const LOGIN = 'storekit-e2e-editor';

function wp( code ) {
	return execFileSync(
		'docker',
		[ 'compose', 'run', '--rm', '-T', 'wpcli', 'wp', 'eval-file', '-' ],
		{ cwd: root, input: code, encoding: 'utf8' }
	);
}

/** Deletes the temporary administrator. */
function removeEditorFixture() {
	wp( `<?php
require_once ABSPATH . 'wp-admin/includes/user.php';
$user = get_user_by( 'login', '${ LOGIN }' );
if ( $user ) {
	wp_delete_user( $user->ID );
}
` );
}

/**
 * Creates the temporary administrator and finds the front page.
 *
 * @return {{password: string, pageId: number, url: string}} What the test needs to sign in and open the page.
 */
function createEditorFixture() {
	removeEditorFixture();
	const password = crypto.randomBytes( 18 ).toString( 'base64url' );
	const out = wp( `<?php
$page = (int) get_option( 'page_on_front' );
$user = wp_insert_user( array(
	'user_login' => '${ LOGIN }',
	'user_pass'  => '${ password }',
	'user_email' => 'storekit-e2e@example.invalid',
	'role'       => 'administrator',
) );
if ( is_wp_error( $user ) || ! $page ) {
	fwrite( STDERR, 'fixture failed' );
	exit( 1 );
}
echo wp_json_encode( array( 'pageId' => $page, 'url' => home_url( '/' ) ) );
` );
	const json = JSON.parse( out.trim().split( '\n' ).pop() );
	return { password, pageId: json.pageId, url: json.url };
}

module.exports = { createEditorFixture, removeEditorFixture, LOGIN };
