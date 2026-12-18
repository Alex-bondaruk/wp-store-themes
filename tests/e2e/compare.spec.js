// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

// Spec: docs/specs/0012-compare.md (S0012-AC1 to S0012-AC5, comparison in the browser, all six themes).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

const control = '[data-storekit-compare]';
const bar = '[data-storekit-compare-bar]';

async function addFromShop( page, count ) {
	await page.goto( '/shop/' );
	const buttons = page.locator( control );
	for ( let i = 0; i < count; i++ ) {
		await buttons.nth( i ).click();
	}
}

test( 'S0012-AC1: adding products shows the pressed state and the count in the bar', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	const first = page.locator( control ).first();
	await expect( first ).toHaveAttribute( 'aria-pressed', 'false' );
	await expect( page.locator( bar ) ).toBeHidden();
	await first.click();
	await page.locator( control ).nth( 1 ).click();
	await expect( first ).toHaveAttribute( 'aria-pressed', 'true' );
	await expect( page.locator( bar ) ).toBeVisible();
	await expect( page.locator( bar ) ).toContainText( '2' );
} );

test( 'S0012-AC1: the product page has the control too', async ( { page } ) => {
	await page.goto( '/product/demo-product-1/' );
	const button = page.locator( control ).first();
	await button.click();
	await expect( button ).toHaveAttribute( 'aria-pressed', 'true' );
	await expect( page.locator( bar ) ).toContainText( '1' );
} );

test( 'S0012-AC2: a fifth product is refused with a message', async ( {
	page,
} ) => {
	await addFromShop( page, 4 );
	await page.locator( control ).nth( 4 ).click();
	await expect( page.locator( control ).nth( 4 ) ).toHaveAttribute(
		'aria-pressed',
		'false'
	);
	await expect(
		page.locator( '[data-storekit-compare-message]' )
	).toContainText( '4' );
} );

test( 'S0012-AC3: the Compare page shows each product as a column with its attributes as rows', async ( {
	page,
} ) => {
	await addFromShop( page, 3 );
	await page.locator( '[data-storekit-compare-link]' ).click();
	await expect( page ).toHaveURL( /ids=/ );
	const table = page.locator( '.storekit-compare__table' );
	await expect( table.locator( 'thead th[scope="col"]' ) ).toHaveCount( 4 );
	await expect( table.locator( '.storekit-compare__image img' ) ).toHaveCount(
		3
	);
	await expect(
		table.locator( 'tbody th[scope="row"]', { hasText: /memory/i } )
	).toBeVisible();
	await expect(
		table.locator( 'tbody th[scope="row"]', { hasText: /screen size/i } )
	).toBeVisible();
	await expect( table.locator( 'tbody tr' ).first() ).toBeVisible();
} );

test( 'S0012-AC3: opening the page directly continues with the list from the browser', async ( {
	page,
} ) => {
	await addFromShop( page, 2 );
	await page.goto( '/compare/' );
	await expect( page ).toHaveURL( /ids=/ );
	await expect( page.locator( '.storekit-compare__table' ) ).toBeVisible();
} );

test( 'S0012-AC4: "show only differences" hides rows with identical values', async ( {
	page,
} ) => {
	await addFromShop( page, 3 );
	await page.locator( '[data-storekit-compare-link]' ).click();
	const colour = page.locator( 'tbody tr', {
		has: page.locator( 'th', { hasText: /colou?r/i } ),
	} );
	await expect( colour ).toBeVisible();
	await page.locator( '[data-storekit-compare-diff]' ).check();
	await expect( colour ).toBeHidden();
	await page.locator( '[data-storekit-compare-diff]' ).uncheck();
	await expect( colour ).toBeVisible();
} );

test( 'with one product there is nothing to differ, so no "show only differences" control', async ( {
	page,
} ) => {
	await addFromShop( page, 1 );
	await page.locator( '[data-storekit-compare-link]' ).click();
	await expect( page.locator( '.storekit-compare__hint' ) ).toBeVisible();
	// Every row of a single product is "the same", so the control would hide the whole table.
	await expect( page.locator( '[data-storekit-compare-diff]' ) ).toHaveCount(
		0
	);
	await expect( page.locator( 'tbody tr' ).first() ).toBeVisible();
} );

test( 'S0012-AC5: an empty comparison shows an empty state with a link to the shop', async ( {
	page,
} ) => {
	await page.goto( '/compare/' );
	await expect(
		page.locator( '[data-storekit-compare-empty]' )
	).toBeVisible();
	await page.locator( '.storekit-compare__shop' ).click();
	await expect( page ).toHaveURL( /\/shop\/?$/ );
} );

