// @ts-check
const { test, expect } = require( '@playwright/test' );
const { selectors } = require( './theme' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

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

test( 'the Compare page has no bar in any language, since it shows the comparison itself', async ( {
	page,
} ) => {
	// The translated page has its own slug (compare-en), so the page is found through its translations.
	for ( const path of [ '/compare/?ids=1', '/en/compare-en/?ids=1' ] ) {
		await page.goto( path );
		await expect( page.locator( bar ), path ).toHaveCount( 0 );
	}
} );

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
	).toHaveAttribute( 'href', /ids=\d+(,|%2C)\d+/ );
	expect( errors ).toEqual( [] );
} );

test( 'S0026-AC6: the bar with four products has no serious axe violations and 44px controls', async ( {
	page,
} ) => {
	await addFromShop( page, 4 );
	const results = await new AxeBuilder( { page } ).include( bar ).analyze();
	const serious = results.violations
		.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact || '' ) )
		.map( ( v ) => `${ v.id } (${ v.impact })` );
	expect( serious ).toEqual( [] );
	const small = await page.evaluate(
		( sel ) =>
			Array.from(
				document.querySelectorAll(
					`${ sel } .storekit-compare-bar__remove, ${ sel } .storekit-compare-bar__clear, ${ sel } .storekit-compare-bar__link`
				)
			)
				.filter( ( el ) => {
					const r = el.getBoundingClientRect();
					return r.width < 44 || r.height < 44;
				} )
				.map( ( el ) => el.className ),
		bar
	);
	expect( small ).toEqual( [] );
} );

test( 'S0026-AC7: at 390px the page has no horizontal scroll and the bar does not cover the sticky add-to-cart bar', async ( {
	page,
} ) => {
	// No slide-in animation, so the sticky bar is measured where it rests.
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 390, height: 800 } );
	await addFromShop( page, 4 );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( overflow ).toBe( false );
	await page.goto( '/product/demo-product-1/' );
	await page.locator( control ).first().click();
	await page.evaluate( () =>
		window.scrollTo( 0, document.body.scrollHeight )
	);
	const sticky = page.locator( '[data-storekit-sticky]' );
	await expect( sticky ).toBeVisible();
	// Wait for the item list, then measure both bars in one step so the bar cannot grow between two readings.
	await expect( page.locator( `${ bar } ${ item }` ).first() ).toBeVisible();
	const overlap = await page.evaluate( ( sel ) => {
		const a = document
			.querySelector( '[data-storekit-sticky]' )
			.getBoundingClientRect();
		const b = document.querySelector( sel ).getBoundingClientRect();
		return a.top < b.bottom && b.top < a.bottom;
	}, bar );
	expect( overlap ).toBe( false );
} );

test( 'S0026-AC8: every request is local and the bar sets no cookie', async ( {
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
	await addFromShop( page, 2 );
	await page.locator( `${ bar } ${ remove }` ).first().click();
	await page.locator( `${ bar } ${ clear }` ).click();
	expect( external ).toEqual( [] );
	const names = ( await page.context().cookies() ).map( ( c ) => c.name );
	expect( names.filter( ( n ) => /compare|storekit/i.test( n ) ) ).toEqual(
		[]
	);
} );

test( 'S0026-AC9: in the Ukrainian locale the remove and clear labels are Ukrainian', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	const lang = await page.locator( 'html' ).getAttribute( 'lang' );
	test.skip(
		! /^uk/.test( lang || '' ),
		'The site runs in another language'
	);
	await addFromShop( page, 1 );
	await expect(
		page.locator( `${ bar } ${ remove }` ).first()
	).toHaveAttribute( 'aria-label', /^Видалити .+ з порівняння$/ );
	await expect( page.locator( `${ bar } ${ clear }` ) ).toHaveText(
		'Очистити порівняння'
	);
} );

test( 'S0026-AC7: the back-to-top button stays above the compare bar', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 390, height: 600 } );
	await addFromShop( page, 3 );
	await page.evaluate( () => window.scrollTo( 0, 1500 ) );
	const top = page.locator( '[data-storekit-top]' );
	await expect( top ).toBeVisible();
	const a = await top.boundingBox();
	const b = await page.locator( bar ).boundingBox();
	expect( a ).not.toBeNull();
	expect( b ).not.toBeNull();
	expect( a.y + a.height ).toBeLessThanOrEqual( b.y );
} );

test( 'S0026-AC7: the add-to-cart confirmation does not cover the compare bar and the page end stays reachable', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 390, height: 800 } );
	await addFromShop( page, 2 );
	await page.locator( selectors.addToCart ).first().click();
	const toast = page.locator( '.storekit-add[data-open]' );
	await expect( toast ).toBeVisible();
	await expect( page.locator( `${ bar } ${ item }` ).first() ).toBeVisible();
	const result = await page.evaluate( ( sel ) => {
		const a = document
			.querySelector( '.storekit-add[data-open]' )
			.getBoundingClientRect();
		const region = document.querySelector( sel );
		const b = region.getBoundingClientRect();
		return {
			overlap: a.top < b.bottom && b.top < a.bottom,
			clearance:
				parseFloat(
					window.getComputedStyle( document.body ).paddingBottom
				) - b.height,
		};
	}, bar );
	expect( result.overlap ).toBe( false );
	expect( result.clearance ).toBeGreaterThanOrEqual( 0 );
} );

test( 'keyboard focus is not lost when "Clear" or the last remove button hides the bar', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	await page.locator( control ).nth( 0 ).click();
	await page.locator( control ).nth( 1 ).click();
	await page.locator( clear ).click();
	await expect( page.locator( bar ) ).toBeHidden();
	await expect( page.locator( control ).first() ).toBeFocused();

	await page.locator( control ).nth( 1 ).click();
	await page.locator( remove ).first().click();
	await expect( page.locator( bar ) ).toBeHidden();
	await expect( page.locator( control ).nth( 1 ) ).toBeFocused();
} );
