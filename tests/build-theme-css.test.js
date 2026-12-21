// Spec: docs/specs/0028-shared-theme-css.md (S0028-AC1 to S0028-AC5). Run with `npm run test:build`.
const test = require( 'node:test' );
const assert = require( 'node:assert/strict' );
const fs = require( 'node:fs' );
const os = require( 'node:os' );
const path = require( 'node:path' );
const { build } = require( '../scripts/build-theme-css' );

const themes = [ 'pure', 'volt', 'folio' ];

/**
 * Creates a sandbox with small sample sources.
 *
 * @return {{src: string, out: string}} Sources and themes directories.
 */
function sandbox() {
	const dir = fs.mkdtempSync( path.join( os.tmpdir(), 'css-build-' ) );
	const src = path.join( dir, 'src' );
	const out = path.join( dir, 'themes' );
	fs.mkdirSync( path.join( src, 'shared' ), { recursive: true } );
	fs.mkdirSync( path.join( src, 'volt' ), { recursive: true } );
	fs.writeFileSync(
		path.join( src, 'shared', 'main.css' ),
		'.{{p}}-header {\n\tcolor: red;\n}\n\n.{{p}}-footer {\n\tcolor: blue;\n}\n'
	);
	fs.writeFileSync(
		path.join( src, 'shared', 'shop.css' ),
		'.{{p}}-shop {\n\tgap: 1px;\n}\n'
	);
	fs.writeFileSync(
		path.join( src, 'volt', 'main.css' ),
		'.volt-header {\n\tcolor: black;\n}\n'
	);
	return { src, out };
}

const read = ( out, theme, file ) =>
	fs.readFileSync( path.join( out, theme, 'assets', 'css', file ), 'utf8' );

test( 'S0028-AC1: every theme gets every shared file and a second run changes nothing', () => {
	const { src, out } = sandbox();
	const first = build( { srcDir: src, themesDir: out, themes } );
	assert.equal( first.length, 6 );
	for ( const theme of themes ) {
		assert.ok( read( out, theme, 'main.css' ) );
		assert.ok( read( out, theme, 'shop.css' ) );
	}
	assert.deepEqual( build( { srcDir: src, themesDir: out, themes } ), [] );
} );

test( 'S0028-AC2: the prefix is filled in and no other theme prefix appears', () => {
	const { src, out } = sandbox();
	build( { srcDir: src, themesDir: out, themes } );
	for ( const theme of themes ) {
		const css = read( out, theme, 'main.css' );
		assert.ok( ! css.includes( '{{p}}' ) );
		assert.ok( css.includes( `.${ theme }-header` ) );
		for ( const other of themes.filter( ( t ) => t !== theme ) ) {
			assert.ok(
				! css.includes( `.${ other }-` ),
				`${ theme } holds a ${ other } class`
			);
		}
	}
} );

test( 'S0028-AC3: the theme file comes after the shared rules', () => {
	const { src, out } = sandbox();
	build( { srcDir: src, themesDir: out, themes } );
	const css = read( out, 'volt', 'main.css' );
	assert.ok(
		css.indexOf( 'color: red' ) < css.indexOf( 'color: black' ),
		'the Volt override must follow the shared rule'
	);
	assert.ok( ! read( out, 'pure', 'main.css' ).includes( 'color: black' ) );
} );

test( 'S0028-AC4: --check fails on a hand edit and names the file, and writes nothing', () => {
	const { src, out } = sandbox();
	build( { srcDir: src, themesDir: out, themes } );
	const target = path.join( out, 'folio', 'assets', 'css', 'shop.css' );
	fs.appendFileSync( target, '.hand { edit: 1; }\n' );
	const stale = build( {
		srcDir: src,
		themesDir: out,
		themes,
		check: true,
	} );
	assert.deepEqual( stale, [
		path.join( 'folio', 'assets', 'css', 'shop.css' ),
	] );
	assert.ok( fs.readFileSync( target, 'utf8' ).includes( '.hand' ) );
	// A changed source without a rebuild is caught the same way.
	build( { srcDir: src, themesDir: out, themes } );
	fs.appendFileSync(
		path.join( src, 'shared', 'shop.css' ),
		'.{{p}}-new {\n\tgap: 2px;\n}\n'
	);
	assert.equal(
		build( { srcDir: src, themesDir: out, themes, check: true } ).length,
		3
	);
} );

test( 'S0028-AC5: a generated file starts by saying it is generated and names its sources', () => {
	const { src, out } = sandbox();
	build( { srcDir: src, themesDir: out, themes } );
	const volt = read( out, 'volt', 'main.css' );
	assert.match( volt, /^\/\*\n \* Generated from / );
	assert.ok(
		volt.slice( 0, 250 ).includes( 'src/classic-css/shared/main.css' )
	);
	assert.ok(
		volt.slice( 0, 250 ).includes( 'src/classic-css/volt/main.css' )
	);
	assert.ok( volt.slice( 0, 250 ).includes( 'Do not edit' ) );
	const pure = read( out, 'pure', 'main.css' );
	assert.ok( ! pure.slice( 0, 250 ).includes( 'classic-css/pure' ) );
} );
