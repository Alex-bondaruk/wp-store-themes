// @ts-check
const { test, expect } = require( '@playwright/test' );
const { isBlock } = require( './theme' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

// Spec: docs/specs/0020-quantity-stepper.md (S0020-AC1 to S0020-AC10, the quantity buttons).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh (Demo product 1 has stock 10, the low-stock laptop has 2).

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
	test.skip( isBlock, 'The block cart has its own stepper' );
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
		page.locator(
			isBlock
				? '.wc-block-components-quantity-selector__input'
				: '.woocommerce-cart-form input.qty'
		)
	).toHaveValue( '3' );
} );

test( 'S0020-AC6: the controls have names, a labelled group and no serious axe violations', async ( {
	page,
} ) => {
	await page.goto( product );
	await expect( page.locator( `form.cart ${ minus }` ) ).toHaveAccessibleName(
		/\S/
	);
	await expect( page.locator( `form.cart ${ plus }` ) ).toHaveAccessibleName(
		/\S/
	);
	await expect( page.locator( 'form.cart .quantity' ) ).toHaveAttribute(
		'role',
		'group'
	);
	await expect( page.locator( 'form.cart .quantity' ) ).toHaveAttribute(
		'aria-label',
		/\S/
	);
	const results = await new AxeBuilder( { page } )
		.include( 'form.cart .quantity' )
		.analyze();
	const bad = results.violations.filter( ( v ) =>
		[ 'serious', 'critical' ].includes( v.impact || '' )
	);
	expect( bad.map( ( v ) => v.id ) ).toEqual( [] );
} );

test( 'S0020-AC7: each button is at least 44px, also at 390px without horizontal scroll', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( product );
	for ( const sel of [ minus, plus ] ) {
		const box = await page.locator( `form.cart ${ sel }` ).boundingBox();
		expect( box.width ).toBeGreaterThanOrEqual( 44 );
		expect( box.height ).toBeGreaterThanOrEqual( 44 );
	}
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( overflow ).toBe( false );
} );

test( 'S0020-AC8: with JavaScript off the number field is plain and works', async ( {
	browser,
	baseURL,
} ) => {
	const context = await browser.newContext( {
		javaScriptEnabled: false,
		baseURL,
	} );
	const page = await context.newPage();
	await page.goto( product );
	await expect( page.locator( 'form.cart input.qty' ) ).toBeVisible();
	await expect( page.locator( '[data-storekit-qty-step]' ) ).toHaveCount( 0 );
	await page.locator( 'form.cart input.qty' ).fill( '3' );
	await expect( page.locator( 'form.cart input.qty' ) ).toHaveValue( '3' );
	await context.close();
} );

test( 'S0020-AC9: the script is local and deferred, and adds no external request or cookie', async ( {
	page,
	baseURL,
} ) => {
	const external = [];
	page.on( 'request', ( r ) => {
		if (
			! /^(data|blob|about):/.test( r.url() ) &&
			! r.url().startsWith( baseURL || '' )
		) {
			external.push( r.url() );
		}
	} );
	await page.goto( product );
	const script = page.locator( 'script[src*="quantity-stepper.js"]' );
	await expect( script ).toHaveCount( 1 );
	await expect( script ).toHaveAttribute( 'defer', /.*/ );
	expect( external ).toEqual( [] );
	const names = ( await page.context().cookies() ).map( ( c ) => c.name );
	expect( names.filter( ( n ) => /storekit/i.test( n ) ) ).toEqual( [] );
} );

test( 'S0020-AC10: in the Ukrainian locale the button names are Ukrainian', async ( {
	page,
} ) => {
	await page.goto( product );
	const lang = await page.locator( 'html' ).getAttribute( 'lang' );
	test.skip(
		! /^uk/.test( lang || '' ),
		'The site runs in another language'
	);
	await expect( page.locator( `form.cart ${ minus }` ) ).toHaveAttribute(
		'aria-label',
		'Зменшити кількість'
	);
	await expect( page.locator( `form.cart ${ plus }` ) ).toHaveAttribute(
		'aria-label',
		'Збільшити кількість'
	);
} );

test( 'S0020: the stepper field keeps its own frameless style on the product page', async ( {
	page,
} ) => {
	// WooCommerce's own rules for the field are more specific than a bare class selector (review of 2026-12-17).
	await page.goto( product );
	const style = await page.evaluate( () => {
		const input = document.querySelector( 'form.cart input.qty' );
		const css = window.getComputedStyle( input );
		return { border: css.borderTopWidth, width: css.width };
	} );
	expect( style ).toEqual( { border: '0px', width: '56px' } );
} );
