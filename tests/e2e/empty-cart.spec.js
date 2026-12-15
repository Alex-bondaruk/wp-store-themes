// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { isBlock } = require( './theme' );

// Spec: docs/specs/0022-empty-cart-suggestions.md (S0022-AC1 to S0022-AC9, suggestions under the empty cart).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh. The history is the one from spec 0014 (localStorage).

const section = '[data-storekit-empty-cart]';
const cards = `${ section } .storekit-recent__item`;
const links = `${ section } .storekit-recent__link`;
const KEY = 'storekit_recent';
// The block cart keeps its section in the page (hidden) and shows it when the cart store is empty.
const remove = isBlock ? '.wc-block-cart-item__remove-link' : 'a.remove';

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
	await expect( page.locator( section ) ).toBeHidden();
	await expect( page.locator( cards ) ).toHaveCount( 0 );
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

test( 'S0022-AC5: removing the last item shows the suggestions without a reload', async ( {
	page,
} ) => {
	await visit( page, 2 );
	// Adding opens product 1 last, so it is the newest entry of the history.
	await addToCart( page );
	await page.goto( '/cart/' );
	await page.waitForLoadState( 'networkidle' );
	await expect( page.locator( section ) ).toBeHidden();
	await expect( page.locator( cards ) ).toHaveCount( 0 );
	await page.evaluate( () => {
		window.storekitNoReload = true;
	} );
	await page.locator( remove ).first().click();
	await expect( page.locator( links ) ).toHaveText( [
		'Demo product 1',
		'Demo product 2',
	] );
	expect( await page.evaluate( () => window.storekitNoReload ) ).toBe( true );
} );

test( 'S0022-AC7: the section has no serious axe violations, 44px targets and no horizontal scroll at 390px', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 390, height: 900 } );
	await visit( page, 5 );
	await page.goto( '/cart/' );
	await expect( page.locator( cards ) ).toHaveCount( 4 );
	const results = await new AxeBuilder( { page } ).analyze();
	const serious = results.violations
		.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact || '' ) )
		.filter( ( v ) => JSON.stringify( v.nodes ).includes( 'storekit' ) )
		.map( ( v ) => `${ v.id } (${ v.impact })` );
	expect( serious ).toEqual( [] );
	const small = await page.evaluate( ( selector ) => {
		return Array.from( document.querySelectorAll( selector ) )
			.filter( ( el ) => {
				const r = el.getBoundingClientRect();
				return r.width > 0 && ( r.width < 44 || r.height < 44 );
			} )
			.map( ( el ) => el.className );
	}, links );
	expect( small ).toEqual( [] );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( overflow ).toBe( false );
} );

test( 'S0022-AC8: the empty cart adds no cookie and no external request', async ( {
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
	await visit( page, 2 );
	await page.goto( '/cart/' );
	await expect( page.locator( cards ) ).toHaveCount( 2 );
	await expect(
		page.locator( 'script[src*="empty-cart.js"]' )
	).toHaveAttribute( 'defer', /.*/ );
	expect( external ).toEqual( [] );
	const names = ( await page.context().cookies() ).map( ( c ) => c.name );
	expect( names.filter( ( n ) => /storekit/i.test( n ) ) ).toEqual( [] );
} );

test( 'S0022-AC9: in the Ukrainian locale the heading is Ukrainian', async ( {
	page,
} ) => {
	await visit( page, 2 );
	await page.goto( '/cart/' );
	const lang = await page.locator( 'html' ).getAttribute( 'lang' );
	test.skip(
		! /^uk/.test( lang || '' ),
		'The site runs in another language'
	);
	await expect( page.locator( cards ) ).toHaveCount( 2 );
	await expect(
		page.locator( `${ section } .storekit-recent__title` )
	).toHaveText( 'Нещодавно переглянуті' );
} );
