// @ts-check
const { test, expect } = require( '@playwright/test' );
const { isBlock } = require( './theme' );

// Spec: docs/specs/0023-product-image-lightbox.md (S0023-AC1 to S0023-AC10, WooCommerce's lightbox).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh (the hidden demo product with two images).

// Frame opts in with slice 3 of the spec; until then its suite skips these tests.
test.skip( isBlock, 'Frame opts in with slice 3 (spec 0023)' );

const PRODUCT = '/product/demo-lightbox/';
const dialog = '.pswp.pswp--open';
const mainLink = '.woocommerce-product-gallery__image a';

/**
 * Opens the lightbox from the main image.
 *
 * @param {import('@playwright/test').Page} page Page.
 */
async function openLightbox( page ) {
	await page.goto( PRODUCT );
	await page.locator( mainLink ).first().click();
	await expect( page.locator( dialog ) ).toBeVisible();
}

test( 'S0023-AC1: clicking the main image opens the large image in a dialog', async ( {
	page,
} ) => {
	await openLightbox( page );
	await expect( page.locator( dialog ) ).toHaveAttribute( 'role', 'dialog' );
	await expect(
		page.locator( `${ dialog } .pswp__img[src*="demo-gallery"]` ).first()
	).toBeVisible();
} );

test( 'S0023-AC2: Escape and the close button close it and focus returns to the image link', async ( {
	page,
} ) => {
	await openLightbox( page );
	await page.keyboard.press( 'Escape' );
	await expect( page.locator( dialog ) ).toHaveCount( 0 );
	await expect( page.locator( mainLink ).first() ).toBeFocused();
	await page.locator( mainLink ).first().click();
	await expect( page.locator( dialog ) ).toBeVisible();
	await page.locator( `${ dialog } .pswp__button--close` ).click();
	await expect( page.locator( dialog ) ).toHaveCount( 0 );
} );

test( 'S0023-AC3: Tab keeps focus inside the open dialog', async ( {
	page,
} ) => {
	await openLightbox( page );
	for ( let press = 0; press < 12; press++ ) {
		await page.keyboard.press( 'Tab' );
		const inside = await page.evaluate(
			() =>
				!! document.activeElement &&
				!! document.activeElement.closest( '.pswp' )
		);
		expect( inside ).toBe( true );
	}
} );

test( 'S0023-AC4: the next control and the right arrow key show the next image', async ( {
	page,
} ) => {
	await openLightbox( page );
	const counter = page.locator( `${ dialog } .pswp__counter` );
	await expect( counter ).toHaveText( /1\s*\/\s*2/ );
	await page.locator( `${ dialog } .pswp__button--arrow--right` ).click();
	await expect( counter ).toHaveText( /2\s*\/\s*2/ );
	await page.keyboard.press( 'ArrowLeft' );
	await expect( counter ).toHaveText( /1\s*\/\s*2/ );
	await page.keyboard.press( 'ArrowRight' );
	await expect( counter ).toHaveText( /2\s*\/\s*2/ );
} );

test( 'S0023-AC5: a product without images has no lightbox trigger and no error', async ( {
	page,
} ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	await page.goto( '/product/demo-product-1/' );
	await page.waitForLoadState( 'networkidle' );
	await expect(
		page.locator( '.woocommerce-product-gallery__trigger' )
	).toHaveCount( 0 );
	await expect( page.locator( '.woocommerce-product-gallery' ) ).toHaveClass(
		/woocommerce-product-gallery--without-images/
	);
	expect( errors ).toEqual( [] );
} );
