// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// The search form field and its button share the pill shape. Volt's global input rule used to win over the
// field class (review of 2026-12-17) and gave the field an 8px radius next to a round button.
test( 'the search field has the same pill shape as its button', async ( {
	page,
} ) => {
	test.skip( prefix !== 'volt', 'Only Volt has a pill-shaped search form' );
	await page.goto( '/?s=a' );
	const field = page.locator( '.volt-search__field' ).last();
	await expect( field ).toBeVisible();
	const radius = await field.evaluate( ( el ) =>
		parseFloat( window.getComputedStyle( el ).borderTopLeftRadius )
	);
	expect( radius ).toBeGreaterThanOrEqual( 22 );
} );
