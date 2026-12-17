// @ts-check
const { test, expect } = require( '@playwright/test' );

// Spec: docs/specs/0026-compare-bar-items.md (S0026-AC1 to S0026-AC9, the compare bar lists the chosen products).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

const control = '[data-storekit-compare]';
const bar = '[data-storekit-compare-bar]';
const item = '.storekit-compare-bar__item';
const remove = '[data-storekit-compare-bar-remove]';
const clear = '[data-storekit-compare-clear]';

/**
 * Adds the first products of the shop to the comparison and returns their names, in the order added.
 *
 * @param {import('@playwright/test').Page} page  Page.
 * @param {number}                          count How many products.
 * @return {Promise<string[]>} Product names.
 */
async function addFromShop( page, count ) {
	await page.goto( '/shop/' );
	const names = [];
	for ( let i = 0; i < count; i++ ) {
		const button = page.locator( control ).nth( i );
		const label = ( await button.getAttribute( 'aria-label' ) ) || '';
		names.push( label.replace( /^[^:]+:\s*/, '' ) );
		await button.click();
	}
	await expect( page.locator( `${ bar } ${ item }` ) ).toHaveCount( count );
	return names;
}

test( 'S0026-AC1: the bar lists each product with its image and name in the order added', async ( {
	page,
} ) => {
	const names = await addFromShop( page, 2 );
	const shown = await page
		.locator( `${ bar } .storekit-compare-bar__name` )
		.allTextContents();
	expect( shown ).toEqual( names );
	await expect(
		page.locator( `${ bar } ${ item } img` ).first()
	).toBeVisible();
} );

test( 'S0026-AC2: removing an item from the bar updates the count, the list and the card control', async ( {
	page,
} ) => {
	const names = await addFromShop( page, 3 );
	await page.locator( `${ bar } ${ remove }` ).nth( 1 ).click();
	await expect( page.locator( `${ bar } ${ item }` ) ).toHaveCount( 2 );
	await expect(
		page.locator( `${ bar } .storekit-compare-bar__name` )
	).toHaveText( [ names[ 0 ], names[ 2 ] ] );
	await expect( page.locator( bar ) ).toContainText( '2' );
	await expect( page.locator( control ).nth( 1 ) ).toHaveAttribute(
		'aria-pressed',
		'false'
	);
	const stored = await page.evaluate( () =>
		JSON.parse( window.localStorage.getItem( 'storekit_compare' ) || '[]' )
	);
	expect( stored ).toHaveLength( 2 );
} );

test( 'S0026-AC3: "Clear" empties the list, hides the bar and unpresses the controls', async ( {
	page,
} ) => {
	await addFromShop( page, 2 );
	await page.locator( `${ bar } ${ clear }` ).click();
	await expect( page.locator( bar ) ).toBeHidden();
	await expect(
		page.locator( `${ control }[aria-pressed="true"]` )
	).toHaveCount( 0 );
	const stored = await page.evaluate( () =>
		JSON.parse( window.localStorage.getItem( 'storekit_compare' ) || '[]' )
	);
	expect( stored ).toEqual( [] );
} );

test( 'S0026-AC4: adding or removing from a card updates the bar items without a reload', async ( {
	page,
} ) => {
	await addFromShop( page, 2 );
	await page.locator( control ).nth( 2 ).click();
	await expect( page.locator( `${ bar } ${ item }` ) ).toHaveCount( 3 );
	await page.locator( control ).nth( 0 ).click();
	await expect( page.locator( `${ bar } ${ item }` ) ).toHaveCount( 2 );
} );

test( 'S0026-AC5: when the item request fails the count and the link still work', async ( {
	page,
} ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	await page.route( '**/wishlist-items*', ( route ) => route.abort() );
	await page.route( '**/rest_route=*wishlist-items*', ( route ) =>
		route.abort()
	);
	await page.goto( '/shop/' );
	await page.locator( control ).nth( 0 ).click();
	await page.locator( control ).nth( 1 ).click();
	await expect( page.locator( bar ) ).toContainText( '2' );
	await expect( page.locator( `${ bar } ${ item }` ) ).toHaveCount( 0 );
	await expect(
		page.locator( `${ bar } [data-storekit-compare-link]` )
	).toHaveAttribute( 'href', /ids=\d+,\d+/ );
	expect( errors ).toEqual( [] );
} );
