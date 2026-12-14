// @ts-check
const { test, expect } = require( '@playwright/test' );
const { isBlock } = require( './theme' );

// Spec: docs/specs/0022-empty-cart-suggestions.md (S0022-AC1 to S0022-AC9, suggestions under the empty cart).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh. The history is the one from spec 0014 (localStorage).

// Frame opts in with slice 3 of the spec; until then its suite skips these tests.
test.skip( isBlock, 'Frame opts in with slice 3 (spec 0022)' );

const section = '[data-storekit-empty-cart]';
const cards = `${ section } .storekit-recent__item`;
const links = `${ section } .storekit-recent__link`;
const KEY = 'storekit_recent';

/**
 * Opens product pages so the browser records them in the recently viewed history.
 *
 * @param {import('@playwright/test').Page} page  Page.
 * @param {number}                          count How many demo products to open, in order.
 */
async function visit( page, count ) {
	for ( let number = 1; number <= count; number++ ) {
		await page.goto( `/product/demo-product-${ number }/` );
	}
}

/**
 * Puts one demo product in the cart from its page.
 *
 * @param {import('@playwright/test').Page} page Page.
 */
async function addToCart( page ) {
	await page.goto( '/product/demo-product-1/' );
	await page
		.locator(
			'button[name="add-to-cart"], button.single_add_to_cart_button'
		)
		.first()
		.click();
	await page.waitForLoadState( 'networkidle' );
}

test( 'S0022-AC1: an empty cart shows the products opened before, newest first', async ( {
	page,
} ) => {
	await visit( page, 3 );
	await page.goto( '/cart/' );
	await expect( page.locator( cards ) ).toHaveCount( 3 );
	await expect( page.locator( links ) ).toHaveText( [
		'Demo product 3',
		'Demo product 2',
		'Demo product 1',
	] );
} );

test( 'S0022-AC2: at most four cards appear', async ( { page } ) => {
	await visit( page, 6 );
	await page.goto( '/cart/' );
	await expect( page.locator( cards ) ).toHaveCount( 4 );
} );

test( 'S0022-AC3: a visitor with no history sees no section', async ( {
	page,
} ) => {
	await page.goto( '/cart/' );
	await page.waitForLoadState( 'networkidle' );
	await expect( page.locator( section ) ).toBeHidden();
	await expect( page.locator( cards ) ).toHaveCount( 0 );
} );

test( 'S0022-AC4: a cart with an item shows no suggestions', async ( {
	page,
} ) => {
	await visit( page, 2 );
	await addToCart( page );
	await page.goto( '/cart/' );
	await page.waitForLoadState( 'networkidle' );
	await expect( page.locator( section ) ).toHaveCount( 0 );
} );

test( 'S0022-AC6: a product that no longer exists drops out without an error', async ( {
	page,
} ) => {
	await visit( page, 2 );
	const known = await page.evaluate(
		( key ) => JSON.parse( window.localStorage.getItem( key ) || '[]' ),
		KEY
	);
	await page.evaluate(
		( [ key, ids ] ) =>
			window.localStorage.setItem( key, JSON.stringify( ids ) ),
		[ KEY, [ 999999, ...known ] ]
	);
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	await page.goto( '/cart/' );
	await expect( page.locator( links ) ).toHaveText( [
		'Demo product 2',
		'Demo product 1',
	] );
	expect( errors ).toEqual( [] );
} );
