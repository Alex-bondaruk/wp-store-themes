// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

// Spec: docs/specs/0014-recently-viewed.md (S0014-AC1 to S0014-AC5, history in the browser).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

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

async function fillHistory( page, count ) {
	for ( let number = 1; number <= count; number++ ) {
		await visit( page, number );
	}
}

test( 'S0014-AC6: the product page with the row has no serious axe violations and 44px targets', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 390, height: 900 } );
	await fillHistory( page, 4 );
	await expect( page.locator( cards ) ).toHaveCount( 3 );
	const results = await new AxeBuilder( { page } ).analyze();
	const serious = results.violations
		.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact || '' ) )
		.filter( ( v ) => JSON.stringify( v.nodes ).includes( 'storekit' ) )
		.map( ( v ) => `${ v.id } (${ v.impact })` );
	expect( serious ).toEqual( [] );
	const small = await page.evaluate( () =>
		Array.from(
			document.querySelectorAll(
				'.storekit-recent__link, .storekit-recent__clear'
			)
		)
			.filter( ( el ) => {
				const r = el.getBoundingClientRect();
				return r.width > 0 && ( r.width < 44 || r.height < 44 );
			} )
			.map( ( el ) => el.className )
	);
	expect( small ).toEqual( [] );
} );

test( 'S0014-AC7: the product page with eight cards has no horizontal scroll at 390px', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 900 } );
	await fillHistory( page, 9 );
	await expect( page.locator( cards ) ).toHaveCount( 8 );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth -
			document.documentElement.clientWidth
	);
	expect( overflow ).toBeLessThanOrEqual( 0 );
	// The row scrolls inside its own container.
	const inner = await page.evaluate( () => {
		const box = document.querySelector( '.storekit-recent__scroll' );
		return box ? box.scrollWidth - box.clientWidth : -1;
	} );
	expect( inner ).toBeGreaterThan( 0 );
} );

test( 'S0014-AC8: no cookie is set, nothing external is requested and the script is deferred', async ( {
	page,
	context,
	baseURL,
} ) => {
	const external = [];
	const origin = new URL( baseURL || 'http://localhost' ).origin;
	page.on( 'request', ( request ) => {
		const url = request.url();
		if ( ! url.startsWith( origin ) && ! /^(data|blob):/.test( url ) ) {
			external.push( url );
		}
	} );
	await visit( page, 1 );
	await visit( page, 2 );
	await expect( page.locator( cards ) ).toHaveCount( 1 );
	await expect( page.locator( 'script[src*="recent.js"]' ) ).toHaveAttribute(
		'defer',
		/.*/
	);
	await expect( page.locator( 'head script[src*="recent.js"]' ) ).toHaveCount(
		0
	);
	const names = ( await context.cookies() ).map( ( cookie ) => cookie.name );
	expect(
		names.filter( ( name ) => /recent|storekit/i.test( name ) )
	).toEqual( [] );
	expect( external ).toEqual( [] );
} );

test( 'S0014-AC9: the heading and the clear button are Ukrainian in the Ukrainian locale', async ( {
	page,
} ) => {
	await visit( page, 1 );
	await visit( page, 2 );
	await expect( page.locator( '.storekit-recent__title' ) ).toHaveText(
		'Нещодавно переглянуті'
	);
	await expect( page.locator( '.storekit-recent__clear' ) ).toHaveText(
		'Очистити історію'
	);
	await expect( page.locator( '.storekit-recent__scroll' ) ).toHaveAttribute(
		'aria-label',
		'Нещодавно переглянуті товари'
	);
} );
