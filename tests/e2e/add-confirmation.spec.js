// @ts-check
const { test, expect } = require( '@playwright/test' );

// Spec: docs/specs/0021-add-to-cart-confirmation.md (S0021-AC1 to S0021-AC10, the catalog confirmation).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.
// Slice 1 covers Pure; the other themes join in later slices.

const slice = [ 'pure' ];
test.skip(
	! slice.includes( process.env.THEME_SLUG || 'pure' ),
	'this theme joins in a later slice'
);

const region = '[data-storekit-add]';
const card = ( n ) => `li.product:has(a[href*="/demo-product-${ n }/"])`;
const addButton = ( n ) => `${ card( n ) } a.add_to_cart_button`;

test( 'S0021-AC1: a successful add names the product and offers a link to the cart', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	await page.locator( addButton( 1 ) ).click();
	await expect( page.locator( region ) ).toHaveAttribute( 'data-open', '' );
	await expect( page.locator( region ) ).toContainText( 'Demo product 1' );
	await expect( page.locator( `${ region } a` ) ).toHaveAttribute(
		'href',
		/\/cart\/?$/
	);
} );

test( 'S0021-AC2: a second add updates the one message', async ( { page } ) => {
	await page.goto( '/shop/' );
	await page.locator( addButton( 1 ) ).click();
	await expect( page.locator( region ) ).toContainText( 'Demo product 1' );
	await page.locator( addButton( 2 ) ).click();
	await expect( page.locator( region ) ).toContainText( 'Demo product 2' );
	await expect( page.locator( region ) ).toHaveCount( 1 );
	await expect( page.locator( region ) ).not.toContainText(
		'Demo product 1'
	);
} );

test( 'S0021-AC3: the message goes away after five seconds or on Escape, and focus does not move', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	const button = page.locator( addButton( 1 ) );
	await button.click();
	await expect( page.locator( region ) ).toHaveAttribute( 'data-open', '' );
	await page.keyboard.press( 'Escape' );
	await expect( page.locator( region ) ).not.toHaveAttribute(
		'data-open',
		''
	);
	const focused = await page.evaluate(
		() => document.activeElement && document.activeElement.className
	);
	expect( focused ).toContain( 'add_to_cart_button' );
	await page.locator( addButton( 2 ) ).click();
	await expect( page.locator( region ) ).toHaveAttribute( 'data-open', '' );
	await expect( page.locator( region ) ).not.toHaveAttribute(
		'data-open',
		'',
		{ timeout: 8000 }
	);
} );

test( 'S0021-AC4: a failed add shows no confirmation', async ( { page } ) => {
	await page.route( '**/?wc-ajax=add_to_cart', ( route ) =>
		route.fulfill( {
			contentType: 'application/json',
			body: JSON.stringify( {
				error: true,
				product_url: 'http://localhost:8103/shop/',
			} ),
		} )
	);
	await page.goto( '/shop/' );
	await page.locator( addButton( 1 ) ).click();
	await page.waitForTimeout( 1000 );
	await expect( page.locator( region ) ).not.toHaveAttribute(
		'data-open',
		''
	);
	await expect( page.locator( '[data-storekit-add-text]' ) ).toHaveText( '' );
} );
