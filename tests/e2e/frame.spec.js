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
