// @ts-check
const { test, expect } = require( '@playwright/test' );
const { isBlock, selectors, addToCart } = require( './theme' );

// Spec: docs/specs/0001-catalog-to-cart.md (criteria S0001-AC1..AC3); S0010-AC2 for the block theme Frame (selectors in theme.js).
// Needs the demo catalog: run scripts/seed-demo.sh on a local or CI stack first.
test( 'catalog -> add to cart -> cart page', async ( { page } ) => {
	let name = '';
	const counter = page.locator( selectors.cartCount ).first();
	// The first demo product may be out of stock, so take the first card that can be added.
	const card = page
		.locator( selectors.productCard )
		.filter( { has: page.locator( selectors.addToCart ) } )
		.first();

	await test.step( 'S0001-AC1: the shop lists product cards with names', async () => {
		await page.goto( '/shop/' );
		await expect( card ).toBeVisible();
		name = (
			await card.locator( selectors.productTitle ).innerText()
		).trim();
		expect( name ).not.toBe( '' );
	} );

	await test.step( 'S0001-AC2: adding updates the header counter without a reload', async () => {
		if ( ! isBlock ) {
			await expect( counter ).toHaveText( '0' );
		}
		await addToCart( page, card.locator( selectors.addToCart ) );
		// The header counter is refreshed by the cart fragment after the AJAX add.
		await expect( counter ).toHaveText( '1' );
	} );

	await test.step( 'S0001-AC3: the cart page lists the product', async () => {
		await page.goto( '/cart/' );
		await expect( page.locator( 'body' ) ).toContainText( name );
	} );
} );
