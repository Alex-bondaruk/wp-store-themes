// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0014-recently-viewed.md (S0014-AC1 to S0014-AC5, history in the browser).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

// The other themes opt in with their own slice of the spec; until then they have no section.
test.beforeEach( () => {
	test.skip(
		prefix !== 'pure',
		'Only Pure has the row so far (slice 1 of spec 0014)'
	);
} );

const section = '[data-storekit-recent]';
const cards = '.storekit-recent__item';
const KEY = 'storekit_recent';

async function visit( page, number ) {
	await page.goto( `/product/demo-product-${ number }/` );
}

async function stored( page ) {
	return page.evaluate(
		( key ) => JSON.parse( window.localStorage.getItem( key ) || '[]' ),
		KEY
	);
}

test( 'S0014-AC1: earlier products appear as cards, newest first, without the current one', async ( {
	page,
} ) => {
	await visit( page, 1 );
	await visit( page, 2 );
	await visit( page, 3 );
	await expect( page.locator( cards ) ).toHaveCount( 2 );
	await expect( page.locator( '.storekit-recent__link' ) ).toHaveText( [
		'Demo product 2',
		'Demo product 1',
	] );
} );

test( 'S0014-AC2: opening a product again moves it to the front and it appears once', async ( {
	page,
} ) => {
	await visit( page, 1 );
	await visit( page, 2 );
	await visit( page, 1 );
	await expect( page.locator( '.storekit-recent__link' ) ).toHaveText( [
		'Demo product 2',
	] );
	await visit( page, 2 );
	const ids = await stored( page );
	expect( ids ).toHaveLength( 2 );
	expect( new Set( ids ).size ).toBe( 2 );
	await expect( page.locator( '.storekit-recent__link' ) ).toHaveText( [
		'Demo product 1',
	] );
} );

test( 'S0014-AC3: at most eight products are kept', async ( { page } ) => {
	for ( let number = 1; number <= 9; number++ ) {
		await visit( page, number );
	}
	await expect( page.locator( cards ) ).toHaveCount( 8 );
	expect( await stored( page ) ).toHaveLength( 8 );
} );

test( 'S0014-AC4: a visitor with no history sees no section', async ( {
	page,
} ) => {
	await visit( page, 1 );
	await expect( page.locator( section ) ).toBeHidden();
	await expect( page.locator( cards ) ).toHaveCount( 0 );
} );

test( 'S0014-AC5: a product that no longer exists drops out of the row and the history', async ( {
	page,
} ) => {
	await visit( page, 1 );
	const first = ( await stored( page ) )[ 0 ];
	await page.evaluate(
		( [ key, ids ] ) =>
			window.localStorage.setItem( key, JSON.stringify( ids ) ),
		[ KEY, [ 999999, first ] ]
	);
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	await visit( page, 2 );
	await expect( page.locator( '.storekit-recent__link' ) ).toHaveText( [
		'Demo product 1',
	] );
	const ids = await stored( page );
	expect( ids ).not.toContain( 999999 );
	expect( ids ).toHaveLength( 2 );
	expect( errors ).toEqual( [] );
} );

test( 'S0014-AC1: "Clear history" empties the row and hides the section', async ( {
	page,
} ) => {
	await visit( page, 1 );
	await visit( page, 2 );
	await expect( page.locator( cards ) ).toHaveCount( 1 );
	await page.locator( '[data-storekit-recent-clear]' ).click();
	await expect( page.locator( section ) ).toBeHidden();
	expect( await stored( page ) ).toHaveLength( 1 );
} );
