// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0010-block-theme.md (S0010-AC1, first slice: the block theme shell and the home page).
// Runs only with THEME_SLUG=frame; the other pages join pages.spec.js in later slices. Needs scripts/seed-pages.sh.
test.skip( prefix !== 'frame', 'Block theme only' );

test( 'S0010-AC1: the home page renders the block header, hero and footer', async ( {
	page,
} ) => {
	const response = await page.goto( '/' );
	expect( response?.status() ).toBe( 200 );
	await expect( page.locator( '.frame-header' ) ).toBeVisible();
	await expect( page.locator( '.frame-hero' ) ).toBeVisible();
	await expect( page.locator( '.frame-footer' ) ).toBeVisible();
	await expect(
		page.locator( '.frame-header .wc-block-mini-cart' )
	).toBeVisible();
} );

test( 'the header stays at the top of the viewport while the page scrolls', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 1280, height: 600 } );
	await page.goto( '/shop/' );
	await page.evaluate( () => window.scrollTo( 0, 500 ) );
	await expect
		.poll( () =>
			page.evaluate( () =>
				Math.round(
					document
						.querySelector( '.frame-header' )
						.getBoundingClientRect().top
				)
			)
		)
		.toBe( 0 );
} );

test( 'every navigation landmark has its own readable name', async ( {
	page,
} ) => {
	await page.goto( '/' );
	const labels = await page.evaluate( () =>
		[ ...document.querySelectorAll( 'nav' ) ].map( ( nav ) =>
			( nav.getAttribute( 'aria-label' ) || '' ).trim()
		)
	);
	expect( labels.length ).toBeGreaterThanOrEqual( 4 );
	for ( const label of labels ) {
		expect( label ).toMatch( /\p{L}{3,}/u );
		expect( label ).not.toMatch( /\s\d+$/ );
	}
	expect( new Set( labels ).size ).toBe( labels.length );
} );

test( 'S0010-AC3: the home page has no horizontal scroll at 390 px', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( '/' );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( overflow ).toBe( false );
} );

const pages = require( './pages-list' );

for ( const path of pages ) {
	test( `S0010-AC1: ${ path } prints no PHP notice or warning`, async ( {
		page,
	} ) => {
		await page.goto( path );
		const text = await page.locator( 'body' ).innerText();
		expect( text ).not.toMatch(
			/(Notice|Warning|Deprecated|Fatal error):/
		);
	} );
}
