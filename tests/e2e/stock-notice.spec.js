// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0017-stock-notice.md (S0017-AC1 to S0017-AC5, the notice states).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

// Themes join slice by slice; the rest are skipped until their slice lands.
const ready = [ 'pure' ];
test.beforeEach( () => {
	test.skip(
		! ready.includes( prefix ),
		'This theme joins in a later slice of spec 0017'
	);
} );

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
