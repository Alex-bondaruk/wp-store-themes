// @ts-check
const { test, expect } = require( '@playwright/test' );
const { isBlock } = require( './theme' );

// Spec: docs/specs/0011-wishlist.md (S0011-AC1 to S0011-AC4, first slice: classic themes, guest list in the browser).
// Needs scripts/seed-pages.sh. The block theme joins in the last slice of the spec.
test.skip( isBlock, 'Block theme joins in a later slice' );

const button = '.storekit-wishlist-button';
const count = '[data-storekit-wishlist-count]';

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
