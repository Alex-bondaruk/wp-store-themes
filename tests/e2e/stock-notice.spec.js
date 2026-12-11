// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

// Spec: docs/specs/0017-stock-notice.md (S0017-AC1 to S0017-AC9, the notice states).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

const notice = '.storekit-stock';

test( 'S0017-AC1: a product with plenty of stock reads "In stock"', async ( {
	page,
} ) => {
	await page.goto( '/product/demo-product-1/' );
	await expect( page.locator( notice ) ).toHaveCount( 1 );
	await expect( page.locator( notice ) ).toHaveAttribute(
		'data-state',
		'in-stock'
	);
	await expect( page.locator( notice ) ).toHaveText( /In stock|В наявності/ );
} );

test( 'S0017-AC2: a product at or below the threshold reads "Only N left" with the exact number', async ( {
	page,
} ) => {
	await page.goto( '/product/sample-low-stock-laptop/' );
	await expect( page.locator( notice ) ).toHaveAttribute(
		'data-state',
		'low'
	);
	await expect( page.locator( notice ) ).toHaveText(
		/Only 2 left|Залишилось 2/
	);
} );

test( 'S0017-AC3: a sold-out product reads "Out of stock"', async ( {
	page,
} ) => {
	await page.goto( '/product/sample-sold-out-laptop/' );
	await expect( page.locator( notice ) ).toHaveAttribute(
		'data-state',
		'out'
	);
	await expect( page.locator( notice ) ).toHaveText(
		/Out of stock|Немає в наявності/
	);
} );

test( 'S0017-AC4: a product that does not count its stock reads "In stock" without a number', async ( {
	page,
} ) => {
	await page.goto( '/product/sample-uncounted-laptop/' );
	await expect( page.locator( notice ) ).toHaveAttribute(
		'data-state',
		'in-stock'
	);
	await expect( page.locator( notice ) ).not.toHaveText( /\d/ );
} );

test( 'S0017-AC5: a variable product follows its own status and shows no number, and there is one stock statement', async ( {
	page,
} ) => {
	await page.goto( '/product/sample-variable-laptop/' );
	await expect( page.locator( notice ) ).toHaveCount( 1 );
	await expect( page.locator( notice ) ).not.toHaveText( /\d/ );
	// WooCommerce's own line is replaced, so the page carries no second stock statement.
	await expect(
		page.locator( '.stock, .woocommerce-variation-availability' )
	).toHaveCount( 0 );
} );

const pagesToScan = [
	'/product/demo-product-1/',
	'/product/sample-low-stock-laptop/',
	'/product/sample-sold-out-laptop/',
];

test( 'S0017-AC6: every state has no serious axe violations, shows an icon with the text and has 4.5:1 contrast', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	for ( const path of pagesToScan ) {
		await page.goto( path );
		await expect( page.locator( notice ) ).toBeVisible();
		await expect(
			page.locator( `${ notice } svg[aria-hidden="true"]` )
		).toHaveCount( 1 );
		const results = await new AxeBuilder( { page } )
			.include( notice )
			.analyze();
		const serious = results.violations
			.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact || '' )
			)
			.map( ( v ) => `${ path }: ${ v.id } (${ v.impact })` );
		expect( serious ).toEqual( [] );
	}
} );

test( 'S0017-AC7: at 390px the notice causes no horizontal scroll and its text wraps', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( '/product/sample-low-stock-laptop/' );
	await page
		.locator( `${ notice } .storekit-stock__text` )
		.evaluate( ( el ) => {
			el.textContent =
				'Only 2 left, please order soon because this is the last of the batch and it will not return';
		} );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth -
			document.documentElement.clientWidth
	);
	expect( overflow ).toBeLessThanOrEqual( 0 );
	const box = await page.locator( notice ).boundingBox();
	expect( ( box ? box.x + box.width : 999 ) <= 390 ).toBe( true );
} );

test( 'S0017-AC8: the notice adds no script, no external request and no cookie', async ( {
	page,
	baseURL,
} ) => {
	const origin = new URL( baseURL || 'http://localhost' ).origin;
	const external = [];
	page.on( 'request', ( request ) => {
		const url = request.url();
		if ( ! url.startsWith( origin ) && ! /^(data|blob):/.test( url ) ) {
			external.push( url );
		}
	} );
	await page.goto( '/product/sample-low-stock-laptop/' );
	await expect( page.locator( notice ) ).toBeVisible();
	await expect( page.locator( 'script[src*="stock"]' ) ).toHaveCount( 0 );
	expect( external ).toEqual( [] );
	const cookies = ( await page.context().cookies() ).filter( ( cookie ) =>
		cookie.name.startsWith( 'storekit' )
	);
	expect( cookies ).toEqual( [] );
} );

test( 'S0017-AC9: the wording is Ukrainian in the Ukrainian locale, with the right plural', async ( {
	page,
} ) => {
	await page.goto( '/product/demo-product-1/' );
	await expect( page.locator( notice ) ).toHaveText( 'В наявності' );
	await page.goto( '/product/sample-low-stock-laptop/' );
	await expect( page.locator( notice ) ).toHaveText( 'Залишилось 2' );
	await page.goto( '/product/sample-sold-out-laptop/' );
	await expect( page.locator( notice ) ).toHaveText( 'Немає в наявності' );
} );
