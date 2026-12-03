// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0001-theme-pure.md (S0001-AC3); the same specs verify S0002-AC2, S0003-AC2, S0004-AC2 and S0005-AC2 (docs/specs/0002-theme-volt.md, 0003-theme-folio.md, 0004-theme-mart.md, 0005-theme-norm.md) with THEME_SLUG=volt, folio, mart or norm. Needs the demo catalog and the test gateway
// (scripts/seed-demo.sh enables cash on delivery).
test( 'cart -> classic checkout -> order received', async ( { page } ) => {
	await page.goto( '/shop/' );
	await page.locator( 'li.product a.add_to_cart_button' ).first().click();
	await expect( page.locator( `.${ prefix }-cart__count` ) ).toHaveText(
		'1'
	);

	await test.step( 'S0001-AC3: the classic checkout form renders', async () => {
		await page.goto( '/checkout/' );
		await expect( page.locator( 'form.checkout' ) ).toBeVisible();
		await expect( page.locator( '#place_order' ) ).toBeVisible();
	} );

	await test.step( 'S0001-AC3: an order is placed with the test gateway', async () => {
		await page.fill( '#billing_first_name', 'Test' );
		await page.fill( '#billing_last_name', 'User' );
		await page.fill( '#billing_address_1', 'Street 1' );
		await page.fill( '#billing_city', 'Kyiv' );
		await page.selectOption( '#billing_state', { index: 1 } );
		await page.fill( '#billing_postcode', '01001' );
		await page.fill( '#billing_phone', '+380501234567' );
		await page.fill( '#billing_email', 'test@example.com' );
		// WooCommerce refreshes the order review after each field change; wait for it to settle.
		await expect( page.locator( '.blockUI' ) ).toHaveCount( 0 );
		await page.locator( '#place_order' ).click();
		await page.waitForURL( /order-received/ );
		await expect( page.locator( '.woocommerce-order' ) ).toBeVisible();
	} );
} );
