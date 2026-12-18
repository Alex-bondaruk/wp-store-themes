// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

// Spec: docs/specs/0013-catalog-filters.md (S0013-AC1 to S0013-AC5, GET form, all six themes).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh (global attributes memory, screen size, colour).
// Demo products 1 to 12: memory is 8, 16, 32 GB in turn; prices are 100 x the number (sale prices on every third).

const panel = '[data-storekit-filters]';
const products = 'ul.products > li, li.wc-block-product';

async function openShop( page, query = '' ) {
	await page.goto( '/shop/' + query );
	await page.locator( panel ).evaluate( ( el ) => {
		el.open = true;
	} );
}

test( 'S0013-AC1: a maximum price narrows the list and the address carries the filter', async ( {
	page,
} ) => {
	await openShop( page );
	const all = await page.locator( products ).count();
	await page.locator( 'input[name="max_price"]' ).fill( '300' );
	await page.locator( '.storekit-filters__apply' ).click();
	await expect( page ).toHaveURL( /max_price=300/ );
	const filtered = await page.locator( products ).count();
	expect( filtered ).toBeGreaterThan( 0 );
	expect( filtered ).toBeLessThan( all );
} );

test( 'S0013-AC2: an attribute value narrows the list to products that have it', async ( {
	page,
} ) => {
	await openShop( page );
	await page.locator( 'input[name="filter_memory[]"]' ).first().check();
	await page.locator( '.storekit-filters__apply' ).click();
	await expect( page ).toHaveURL( /filter_memory=[^&]+/ );
	const count = await page.locator( products ).count();
	expect( count ).toBe( 4 );
} );

test( 'S0013-AC3: active filters are listed and each can be removed; clear all returns the full list', async ( {
	page,
} ) => {
	await page.goto(
		'/shop/?max_price=300&filter_memory=16-gb&query_type_memory=or'
	);
	const chips = page.locator( '.storekit-filters__chip' );
	await expect( chips ).toHaveCount( 2 );
	await chips.first().click();
	await expect( page ).not.toHaveURL( /max_price/ );
	await expect( page ).toHaveURL( /filter_memory=16-gb/ );
	await page.locator( '.storekit-filters__clear' ).click();
	await expect( page ).not.toHaveURL( /filter_memory/ );
	await expect( page.locator( '.storekit-filters__chip' ) ).toHaveCount( 0 );
} );

test( 'S0013-AC4: filters that match nothing show an empty message with a way back', async ( {
	page,
} ) => {
	await page.goto( '/shop/?min_price=999999' );
	await expect( page.locator( '.storekit-filters__none' ) ).toBeVisible();
	await page.locator( '.storekit-filters__none a' ).click();
	await expect( page ).not.toHaveURL( /min_price/ );
	await expect( page.locator( products ).first() ).toBeVisible();
} );

test( 'S0013-AC5: on a category page the category stays and the result stays inside it', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	const categoryUrl = await page
		.locator( 'input[name="product_cat"]:not([value=""])' )
		.first()
		.evaluate( ( el ) => el.value );
	await page.goto( '/product-category/' + categoryUrl + '/' );
	const inCategory = await page.locator( products ).count();
	await page.locator( panel ).evaluate( ( el ) => {
		el.open = true;
	} );
	await expect( page.locator( 'input[name="product_cat"]' ) ).toHaveCount(
		0
	);
	await page.locator( 'input[name="filter_memory[]"]' ).first().check();
	await page.locator( '.storekit-filters__apply' ).click();
	await expect( page ).toHaveURL(
		new RegExp( '/product-category/' + categoryUrl )
	);
	const after = await page.locator( products ).count();
	expect( after ).toBeGreaterThan( 0 );
	expect( after ).toBeLessThanOrEqual( inCategory );
} );

