// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

// Spec: docs/specs/0011-wishlist.md (S0011-AC1 to S0011-AC4, guest list in the browser, account list, all six themes).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

const button = '.storekit-wishlist-button';
const count = '[data-storekit-wishlist-count]';

/**
 * Logs the demo customer in and returns the page.
 *
 * @param {import('@playwright/test').BrowserContext} context Fresh browser context.
 * @return {Promise<import('@playwright/test').Page>} The logged-in page.
 */
async function login( context ) {
	const page = await context.newPage();
	await page.goto( '/wp-login.php' );
	await page.fill( '#user_login', 'demo-customer' );
	await page.fill( '#user_pass', 'demo-customer-pass' );
	await page.click( '#wp-submit' );
	await page.waitForURL( /^(?!.*wp-login).*$/ );
	return page;
}

/**
 * True for the request that saves the account list; other admin-ajax calls do not count.
 *
 * @param {import('@playwright/test').Response} response A response.
 * @return {boolean} Whether it answers a list save.
 */
function isListSave( response ) {
	return isListSaveRequest( response.request() );
}

/**
 * True for the request that saves the account list.
 *
 * @param {import('@playwright/test').Request} request A request.
 * @return {boolean} Whether it saves the list.
 */
function isListSaveRequest( request ) {
	return (
		'POST' === request.method() &&
		( request.postData() || '' ).includes( 'storekit_wishlist_save' )
	);
}

test( 'S0011-AC1: a guest adds a product from the shop and the counter increases', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	const first = page.locator( button ).first();
	await expect( first ).toHaveAttribute( 'aria-pressed', 'false' );
	await expect( page.locator( count ) ).toHaveText( '0' );
	await first.click();
	await expect( first ).toHaveAttribute( 'aria-pressed', 'true' );
	await expect( page.locator( count ) ).toHaveText( '1' );
} );

test( 'S0011-AC1: the product page has the button too', async ( { page } ) => {
	await page.goto( '/product/demo-product-1/' );
	const heart = page.locator( button ).first();
	await heart.click();
	await expect( heart ).toHaveAttribute( 'aria-pressed', 'true' );
	await expect( page.locator( count ) ).toHaveText( '1' );
} );

test( 'S0011-AC2: the state survives a reload', async ( { page } ) => {
	await page.goto( '/product/demo-product-1/' );
	await page.locator( button ).first().click();
	await page.reload();
	await expect( page.locator( button ).first() ).toHaveAttribute(
		'aria-pressed',
		'true'
	);
	await expect( page.locator( count ) ).toHaveText( '1' );
} );

test( 'S0011-AC3: the wishlist page lists the product with price, add to cart and remove', async ( {
	page,
} ) => {
	await page.goto( '/product/demo-product-1/' );
	await page.locator( button ).first().click();
	await page.goto( '/wishlist/' );
	const item = page.locator( '.storekit-wishlist__item' );
	await expect( item ).toHaveCount( 1 );
	await expect( item.locator( '.storekit-wishlist__title' ) ).toContainText(
		'Demo product 1'
	);
	await expect( item.locator( '.storekit-wishlist__price' ) ).not.toBeEmpty();
	await expect( item.locator( '.storekit-wishlist__add' ) ).toBeVisible();
	await item.locator( '.storekit-wishlist__remove' ).click();
	await expect( item ).toHaveCount( 0 );
	await expect( page.locator( count ) ).toHaveText( '0' );
} );

test( 'S0011-AC4: an empty wishlist shows an empty state with a link to the shop', async ( {
	page,
} ) => {
	await page.goto( '/wishlist/' );
	await expect(
		page.locator( '[data-storekit-wishlist-empty]' )
	).toBeVisible();
	await expect( page.locator( '.storekit-wishlist__shop' ) ).toHaveAttribute(
		'href',
		/\/shop\/?$/
	);
} );

test( 'S0011-AC5: a logged-in customer keeps the list in the account across browsers', async ( {
	browser,
} ) => {
	const first = await browser.newContext();
	const one = await login( first );
	await one.goto( '/product/demo-product-1/' );
	const heart = one.locator( button ).first();
	if ( ( await heart.getAttribute( 'aria-pressed' ) ) === 'true' ) {
		const removed = one.waitForResponse( isListSave );
		await heart.click();
		await removed;
		await expect( heart ).toHaveAttribute( 'aria-pressed', 'false' );
	}
	const saved = one.waitForResponse( isListSave );
	await heart.click();
	await saved;
	await first.close();

	// A new browser context has no localStorage: the list can only come from the account.
	const second = await browser.newContext();
	const two = await login( second );
	await two.goto( '/product/demo-product-1/' );
	await expect( two.locator( button ).first() ).toHaveAttribute(
		'aria-pressed',
		'true'
	);
	await expect( two.locator( count ) ).toHaveText( '1' );

	// Leave the account clean for the next run.
	const cleared = two.waitForResponse( isListSave );
	await two.locator( button ).first().click();
	await cleared;
	await second.close();
} );

