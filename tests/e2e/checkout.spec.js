// @ts-check
const { test, expect } = require( '@playwright/test' );
const { isBlock, selectors, addToCart } = require( './theme' );

// Spec: docs/specs/0001-theme-pure.md (S0001-AC3); the same specs verify S0002-AC2, S0003-AC2, S0004-AC2 and S0005-AC2 (docs/specs/0002-theme-volt.md, 0003-theme-folio.md, 0004-theme-mart.md, 0005-theme-norm.md) with THEME_SLUG=volt, folio, mart or norm. Needs the demo catalog and the test gateway
// (scripts/seed-demo.sh enables cash on delivery).
test( 'cart -> checkout -> order received', async ( { page } ) => {
	test.skip( isBlock, 'The block theme uses the checkout block (next test)' );
	await page.goto( '/shop/' );
	await addToCart( page, page.locator( selectors.addToCart ).first() );
	await expect( page.locator( selectors.cartCount ).first() ).toHaveText(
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

// Block checkout of the Frame theme (spec 0010, S0010-AC2).
test( 'S0010-AC2: cart block -> checkout block -> order received', async ( {
	page,
} ) => {
	test.skip( ! isBlock, 'Classic themes use the checkout above' );
	await page.goto( '/shop/' );
	await addToCart( page, page.locator( selectors.addToCart ).first() );
	await expect( page.locator( selectors.cartCount ).first() ).toHaveText(
		'1'
	);

	await page.goto( '/cart/' );
	await expect( page.locator( '.wp-block-woocommerce-cart' ) ).toBeVisible();
	await page.locator( '.wc-block-cart__submit-button' ).click();
	await page.waitForURL( /checkout/ );

	await page.fill( '#email', 'test@example.com' );
	// With shipping methods configured the block asks for a shipping address (billing is "same as shipping");
	// without them it asks for the billing address directly.
	const address = await page
		.locator( '#shipping-first_name' )
		.waitFor( { timeout: 5000 } )
		.then(
			() => 'shipping',
			() => 'billing'
		);
	await page.fill( `#${ address }-first_name`, 'Test' );
	await page.fill( `#${ address }-last_name`, 'User' );
	await page.fill( `#${ address }-address_1`, 'Street 1' );
	await page.fill( `#${ address }-city`, 'Kyiv' );
	await page.selectOption( `#${ address }-state`, { index: 1 } );
	await page.fill( `#${ address }-postcode`, '01001' );
	// The checkout block recalculates totals after each address change; place the order when that has settled.
	await page.waitForLoadState( 'networkidle' );
	await page
		.locator( '.wc-block-components-checkout-place-order-button' )
		.click();
	await page.waitForURL( /order-received/ );
	await expect( page.locator( 'body' ) ).toContainText(
		/test@example.com|Test/
	);
} );
