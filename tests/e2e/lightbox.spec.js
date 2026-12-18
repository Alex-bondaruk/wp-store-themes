// @ts-check
/* eslint-disable @wordpress/no-global-active-element -- The page under test is read through page.evaluate, not an editor iframe. */
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { isBlock } = require( './theme' );

// Spec: docs/specs/0023-product-image-lightbox.md (S0023-AC1 to S0023-AC10, WooCommerce's lightbox).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh (the hidden demo product with two images).

// Frame keeps its gallery plain on purpose (spec 0010: the slider, zoom and lightbox scripts delay the largest paint),
// so the lightbox is a classic-theme feature; see the change log of spec 0023.
test.skip( isBlock, 'Frame keeps a plain gallery (spec 0023)' );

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

test( 'S0023-AC5: a product without images has no image link to open and no error', async ( {
	page,
} ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	await page.goto( '/product/demo-product-1/' );
	await page.waitForLoadState( 'networkidle' );
	// The image link is the trigger; the placeholder has none, so there is nothing to open.
	await expect( page.locator( mainLink ) ).toHaveCount( 0 );
	await expect( page.locator( '.pswp' ) ).not.toHaveClass( /pswp--open/ );
	await expect( page.locator( '.woocommerce-product-gallery' ) ).toHaveClass(
		/woocommerce-product-gallery--without-images/
	);
	expect( errors ).toEqual( [] );
} );

test( 'S0023-AC6: the open lightbox has no serious axe violations and 44px controls', async ( {
	page,
} ) => {
	await openLightbox( page );
	await page.waitForTimeout( 600 );
	const results = await new AxeBuilder( { page } )
		.include( '.pswp' )
		.analyze();
	const serious = results.violations
		.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact || '' ) )
		.map( ( v ) => `${ v.id } (${ v.impact })` );
	expect( serious ).toEqual( [] );
	const small = await page.evaluate( () =>
		Array.from(
			document.querySelectorAll(
				'.pswp__button--close, .pswp__button--arrow--left, .pswp__button--arrow--right'
			)
		)
			.filter( ( el ) => {
				const r = el.getBoundingClientRect();
				return r.width > 0 && ( r.width < 44 || r.height < 44 );
			} )
			.map( ( el ) => el.className )
	);
	expect( small ).toEqual( [] );
} );

test( 'S0023-AC7: at 390px the page has no horizontal scroll and the image fits the screen', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await openLightbox( page );
	await page.waitForTimeout( 600 );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( overflow ).toBe( false );
	const box = await page
		.locator( `${ dialog } .pswp__img[src*="demo-gallery"]` )
		.first()
		.boundingBox();
	expect( box ).not.toBeNull();
	expect( box.width ).toBeLessThanOrEqual( 390 );
} );

test( 'S0023-AC8: with reduced motion the lightbox does not animate', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await openLightbox( page );
	const durations = await page.evaluate( () =>
		Array.from(
			document.querySelectorAll( '.pswp, .pswp__bg, .pswp__scroll-wrap' )
		).map( ( el ) => {
			const style = window.getComputedStyle( el );
			return [ style.transitionDuration, style.animationDuration ]
				.join( ',' )
				.split( ',' )
				.map( ( value ) => parseFloat( value ) || 0 );
		} )
	);
	expect( durations.flat().every( ( value ) => value === 0 ) ).toBe( true );
} );

test( 'S0023-AC9: every script is local and the lightbox adds no external request or cookie', async ( {
	page,
	baseURL,
} ) => {
	const external = [];
	page.on( 'request', ( r ) => {
		if (
			! /^(data|blob|about):/.test( r.url() ) &&
			! r.url().startsWith( baseURL || '' )
		) {
			external.push( r.url() );
		}
	} );
	await openLightbox( page );
	await page.keyboard.press( 'Escape' );
	await expect( page.locator( dialog ) ).toHaveCount( 0 );
	expect( external ).toEqual( [] );
	const names = ( await page.context().cookies() ).map( ( c ) => c.name );
	expect(
		names.filter( ( n ) => /photoswipe|pswp|storekit/i.test( n ) )
	).toEqual( [] );
} );

test( 'S0023-AC10: in the Ukrainian locale the lightbox controls are Ukrainian', async ( {
	page,
} ) => {
	await page.goto( PRODUCT );
	const lang = await page.locator( 'html' ).getAttribute( 'lang' );
	test.skip(
		! /^uk/.test( lang || '' ),
		'The site runs in another language'
	);
	await page.locator( mainLink ).first().click();
	await expect( page.locator( dialog ) ).toBeVisible();
	await expect( page.locator( dialog ) ).toHaveAttribute(
		'aria-label',
		'Повноекранне зображення'
	);
	await expect(
		page.locator( `${ dialog } .pswp__button--close` )
	).toHaveAttribute( 'aria-label', /Зачинити/ );
	await expect(
		page.locator( `${ dialog } .pswp__button--arrow--right` )
	).toHaveAttribute( 'aria-label', /Далі/ );
} );
