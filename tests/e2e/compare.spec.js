// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { isBlock } = require( './theme' );

// Spec: docs/specs/0012-compare.md (S0012-AC1 to S0012-AC5, comparison in the browser, all six themes).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

// Frame (block theme) joins in slice 3 of the spec; until then its comparison control does not exist.
test.beforeEach( () => {
	test.skip( isBlock, 'Frame joins in slice 3 of spec 0012' );
} );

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