test( 'two quick toggles leave the last choice in the account, even when the first save is slow', async ( {
	browser,
} ) => {
	const context = await browser.newContext();
	const page = await login( context );
	await page.goto( '/product/demo-product-1/' );
	const heart = page.locator( button ).first();
	if ( ( await heart.getAttribute( 'aria-pressed' ) ) === 'true' ) {
		const removed = page.waitForResponse( isListSave );
		await heart.click();
		await removed;
	}

	// The first save is held back; without a queue the second one would reach the server first.
	let held = false;
	await page.route( '**/admin-ajax.php', async ( route ) => {
		if ( ! held && isListSaveRequest( route.request() ) ) {
			held = true;
			await new Promise( ( resolve ) => setTimeout( resolve, 800 ) );
		}
		await route.continue();
	} );
	let saves = 0;
	page.on( 'response', ( response ) => {
		if ( isListSave( response ) ) {
			saves++;
		}
	} );
	await heart.click(); // Added.
	await heart.click(); // Removed again: the last choice.
	await expect.poll( () => saves, { timeout: 10000 } ).toBe( 2 );
	await context.close();

	const other = await browser.newContext();
	const check = await login( other );
	await check.goto( '/product/demo-product-1/' );
	await expect( check.locator( button ).first() ).toHaveAttribute(
		'aria-pressed',
		'false'
	);
	await other.close();
} );

test( 'S0011-AC6: the shop, product and a filled wishlist page have no serious axe violations and 44px targets', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 390, height: 900 } );
	await page.goto( '/product/demo-product-1/' );
	await page.locator( button ).first().click();
	for ( const path of [
		'/shop/',
		'/product/demo-product-1/',
		'/wishlist/',
	] ) {
		await page.goto( path );
		if ( path === '/wishlist/' ) {
			await expect(
				page.locator( '.storekit-wishlist__item' )
			).toHaveCount( 1 );
		}
		const results = await new AxeBuilder( { page } ).analyze();
		const serious = results.violations
			.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact || '' )
			)
			.filter(
				( v ) =>
					path === '/wishlist/' ||
					JSON.stringify( v.nodes ).includes( 'storekit' )
			)
			.map( ( v ) => `${ v.id } (${ v.impact }) on ${ path }` );
		expect( serious ).toEqual( [] );
		const small = await page.evaluate( () =>
			Array.from(
				document.querySelectorAll(
					'.storekit-wishlist-button, .storekit-wishlist-count, .storekit-wishlist__add, .storekit-wishlist__remove'
				)
			)
				.filter( ( el ) => {
					const r = el.getBoundingClientRect();
					return r.width > 0 && ( r.width < 44 || r.height < 44 );
				} )
				.map( ( el ) => el.className )
		);
		expect( small ).toEqual( [] );
	}
} );

test( 'S0011-AC7: the filled wishlist page has no horizontal scroll at 390px', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 900 } );
	await page.goto( '/product/demo-product-1/' );
	await page.locator( button ).first().click();
	await page.goto( '/wishlist/' );
	await expect( page.locator( '.storekit-wishlist__item' ) ).toHaveCount( 1 );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth -
			document.documentElement.clientWidth
	);
	expect( overflow ).toBeLessThanOrEqual( 0 );
} );

test( 'S0011-AC9: the wishlist page speaks Ukrainian in the Ukrainian locale', async ( {
	page,
} ) => {
	await page.goto( '/wishlist/' );
	await expect( page.locator( 'html' ) ).toHaveAttribute( 'lang', 'uk' );
	await expect(
		page.locator( '[data-storekit-wishlist-empty]' )
	).toContainText( 'Ваш список обраного порожній.' );
	await expect( page.locator( '.storekit-wishlist__shop' ) ).toHaveText(
		'Перейти до магазину'
	);
} );

test( 'S0011-AC9: the button label is Ukrainian', async ( { page } ) => {
	await page.goto( '/product/demo-product-1/' );
	await expect( page.locator( button ).first() ).toHaveAttribute(
		'aria-label',
		/^Обране: /
	);
} );

test( 'S0011-AC8: the wishlist script is deferred and makes no external requests', async ( {
	page,
} ) => {
	await page.goto( '/product/demo-product-1/' );
	const origin = new URL( page.url() ).origin;
	const script = page.locator( 'script[src*="wishlist.js"]' );
	await expect( script ).toHaveAttribute( 'defer', /.*/ );

	const external = [];
	page.on( 'request', ( request ) => {
		const url = request.url();
		if ( /wishlist|admin-ajax/.test( url ) && ! url.startsWith( origin ) ) {
			external.push( url );
		}
	} );
	await page.locator( button ).first().click();
	await page.goto( '/wishlist/' );
	await expect( page.locator( '.storekit-wishlist__item' ) ).toHaveCount( 1 );
	expect( external ).toEqual( [] );
} );

test( 'a guest list changed in two tabs keeps both choices and both tabs show them', async ( {
	context,
} ) => {
	const first = await context.newPage();
	const second = await context.newPage();
	await first.goto( '/shop/' );
	await second.goto( '/shop/' );
	await first.locator( button ).nth( 0 ).click();
	await second.locator( button ).nth( 1 ).click();
	// The second tab started from the list it loaded with, yet must add to the first tab's choice.
	await expect( second.locator( count ).first() ).toHaveText( '2' );
	// The first tab learns about the second tab's choice without a reload.
	await expect( first.locator( count ).first() ).toHaveText( '2' );
	await expect( first.locator( button ).nth( 1 ) ).toHaveAttribute(
		'aria-pressed',
		'true'
	);
} );
