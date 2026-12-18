// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { prefix } = require( './theme' );

// Spec: docs/specs/0015-search-suggestions.md (S0015-AC1 to S0015-AC5, ARIA combobox over the product search).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

// Mart and Norm print the field in the header; Pure, Volt and Folio open it from the search icon.
const hasPanel = [ 'pure', 'volt', 'folio' ].includes( prefix );
const header = `.${ prefix }-header`;
const field = `${ header } input[name="s"]`;
const options = `${ header } [role="option"]`;

async function openSearch( page ) {
	await page.goto( '/' );
	if ( hasPanel ) {
		await page.locator( '[data-storekit-search-toggle]' ).click();
	}
}

async function type( page, text ) {
	await openSearch( page );
	await page.locator( field ).fill( '' );
	await page.locator( field ).pressSequentially( text, { delay: 20 } );
}

test( 'S0015-AC1: two characters show up to six products with image, name and price', async ( {
	page,
} ) => {
	await type( page, 'dem' );
	const products = page.locator( `${ header } .storekit-suggest__product` );
	await expect( products ).toHaveCount( 6 );
	const first = products.first();
	await expect( first.locator( 'img' ) ).toBeVisible();
	await expect( first.locator( '.storekit-suggest__name' ) ).toContainText(
		'Demo product'
	);
	await expect( first.locator( '.storekit-suggest__price' ) ).not.toBeEmpty();
	await expect( page.locator( field ) ).toHaveAttribute(
		'aria-expanded',
		'true'
	);
} );

test( 'S0015-AC2: one character sends no request and shows no list', async ( {
	page,
} ) => {
	const requests = [];
	page.on( 'request', ( request ) => {
		if ( request.url().includes( 'search-suggestions' ) ) {
			requests.push( request.url() );
		}
	} );
	await type( page, 'd' );
	await page.waitForTimeout( 600 );
	expect( requests ).toEqual( [] );
	await expect(
		page.locator( `${ header } [data-storekit-suggest-panel]` )
	).toBeHidden();
} );

test( 'S0015-AC3: arrow keys, Enter and Escape work on the list', async ( {
	page,
} ) => {
	await type( page, 'dem' );
	await expect( page.locator( options ) ).toHaveCount( 7 );
	await page.keyboard.press( 'ArrowDown' );
	const input = page.locator( field );
	const first = page.locator( options ).first();
	await expect( first ).toHaveAttribute( 'aria-selected', 'true' );
	await expect( input ).toHaveAttribute( 'aria-activedescendant', /.+/ );
	// Escape closes the list and keeps the text.
	await page.keyboard.press( 'Escape' );
	await expect( input ).toHaveAttribute( 'aria-expanded', 'false' );
	await expect( input ).toHaveValue( 'dem' );
	// Open it again, pick the first suggestion with Enter.
	await page.locator( field ).pressSequentially( 'o', { delay: 20 } );
	await expect( page.locator( options ).first() ).toBeVisible();
	await page.keyboard.press( 'ArrowDown' );
	await page.keyboard.press( 'Enter' );
	await expect( page ).toHaveURL( /\/product\// );
} );

test( 'S0015-AC4: a query that matches nothing shows a message and a link to all results', async ( {
	page,
} ) => {
	await type( page, 'zzzzqx' );
	await expect(
		page.locator( `${ header } [data-storekit-suggest-none]` )
	).toBeVisible();
	await expect(
		page.locator( `${ header } .storekit-suggest__product` )
	).toHaveCount( 0 );
	await page.locator( `${ header } .storekit-suggest__all` ).click();
	await expect( page ).toHaveURL( /[?&]s=zzzzqx/ );
} );

test( 'S0015-AC5: without JavaScript the form opens the normal results page', async ( {
	browser,
	baseURL,
} ) => {
	const context = await browser.newContext( {
		javaScriptEnabled: false,
		baseURL,
	} );
	const page = await context.newPage();
	// Without JavaScript the header field is a plain form; the icon themes keep their panel closed, so they use
	// the 404 page, whose search form is in the page content.
	await page.goto( hasPanel ? '/no-such-page/' : '/' );
	const scope = hasPanel ? 'main' : header;
	await page.locator( `${ scope } input[name="s"]` ).first().fill( 'demo' );
	await page.locator( `${ scope } button[type="submit"]` ).first().click();
	await expect( page ).toHaveURL( /[?&]s=demo/ );
	await expect( page ).toHaveURL( /post_type=product/ );
	await expect( page.locator( 'body' ) ).toContainText( 'Demo product' );
	if ( hasPanel ) {
		// The header icon is still a plain link to the search page.
		await page.goto( '/' );
		await expect(
			page.locator( '[data-storekit-search-toggle]' )
		).toHaveAttribute( 'href', /s=/ );
	}
	await context.close();
} );

test( 'S0015-AC6: the open list has no serious axe violations, 44px targets and the combobox attributes', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 390, height: 900 } );
	await type( page, 'dem' );
	await expect( page.locator( options ) ).toHaveCount( 7 );
	const input = page.locator( field );
	await expect( input ).toHaveAttribute( 'role', 'combobox' );
	await expect( input ).toHaveAttribute( 'aria-expanded', 'true' );
	await expect( input ).toHaveAttribute( 'aria-controls', /.+-list$/ );
	await page.keyboard.press( 'ArrowDown' );
	await expect( input ).toHaveAttribute( 'aria-activedescendant', /.+/ );
	const results = await new AxeBuilder( { page } ).analyze();
	const serious = results.violations
		.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact || '' ) )
		.filter( ( v ) => JSON.stringify( v.nodes ).includes( 'storekit' ) )
		.map( ( v ) => `${ v.id } (${ v.impact })` );
	expect( serious ).toEqual( [] );
	const small = await page.evaluate(
		( selector ) =>
			Array.from( document.querySelectorAll( selector ) )
				.filter( ( el ) => {
					const r = el.getBoundingClientRect();
					return r.width > 0 && ( r.width < 44 || r.height < 44 );
				} )
				.map( ( el ) => el.className ),
		'.storekit-suggest__option, .storekit-suggest__field, .storekit-suggest__submit, [data-storekit-search-toggle]'
	);
	expect( small ).toEqual( [] );
} );

