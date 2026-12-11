// @ts-check
const { test, expect } = require( '@playwright/test' );

// Spec: docs/specs/0019-free-shipping-progress.md (S0019-AC1 to S0019-AC10, the cart notice).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh (free shipping from 1000 in the catch-all zone).
// Slice 1 covers Pure; the other themes join in later slices.

const notice = '.storekit-shipping';
const bar = `${ notice } [role="progressbar"]`;
const slice = [ 'pure' ];

test.skip(
	! slice.includes( process.env.THEME_SLUG || 'pure' ),
	'this theme joins in a later slice'
);

/**
 * Adds a demo product to the cart from its page.
 *
 * @param {import('@playwright/test').Page} page Page.
 * @param {string}                          slug Product slug.
 * @param {number}                          qty  Quantity.
 */
async function add( page, slug, qty = 1 ) {
	await page.goto( `/product/${ slug }/` );
	await page.locator( 'input.qty' ).fill( String( qty ) );
	await page.locator( 'button[name="add-to-cart"]' ).click();
	await expect( page.locator( '.woocommerce-message' ) ).toBeVisible();
}

test( 'S0019-AC1: below the threshold the notice names the remaining amount and the bar shows the share', async ( {
	page,
} ) => {
	await add( page, 'demo-product-7' ); // 700 of 1000.
	await page.goto( '/cart/' );
	await expect( page.locator( notice ) ).toHaveCount( 1 );
	await expect( page.locator( notice ) ).toHaveAttribute(
		'data-reached',
		'0'
	);
	await expect( page.locator( `${ notice }__text` ) ).toHaveText(
		/Add .*300.* more for free delivery|Додайте ще .*300.* до безкоштовної доставки/
	);
	await expect( page.locator( bar ) ).toHaveAttribute(
		'aria-valuenow',
		'70'
	);
	await expect( page.locator( `${ bar } span` ) ).toHaveCSS(
		'width',
		/^(?!0px)/
	);
} );

test( 'S0019-AC2: at or above the threshold the notice says free delivery is included and the bar is full', async ( {
	page,
} ) => {
	await add( page, 'demo-product-10' ); // Exactly 1000.
	await page.goto( '/cart/' );
	await expect( page.locator( notice ) ).toHaveAttribute(
		'data-reached',
		'1'
	);
	await expect( page.locator( `${ notice }__text` ) ).toHaveText(
		/Free delivery is included|Доставка безкоштовна/
	);
	await expect( page.locator( bar ) ).toHaveAttribute(
		'aria-valuenow',
		'100'
	);
} );

test( 'S0019-AC3: an empty cart prints no notice', async ( { page } ) => {
	await page.goto( '/cart/' );
	await expect( page.locator( notice ) ).toHaveCount( 0 );
} );

test( 'S0019-AC5: a quantity change refreshes the notice to the new subtotal', async ( {
	page,
} ) => {
	await add( page, 'demo-product-7' );
	await page.goto( '/cart/' );
	await expect( page.locator( bar ) ).toHaveAttribute(
		'aria-valuenow',
		'70'
	);
	await page.locator( 'input.qty' ).fill( '2' ); // 1400 reaches the threshold.
	await page.locator( 'button[name="update_cart"]' ).click();
	await expect( page.locator( notice ) ).toHaveAttribute(
		'data-reached',
		'1'
	);
	await expect( page.locator( bar ) ).toHaveAttribute(
		'aria-valuenow',
		'100'
	);
} );
