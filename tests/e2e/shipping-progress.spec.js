// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { isBlock } = require( './theme' );

// Spec: docs/specs/0019-free-shipping-progress.md (S0019-AC1 to S0019-AC10, the cart notice).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh (free shipping from 1000 in the catch-all zone).
// Classic themes refresh the cart form; Frame's block cart and mini cart are kept in step by a small script.

const notice = '.storekit-shipping';
const bar = `${ notice } [role="progressbar"]`;
const quantity = isBlock
	? '.wc-block-components-quantity-selector__input'
	: 'input.qty';

/**
 * Adds a demo product to the cart from its page.
 *
 * @param {import('@playwright/test').Page} page Page.
 * @param {string}                          slug Product slug.
 * @param {number}                          qty  Quantity.
 */
async function add( page, slug, qty = 1 ) {
	await page.goto( `/product/${ slug }/` );
	await page.locator( 'input.qty' ).fill( String( qty ) );
	await page
		.locator(
			'button[name="add-to-cart"], button.single_add_to_cart_button'
		)
		.first()
		.click();
	await page.waitForLoadState( 'networkidle' );
}

test( 'S0019-AC1: below the threshold the notice names the remaining amount and the bar shows the share', async ( {
	page,
} ) => {
	await add( page, 'demo-product-7' ); // 700 of 1000.
	await page.goto( '/cart/' );
	await expect( page.locator( notice ) ).toHaveCount( 1 );
	await expect( page.locator( notice ) ).toHaveAttribute(
		'data-reached',
		'0'
	);
	await expect( page.locator( `${ notice }__text` ) ).toHaveText(
		/Add .*300.* more for free delivery|Додайте ще .*300.* до безкоштовної доставки/
	);
	await expect( page.locator( bar ) ).toHaveAttribute(
		'aria-valuenow',
		'70'
	);
	await expect( page.locator( `${ bar } span` ) ).toHaveCSS(
		'width',
		/^(?!0px)/
	);
} );

test( 'S0019-AC2: at or above the threshold the notice says free delivery is included and the bar is full', async ( {
	page,
} ) => {
	await add( page, 'demo-product-10' ); // Exactly 1000.
	await page.goto( '/cart/' );
	await expect( page.locator( notice ) ).toHaveAttribute(
		'data-reached',
		'1'
	);
	await expect( page.locator( `${ notice }__text` ) ).toHaveText(
		/Free delivery is included|Доставка безкоштовна/
	);
	await expect( page.locator( bar ) ).toHaveAttribute(
		'aria-valuenow',
		'100'
	);
} );

test( 'S0019-AC3: an empty cart prints no notice', async ( { page } ) => {
	await page.goto( '/cart/' );
	await expect( page.locator( notice ) ).toHaveCount( 0 );
} );

test( 'S0019-AC5: a quantity change refreshes the notice to the new subtotal', async ( {
	page,
} ) => {
	await add( page, 'demo-product-7' );
	await page.goto( '/cart/' );
	await expect( page.locator( bar ) ).toHaveAttribute(
		'aria-valuenow',
		'70'
	);
	await page.locator( quantity ).first().fill( '2' ); // 1400 reaches the threshold.
	if ( isBlock ) {
		await page.locator( quantity ).first().blur();
	} else {
		await page.locator( 'button[name="update_cart"]' ).click();
	}
	await expect( page.locator( notice ) ).toHaveAttribute(
		'data-reached',
		'1'
	);
	await expect( page.locator( bar ) ).toHaveAttribute(
		'aria-valuenow',
		'100'
	);
} );

test( 'S0019-AC7: the notice has no serious or critical axe violations, a named progress bar and readable text', async ( {
	page,
} ) => {
	await add( page, 'demo-product-7' );
	await page.goto( '/cart/' );
	await expect( page.locator( bar ) ).toHaveAttribute( 'aria-valuemin', '0' );
	await expect( page.locator( bar ) ).toHaveAttribute(
		'aria-valuemax',
		'100'
	);
	await expect( page.locator( bar ) ).toHaveAccessibleName( /\S/ );
	const results = await new AxeBuilder( { page } )
		.include( notice )
		.analyze();
	const bad = results.violations.filter( ( v ) =>
		[ 'serious', 'critical' ].includes( v.impact || '' )
	);
	expect( bad.map( ( v ) => v.id ) ).toEqual( [] );
} );

test( 'S0019-AC8: at 390 px the notice does not overflow the page or overlap the totals', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await add( page, 'demo-product-7' );
	await page.goto( '/cart/' );
	await expect( page.locator( notice ) ).toBeVisible();
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( overflow ).toBe( false );
	const box = await page.locator( notice ).boundingBox();
	const totals = await page
		.locator( '.cart_totals, .wc-block-cart__sidebar' )
		.first()
		.boundingBox();
	expect( box ).not.toBeNull();
	expect( totals ).not.toBeNull();
	expect( box.y + box.height ).toBeLessThanOrEqual( totals.y );
} );

test( 'S0019-AC9: the notice adds no external request and no cookie of its own', async ( {
	page,
	baseURL,
} ) => {
	const external = [];
	page.on( 'request', ( r ) => {
		if (
			! r.url().startsWith( baseURL || '' ) &&
			! /^(data|blob|about):/.test( r.url() )
		) {
			external.push( r.url() );
		}
	} );
	await add( page, 'demo-product-7' );
	await page.goto( '/cart/' );
	await expect( page.locator( notice ) ).toHaveCount( 1 );
	expect( external ).toEqual( [] );
	const names = ( await page.context().cookies() ).map( ( c ) => c.name );
	expect( names.filter( ( n ) => /storekit/i.test( n ) ) ).toEqual( [] );
} );

test( 'S0019-AC10: in the Ukrainian locale the wording is Ukrainian', async ( {
	page,
} ) => {
	await add( page, 'demo-product-7' );
	await page.goto( '/cart/' );
	const lang = await page.locator( 'html' ).getAttribute( 'lang' );
	test.skip(
		! /^uk/.test( lang || '' ),
		'The site runs in another language'
	);
	await expect( page.locator( `${ notice }__text` ) ).toHaveText(
		/Додайте ще .* до безкоштовної доставки/
	);
} );
