// @ts-check
const { test, expect } = require( '@playwright/test' );

// Spec: docs/specs/0020-quantity-stepper.md (S0020-AC1 to S0020-AC10, the quantity buttons).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh (Demo product 1 has stock 10, the low-stock laptop has 2).
// Slice 1 covers Pure; the other themes join in later slices.

const slice = [ 'pure' ];
test.skip(
	! slice.includes( process.env.THEME_SLUG || 'pure' ),
	'this theme joins in a later slice'
);

const product = '/product/demo-product-1/';
const lowStock = '/product/sample-low-stock-laptop/';
const minus = '[data-storekit-qty-step="-1"]';
const plus = '[data-storekit-qty-step="1"]';

test( 'S0020-AC1: "+" raises the quantity by the step and fires the change event', async ( {
	page,
} ) => {
	await page.goto( product );
	const input = page.locator( 'form.cart input.qty' );
	await page.evaluate( () => {
		window.__changes = 0;
		document
			.querySelector( 'form.cart input.qty' )
			.addEventListener( 'change', () => window.__changes++ );
	} );
	await expect( input ).toHaveValue( '1' );
	await page.locator( `form.cart ${ plus }` ).click();
	await expect( input ).toHaveValue( '2' );
	expect( await page.evaluate( () => window.__changes ) ).toBe( 1 );
} );

test( 'S0020-AC2: at the minimum "−" is disabled and the value stays', async ( {
	page,
} ) => {
	await page.goto( product );
	const input = page.locator( 'form.cart input.qty' );
	await expect( page.locator( `form.cart ${ minus }` ) ).toBeDisabled();
	await page.locator( `form.cart ${ plus }` ).click();
	await expect( page.locator( `form.cart ${ minus }` ) ).toBeEnabled();
	await page.locator( `form.cart ${ minus }` ).click();
	await expect( input ).toHaveValue( '1' );
	await expect( page.locator( `form.cart ${ minus }` ) ).toBeDisabled();
} );

test( 'S0020-AC3: at the stock limit "+" is disabled and the value never exceeds it', async ( {
	page,
} ) => {
	await page.goto( lowStock );
	const input = page.locator( 'form.cart input.qty' );
	await expect( input ).toHaveAttribute( 'max', '2' );
	await page.locator( `form.cart ${ plus }` ).click();
	await expect( input ).toHaveValue( '2' );
	await expect( page.locator( `form.cart ${ plus }` ) ).toBeDisabled();
	await page.locator( `form.cart ${ plus }` ).click( { force: true } );
	await expect( input ).toHaveValue( '2' );
} );

test( 'S0020-AC4: in the cart the buttons change a line and the update applies it', async ( {
	page,
} ) => {
	await page.goto( product );
	await page.locator( 'button[name="add-to-cart"]' ).click();
	await page.waitForLoadState( 'networkidle' );
	await page.goto( '/cart/' );
	const update = page.locator( 'button[name="update_cart"]' );
	await expect( update ).toBeDisabled();
	await page.locator( `.woocommerce-cart-form ${ plus }` ).click();
	await expect( update ).toBeEnabled();
	await update.click();
	await expect(
		page.locator( '.woocommerce-cart-form input.qty' )
	).toHaveValue( '2' );
	// The form was replaced; the buttons are back on the new one.
	await expect(
		page.locator( `.woocommerce-cart-form ${ plus }` )
	).toHaveCount( 1 );
} );

test( 'S0020-AC5: the sticky bar adds the chosen quantity', async ( {
	page,
} ) => {
	await page.goto( product );
	await page.locator( `form.cart ${ plus }` ).click();
	await page.locator( `form.cart ${ plus }` ).click();
	await page.evaluate( () =>
		window.scrollTo( 0, document.body.scrollHeight )
	);
	await page.locator( '[data-storekit-sticky] button' ).click();
	await page.waitForLoadState( 'networkidle' );
	await page.goto( '/cart/' );
	await expect(
		page.locator( '.woocommerce-cart-form input.qty' )
	).toHaveValue( '3' );
} );
