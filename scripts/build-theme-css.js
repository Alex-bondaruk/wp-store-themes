#!/usr/bin/env node
// Builds the stylesheets that Pure, Volt and Folio share (spec 0028).
//
// Sources live in src/classic-css/: shared/<file>.css is written with {{p}} where the class prefix goes, and
// <theme>/<file>.css holds what only that theme has or changes. For every shared file the theme gets
// wp-content/themes/<theme>/assets/css/<file>.css: the shared rules, then the theme's own file, so the theme wins at
// equal specificity.
//
//   node scripts/build-theme-css.js          write the files
//   node scripts/build-theme-css.js --check  write nothing; exit 1 when a committed file is out of date
const fs = require( 'node:fs' );
const path = require( 'node:path' );

const THEMES = [ 'pure', 'volt', 'folio' ];

/**
 * Builds the text of one generated stylesheet.
 *
 * @param {string}  srcDir Sources directory (src/classic-css).
 * @param {string}  theme  Theme slug, also the class prefix.
 * @param {string}  file   File name, for example main.css.
 * @param {boolean} hasOwn Whether the theme has its own file.
 * @return {string} The stylesheet.
 */
function render( srcDir, theme, file, hasOwn ) {
	const shared = fs
		.readFileSync( path.join( srcDir, 'shared', file ), 'utf8' )
		.replaceAll( '{{p}}', theme );
	const sources = `src/classic-css/shared/${ file }${
		hasOwn ? ` and src/classic-css/${ theme }/${ file }` : ''
	}`;
	const header = `/*\n * Generated from ${ sources } by\n * scripts/build-theme-css.js. Do not edit; edit the sources.\n */\n\n`;
	const own = hasOwn
		? '\n' + fs.readFileSync( path.join( srcDir, theme, file ), 'utf8' )
		: '';
	return header + shared.replace( /\n*$/, '\n' ) + own;
}

/**
 * Writes the generated files, or compares them with the committed ones.
 *
 * @param {Object}   options
 * @param {string}   options.srcDir    Sources directory.
 * @param {string}   options.themesDir Directory that holds the theme folders.
 * @param {boolean}  options.check     Compare instead of write.
 * @param {string[]} options.themes    Theme slugs.
 * @return {string[]} Paths (relative to themesDir) that are, or were, out of date.
 */
function build( { srcDir, themesDir, check = false, themes = THEMES } ) {
	const sharedDir = path.join( srcDir, 'shared' );
	const files = fs.existsSync( sharedDir )
		? fs.readdirSync( sharedDir ).filter( ( f ) => f.endsWith( '.css' ) )
		: [];
	const stale = [];
	for ( const theme of themes ) {
		for ( const file of files ) {
			const hasOwn = fs.existsSync( path.join( srcDir, theme, file ) );
			const text = render( srcDir, theme, file, hasOwn );
			const target = path.join( themesDir, theme, 'assets', 'css', file );
			const current = fs.existsSync( target )
				? fs.readFileSync( target, 'utf8' )
				: null;
			if ( current === text ) {
				continue;
			}
			stale.push( path.relative( themesDir, target ) );
			if ( ! check ) {
				fs.mkdirSync( path.dirname( target ), { recursive: true } );
				fs.writeFileSync( target, text );
			}
		}
	}
	return stale;
}

module.exports = { build, THEMES };

if ( require.main === module ) {
	const root = path.resolve( __dirname, '..' );
	const check = process.argv.includes( '--check' );
	const stale = build( {
		srcDir: path.join( root, 'src', 'classic-css' ),
		themesDir: path.join( root, 'wp-content', 'themes' ),
		check,
	} );
	if ( check && stale.length ) {
		process.stderr.write(
			`Out of date (edit src/classic-css, then run npm run build:css):\n${ stale
				.map( ( f ) => `  ${ f }` )
				.join( '\n' ) }\n`
		);
		process.exit( 1 );
	}
	process.stdout.write(
		`${ check ? 'Up to date' : `Wrote ${ stale.length } file(s)` }\n`
	);
}