test( 'S0012-AC6: the shop, product and a filled Compare page have no serious axe violations and 44px targets', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 390, height: 900 } );
	await addFromShop( page, 4 );
	const compareUrl = await page
		.locator( '[data-storekit-compare-link]' )
		.getAttribute( 'href' );
	for ( const path of [
		'/shop/',
		'/product/demo-product-1/',
		compareUrl || '/compare/',
	] ) {
		await page.goto( path );
		const results = await new AxeBuilder( { page } ).analyze();
		const serious = results.violations
			.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact || '' )
			)
			.filter(
				( v ) =>
					path.includes( 'compare' ) ||
					JSON.stringify( v.nodes ).includes( 'storekit' )
			)
			.map( ( v ) => `${ v.id } (${ v.impact }) on ${ path }` );
		expect( serious ).toEqual( [] );
		const small = await page.evaluate( () =>
			Array.from(
				document.querySelectorAll(
					'.storekit-compare-button, .storekit-compare-bar__link, .storekit-compare__remove, .storekit-compare__diff, .storekit-compare__shop'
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

test( 'S0012-AC7: the Compare page with four products has no horizontal scroll at 390px', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 900 } );
	await addFromShop( page, 4 );
	await page.locator( '[data-storekit-compare-link]' ).click();
	await expect( page.locator( '.storekit-compare__table' ) ).toBeVisible();
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth -
			document.documentElement.clientWidth
	);
	expect( overflow ).toBeLessThanOrEqual( 0 );
	// The table scrolls inside its own container.
	const inner = await page.evaluate( () => {
		const box = document.querySelector( '.storekit-compare__scroll' );
		return box ? box.scrollWidth - box.clientWidth : -1;
	} );
	expect( inner ).toBeGreaterThan( 0 );
} );

test( 'S0012-AC8: the compare script is deferred and makes no external requests', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	const origin = new URL( page.url() ).origin;
	const script = page.locator( 'script[src*="compare.js"]' );
	await expect( script ).toHaveAttribute( 'defer', /.*/ );
	// Nothing blocks rendering in the head (the script sits in the footer and is deferred).
	await expect(
		page.locator( 'head script[src*="compare.js"]' )
	).toHaveCount( 0 );

	const external = [];
	page.on( 'request', ( request ) => {
		if (
			! request.url().startsWith( origin ) &&
			! /^(data|blob):/.test( request.url() )
		) {
			external.push( request.url() );
		}
	} );
	await addFromShop( page, 2 );
	await page.locator( '[data-storekit-compare-link]' ).click();
	await expect( page.locator( '.storekit-compare__table' ) ).toBeVisible();
	expect( external ).toEqual( [] );
} );

test( 'S0012-AC9: the control, the bar and the Compare page speak Ukrainian in the Ukrainian locale', async ( {
	page,
} ) => {
	// The empty state comes first: once a product is added, the page continues with the saved list.
	await page.goto( '/compare/' );
	await expect(
		page.locator( '[data-storekit-compare-empty]' )
	).toContainText( 'Ви ще не обрали товарів для порівняння.' );
	await expect( page.locator( '.storekit-compare__shop' ) ).toHaveText(
		'Перейти до магазину'
	);
	await page.goto( '/shop/' );
	await expect( page.locator( control ).first() ).toHaveAttribute(
		'aria-label',
		/^Порівняти: /
	);
	await expect( page.locator( control ).first() ).toContainText(
		'Порівняти'
	);
	await page.locator( control ).first().click();
	await expect( page.locator( bar ) ).toContainText(
		'Товарів для порівняння'
	);
	await page.goto( '/shop/' );
	await page.locator( control ).nth( 1 ).click();
	await page.goto( '/compare/' );
	await expect(
		page.locator( 'tbody th[scope="row"]', { hasText: 'Ціна' } )
	).toBeVisible();
	await expect(
		page.locator( '[data-storekit-compare-diff]' )
	).toBeVisible();
	await expect( page.locator( '.storekit-compare__diff' ) ).toContainText(
		'Показати лише відмінності'
	);
} );

test( 'a comparison changed in two tabs keeps both choices', async ( {
	context,
} ) => {
	const first = await context.newPage();
	const second = await context.newPage();
	await first.goto( '/shop/' );
	await second.goto( '/shop/' );
	await first.locator( control ).nth( 0 ).click();
	await second.locator( control ).nth( 1 ).click();
	await expect( second.locator( bar ) ).toContainText( '2' );
	await expect( first.locator( bar ) ).toContainText( '2' );
	await expect( first.locator( control ).nth( 1 ) ).toHaveAttribute(
		'aria-pressed',
		'true'
	);
} );
