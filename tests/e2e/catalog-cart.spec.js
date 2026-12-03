// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0001-catalog-to-cart.md (criteria S0001-AC1..AC3).
// Needs the demo catalog: run scripts/seed-demo.sh on a local or CI stack first.
test( 'catalog -> add to cart -> cart page', async ( { page } ) => {
	let name = '';
	const counter = page.locator( `.${ prefix }-cart__count` );
	const card = page.locator( 'li.product' ).first();

	await test.step( 'S0001-AC1: the shop lists product cards with names', async () => {
		await page.goto( '/shop/' );
		await expect( card ).toBeVisible();
		name = (
			await card.locator( '.woocommerce-loop-product__title' ).innerText()
		).trim();
		expect( name ).not.toBe( '' );
	} );

	await test.step( 'S0001-AC2: adding updates the header counter without a reload', async () => {
		await expect( counter ).toHaveText( '0' );
		await card.locator( 'a.add_to_cart_button' ).click();
		// The header counter is refreshed by the cart fragment after the AJAX add.
		await expect( counter ).toHaveText( '1' );
	} );

	await test.step( 'S0001-AC3: the cart page lists the product', async () => {
		await page.goto( '/cart/' );
		await expect( page.locator( 'body' ) ).toContainText( name );
	} );
} );