test( 'S0013-AC6: the shop with and without filters has no serious axe violations and 44px targets', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 390, height: 900 } );
	for ( const query of [
		'',
		'?max_price=500&filter_memory=16-gb&query_type_memory=or',
	] ) {
		await openShop( page, query );
		const results = await new AxeBuilder( { page } ).analyze();
		const serious = results.violations
			.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact || '' )
			)
			.filter( ( v ) => JSON.stringify( v.nodes ).includes( 'storekit' ) )
			.map( ( v ) => `${ v.id } (${ v.impact }) on /shop/${ query }` );
		expect( serious ).toEqual( [] );
		const small = await page.evaluate( () =>
			Array.from(
				document.querySelectorAll(
					'.storekit-filters__summary, .storekit-filters__option, .storekit-filters__field input, .storekit-filters__apply, .storekit-filters__chip, .storekit-filters__clear'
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

test( 'S0013-AC7: the shop with the filter panel expanded has no horizontal scroll at 390px', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 900 } );
	await openShop(
		page,
		'?max_price=500&filter_memory=16-gb&query_type_memory=or'
	);
	await expect( page.locator( '.storekit-filters__apply' ) ).toBeVisible();
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth -
			document.documentElement.clientWidth
	);
	expect( overflow ).toBeLessThanOrEqual( 0 );
} );

test( 'S0013-AC10: a filtered address carries noindex and the plain list does not', async ( {
	page,
} ) => {
	const robots = () =>
		page.locator( 'meta[name="robots"]' ).getAttribute( 'content' );
	await page.goto( '/shop/' );
	expect(
		( await page.locator( 'meta[name="robots"]' ).count() )
			? await robots()
			: ''
	).not.toContain( 'noindex' );
	await page.goto( '/shop/?max_price=300' );
	expect( await robots() ).toContain( 'noindex' );
} );

test( 'S0013-AC8: the filter works without JavaScript, the script is deferred and nothing external is requested', async ( {
	browser,
	baseURL,
} ) => {
	const context = await browser.newContext( {
		javaScriptEnabled: false,
		baseURL,
	} );
	const plain = await context.newPage();
	await plain.goto( '/shop/' );
	await plain.locator( '.storekit-filters__summary' ).click();
	await plain.locator( 'input[name="max_price"]' ).fill( '300' );
	await plain.locator( '.storekit-filters__apply' ).click();
	await expect( plain ).toHaveURL( /max_price=300/ );
	await expect( plain.locator( '.storekit-filters__chip' ) ).toHaveCount( 1 );
	await context.close();

	const page = await ( await browser.newContext( { baseURL } ) ).newPage();
	const external = [];
	const origin = new URL( baseURL || 'http://localhost' ).origin;
	page.on( 'request', ( request ) => {
		const url = request.url();
		if ( ! url.startsWith( origin ) && ! /^(data|blob):/.test( url ) ) {
			external.push( url );
		}
	} );
	await page.goto( '/shop/?max_price=500' );
	await expect( page.locator( 'script[src*="filters.js"]' ) ).toHaveAttribute(
		'defer',
		/.*/
	);
	await expect(
		page.locator( 'head script[src*="filters.js"]' )
	).toHaveCount( 0 );
	expect( external ).toEqual( [] );
} );

test( 'S0013-AC9: the filter labels and messages are Ukrainian in the Ukrainian locale', async ( {
	page,
} ) => {
	await openShop(
		page,
		'?max_price=500&filter_memory=16-gb&query_type_memory=or'
	);
	await expect( page.locator( '.storekit-filters__summary' ) ).toHaveText(
		'Фільтри'
	);
	await expect( page.locator( '.storekit-filters__apply' ) ).toHaveText(
		'Застосувати фільтри'
	);
	await expect( page.locator( '.storekit-filters__clear' ) ).toHaveText(
		'Очистити всі фільтри'
	);
	await expect(
		page.locator( '.storekit-filters__form legend', { hasText: 'Ціна' } )
	).toBeVisible();
	await expect(
		page.locator( '.storekit-filters__chip' ).first()
	).toContainText( 'Ціна до' );
	await page.goto( '/shop/?min_price=999999' );
	await expect( page.locator( '.storekit-filters__none' ) ).toContainText(
		'Жоден товар не відповідає цим фільтрам.'
	);
} );

test( 'cleaning an empty filter field keeps the rating filter and campaign tags', async ( {
	request,
} ) => {
	const response = await request.get(
		'/shop/?min_price=&rating_filter=4&utm_source=mail&orderby=price',
		{ maxRedirects: 0 }
	);
	expect( response.status() ).toBe( 302 );
	const target = new URL( response.headers().location );
	expect( target.searchParams.get( 'rating_filter' ) ).toBe( '4' );
	expect( target.searchParams.get( 'utm_source' ) ).toBe( 'mail' );
	expect( target.searchParams.get( 'orderby' ) ).toBe( 'price' );
	expect( target.searchParams.has( 'min_price' ) ).toBe( false );
} );