test( 'S0015-AC7: the open list stays inside the viewport at 390px with no horizontal scroll', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 900 } );
	await type( page, 'dem' );
	await expect( page.locator( options ) ).toHaveCount( 7 );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth -
			document.documentElement.clientWidth
	);
	expect( overflow ).toBeLessThanOrEqual( 0 );
	const box = await page
		.locator( `${ header } [data-storekit-suggest-panel]` )
		.boundingBox();
	expect( box ).not.toBeNull();
	expect( box ? box.x : 0 ).toBeGreaterThanOrEqual( 0 );
	expect( box ? box.x + box.width : 0 ).toBeLessThanOrEqual( 390 );
} );

test( 'S0015-AC8: the only requests go to the site, earlier ones are cancelled and the script is deferred', async ( {
	page,
	baseURL,
} ) => {
	const origin = new URL( baseURL || 'http://localhost' ).origin;
	const external = [];
	const suggest = [];
	let cancelled = 0;
	page.on( 'request', ( request ) => {
		const url = request.url();
		if ( url.includes( 'search-suggestions' ) ) {
			suggest.push( url );
		}
		if ( ! url.startsWith( origin ) && ! /^(data|blob):/.test( url ) ) {
			external.push( url );
		}
	} );
	page.on( 'requestfailed', ( request ) => {
		if ( request.url().includes( 'search-suggestions' ) ) {
			cancelled++;
		}
	} );
	await page.route( '**/search-suggestions*', async ( route ) => {
		await new Promise( ( resolve ) => setTimeout( resolve, 700 ) );
		await route.continue().catch( () => {} );
	} );
	await openSearch( page );
	await expect( page.locator( 'script[src*="suggest.js"]' ) ).toHaveAttribute(
		'defer',
		/.*/
	);
	await expect(
		page.locator( 'head script[src*="suggest.js"]' )
	).toHaveCount( 0 );
	await page.locator( field ).pressSequentially( 'de', { delay: 20 } );
	await page.waitForTimeout( 450 );
	await page.locator( field ).pressSequentially( 'm', { delay: 20 } );
	await expect( page.locator( options ) ).toHaveCount( 7, { timeout: 8000 } );
	expect( suggest ).toHaveLength( 2 );
	expect( cancelled ).toBe( 1 );
	expect( external ).toEqual( [] );
} );

test( 'S0015-AC9: the labels and messages are Ukrainian in the Ukrainian locale', async ( {
	page,
} ) => {
	await type( page, 'dem' );
	await expect(
		page.locator( `${ header } [role="listbox"]` )
	).toHaveAttribute( 'aria-label', 'Підказки пошуку' );
	await expect(
		page.locator( `${ header } .storekit-suggest__all` )
	).toHaveText( 'Усі результати' );
	await expect(
		page.locator( `${ header } [data-storekit-suggest-status]` )
	).toHaveText( /Знайдено товарів: \d/ );
	await page.locator( field ).fill( '' );
	await page.locator( field ).pressSequentially( 'zzzzqx', { delay: 20 } );
	await expect(
		page.locator( `${ header } [data-storekit-suggest-none]` )
	).toHaveText( 'Товарів не знайдено.' );
} );

test( 'arrow keys and Enter do nothing with the closed list', async ( {
	page,
} ) => {
	await type( page, 'sample' );
	await expect( page.locator( options ).first() ).toBeVisible();
	await page.keyboard.press( 'Escape' );
	await expect(
		page.locator( `${ header } [data-storekit-suggest-panel]` )
	).toBeHidden();

	// The options of the closed list are not on screen, so the keys must not select or follow them.
	await page.keyboard.press( 'ArrowDown' );
	await expect( page.locator( field ) ).not.toHaveAttribute(
		'aria-activedescendant',
		/.+/
	);
	await page.keyboard.press( 'Enter' );
	await page.waitForLoadState();
	expect( new URL( page.url() ).pathname ).not.toMatch( /\/product\// );
} );
