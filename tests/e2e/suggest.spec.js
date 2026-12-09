// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0015-search-suggestions.md (S0015-AC1 to S0015-AC5, ARIA combobox over the product search).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

// The other themes get the field in their own slice of the spec.
test.beforeEach( () => {
	test.skip(
		prefix !== 'mart',
		'Only Mart has the field so far (slice 1 of spec 0015)'
	);
} );

const field = '.mart-header input[name="s"]';
const options = '.mart-header [role="option"]';

async function type( page, text ) {
	await page.goto( '/' );
	await page.locator( field ).fill( '' );
	await page.locator( field ).pressSequentially( text, { delay: 20 } );
}

test( 'S0015-AC1: two characters show up to six products with image, name and price', async ( {
	page,
} ) => {
	await type( page, 'dem' );
	const products = page.locator( '.mart-header .storekit-suggest__product' );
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
		page.locator( '.mart-header [data-storekit-suggest-panel]' )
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
		page.locator( '.mart-header [data-storekit-suggest-none]' )
	).toBeVisible();
	await expect(
		page.locator( '.mart-header .storekit-suggest__product' )
	).toHaveCount( 0 );
	await page.locator( '.mart-header .storekit-suggest__all' ).click();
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
	await page.goto( '/' );
	await page.locator( field ).fill( 'demo' );
	await page.locator( '.mart-header button[type="submit"]' ).click();
	await expect( page ).toHaveURL( /[?&]s=demo/ );
	await expect( page ).toHaveURL( /post_type=product/ );
	await expect( page.locator( 'body' ) ).toContainText( 'Demo product' );
	await context.close();
} );
