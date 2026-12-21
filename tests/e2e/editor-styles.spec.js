// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix, isBlock } = require( './theme' );
const {
	createEditorFixture,
	removeEditorFixture,
	LOGIN,
} = require( './editor' );

// Spec: docs/specs/0030-editor-styles.md (S0030-AC1 to S0030-AC4 and AC6). The seeded front page (built from the theme's home patterns) is
// opened on the front end and in the block editor; computed styles are compared.
// Frame styles its editor already (spec 0010) and is skipped. Needs the compose stack for WP-CLI.

test.skip( isBlock, 'Frame loads its stylesheet in the editor already' );

/** @type {{password: string, pageId: number, url: string}} */
let fixture;
test.beforeAll( () => {
	fixture = createEditorFixture();
} );
test.afterAll( () => removeEditorFixture() );

const hero = `.${ prefix }-hero`;

/**
 * Reads computed styles of the first element that matches a selector.
 *
 * @param {import('@playwright/test').Frame} frame    Frame (the page, or the editor canvas).
 * @param {string}                           selector Selector.
 * @param {string[]}                         props    CSS property names.
 */
function styles( frame, selector, props ) {
	return frame.evaluate(
		( [ sel, names ] ) => {
			const el = document.querySelector( sel );
			if ( ! el ) {
				return null;
			}
			const cs = window.getComputedStyle( el );
			return Object.fromEntries(
				names.map( ( n ) => [ n, cs.getPropertyValue( n ) ] )
			);
		},
		[ selector, props ]
	);
}

/**
 * Signs in and opens the test page in the block editor; returns the frame that holds the content.
 *
 * @param {import('@playwright/test').Page} page Page.
 */
async function openEditor( page ) {
	await page.goto( '/wp-login.php' );
	await page.fill( '#user_login', LOGIN );
	await page.fill( '#user_pass', fixture.password );
	await page.click( '#wp-submit' );
	await page.goto(
		`/wp-admin/post.php?post=${ fixture.pageId }&action=edit`
	);
	await page.waitForFunction(
		() =>
			window.wp?.data?.select( 'core/block-editor' )?.getBlockCount() > 0
	);
	await page.evaluate( () => {
		const prefs = window.wp.data.dispatch( 'core/preferences' );
		prefs.set( 'core/edit-post', 'welcomeGuide', false );
		prefs.set( 'core/edit-post', 'fullscreenMode', true );
		prefs.set( 'core', 'isComplementaryAreaVisible', false );
		window.wp.data.dispatch( 'core/edit-post' ).closePublishSidebar?.();
	} );
	await page.setViewportSize( { width: 1280, height: 900 } );
	await page.waitForSelector(
		'iframe[name="editor-canvas"], .editor-styles-wrapper'
	);
	const frame =
		page.frames().find( ( f ) => f.name() === 'editor-canvas' ) ||
		page.mainFrame();
	await frame.waitForSelector( hero );
	// Let fonts and images settle before reading styles.
	await page.waitForTimeout( 800 );
	return frame;
}

// The hero is built differently in each theme (Norm has a mosaic of tiles and no button), so the heading is the
// first heading in the hero and the button is any button the page holds; a probe the site does not have is skipped.
const probes = [
	[ hero, [ 'background-color', 'color' ] ],
	[
		`${ hero } .wp-block-heading`,
		[ 'font-family', 'font-size', 'font-weight', 'color' ],
	],
	[
		'.wp-block-button__link',
		[
			'background-color',
			'color',
			'border-top-left-radius',
			'font-weight',
		],
	],
];

test( 'S0030-AC1: hero colours, heading and button look the same in the editor as on the site', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 1280, height: 900 } );
	await page.goto( fixture.url );
	const front = {};
	for ( const [ sel, props ] of probes ) {
		front[ sel ] = await styles( page.mainFrame(), sel, props );
	}
	expect( front[ hero ], 'the hero on the site' ).not.toBeNull();
	const canvas = await openEditor( page );
	for ( const [ sel, props ] of probes ) {
		if ( front[ sel ] === null ) {
			continue;
		}
		expect(
			await styles( canvas, sel, props ),
			`${ sel } in the editor`
		).toEqual( front[ sel ] );
	}
} );

test( 'S0030-AC2: section padding and the wide width match at 1280px', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 1280, height: 900 } );
	await page.goto( fixture.url );
	const measure = ( frame ) =>
		frame.evaluate( ( sel ) => {
			const section = document.querySelector( sel );
			const cs = window.getComputedStyle( section );
			const wide = section.querySelector( '.alignwide' );
			return {
				paddingTop: cs.paddingTop,
				paddingBottom: cs.paddingBottom,
				wideWidth: wide
					? Math.round( wide.getBoundingClientRect().width )
					: null,
			};
		}, hero );
	const front = await measure( page.mainFrame() );
	const canvas = await openEditor( page );
	const editor = await measure( canvas );
	expect( editor.paddingTop ).toBe( front.paddingTop );
	expect( editor.paddingBottom ).toBe( front.paddingBottom );
	expect(
		Math.abs( editor.wideWidth - front.wideWidth )
	).toBeLessThanOrEqual( 1 );
} );

test( 'S0030-AC3: the editor canvas has the page background and text colour of the theme', async ( {
	page,
} ) => {
	await page.goto( fixture.url );
	const front = await styles( page.mainFrame(), 'body', [
		'background-color',
		'color',
	] );
	const canvas = await openEditor( page );
	const editor = await styles( canvas, '.editor-styles-wrapper', [
		'background-color',
		'color',
	] );
	expect( editor ).toEqual( front );
} );

test( 'S0030-AC4: a public page does not request an editor stylesheet', async ( {
	page,
} ) => {
	const requested = [];
	page.on( 'request', ( r ) => {
		if ( r.url().includes( 'editor' ) && r.url().endsWith( '.css' ) ) {
			requested.push( r.url() );
		}
	} );
	await page.goto( '/' );
	await page.goto( fixture.url );
	await page.waitForLoadState( 'networkidle' );
	expect( requested ).toEqual( [] );
} );

test( 'S0030-AC6: the pattern blocks show no invalid-content warning in the editor', async ( {
	page,
} ) => {
	await page.goto( fixture.url );
	const canvas = await openEditor( page );
	expect( await canvas.locator( '.block-editor-warning' ).count() ).toBe( 0 );
} );
