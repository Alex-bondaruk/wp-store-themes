// @ts-check
/* eslint-disable @wordpress/no-global-active-element -- The page under test is read through page.evaluate, not an editor iframe. */
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { isBlock } = require( './theme' );

// Spec: docs/specs/0025-frame-image-lightbox.md (S0025-AC1 to S0025-AC11, the lightbox on Frame).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh (the hidden demo product with two images).

// The classic themes use WooCommerce's PhotoSwipe (spec 0023); this native dialog is Frame only.
test.skip( ! isBlock, 'Classic themes use PhotoSwipe (spec 0023)' );

const PRODUCT = '/product/demo-lightbox/';
const dialog = 'dialog.storekit-lightbox[open]';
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

test( 'S0025-AC1: clicking the main image opens the large image in a dialog', async ( {
	page,
} ) => {
	await openLightbox( page );
	await expect(
		page.locator( `${ dialog } img[src*="demo-gallery"]` )
	).toBeVisible();
	await expect( page ).toHaveURL( /demo-lightbox/ );
} );

test( 'S0025-AC2: Escape and the close button close it and focus returns to the image link', async ( {
	page,
} ) => {
	await openLightbox( page );
	await page.keyboard.press( 'Escape' );
	await expect( page.locator( dialog ) ).toHaveCount( 0 );
	await expect( page.locator( mainLink ).first() ).toBeFocused();
	await page.locator( mainLink ).first().click();
	await expect( page.locator( dialog ) ).toBeVisible();
	await page.locator( `${ dialog } .storekit-lightbox__close` ).click();
	await expect( page.locator( dialog ) ).toHaveCount( 0 );
} );

test( 'S0025-AC3: Tab keeps focus inside the open dialog', async ( {
	page,
} ) => {
	await openLightbox( page );
	for ( let press = 0; press < 6; press++ ) {
		await page.keyboard.press( 'Tab' );
		const inside = await page.evaluate(
			() =>
				!! document.activeElement &&
				!! document.activeElement.closest( 'dialog.storekit-lightbox' )
		);
		expect( inside ).toBe( true );
	}
} );

test( 'S0025-AC4: a click on the backdrop closes it', async ( { page } ) => {
	await openLightbox( page );
	await page.mouse.click( 2, 2 );
	await expect( page.locator( dialog ) ).toHaveCount( 0 );
} );

test( 'S0025-AC5: a product without images has no trigger and no error', async ( {
	page,
} ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	await page.goto( '/shop/' );
	await page.locator( 'li.wc-block-product a' ).first().click();
	await expect( page.locator( mainLink ) ).toHaveCount( 0 );
	await expect( page.locator( 'dialog.storekit-lightbox' ) ).toHaveCount( 0 );
	expect( errors ).toEqual( [] );
} );

test( 'S0025-AC6: the open dialog has no serious axe violations and a 44px close control', async ( {
	page,
} ) => {
	await openLightbox( page );
	const results = await new AxeBuilder( { page } )
		.include( 'dialog.storekit-lightbox' )
		.analyze();
	const serious = results.violations
		.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact || '' ) )
		.map( ( v ) => `${ v.id } (${ v.impact })` );
	expect( serious ).toEqual( [] );
	const box = await page
		.locator( `${ dialog } .storekit-lightbox__close` )
		.boundingBox();
	expect( box ).not.toBeNull();
	expect( box.width ).toBeGreaterThanOrEqual( 44 );
	expect( box.height ).toBeGreaterThanOrEqual( 44 );
} );

test( 'S0025-AC7: at 390px the page has no horizontal scroll and the image fits the screen', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await openLightbox( page );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( overflow ).toBe( false );
	const box = await page
		.locator( `${ dialog } img[src*="demo-gallery"]` )
		.boundingBox();
	expect( box ).not.toBeNull();
	expect( box.x ).toBeGreaterThanOrEqual( 0 );
	expect( box.x + box.width ).toBeLessThanOrEqual( 390 );
	expect( box.y + box.height ).toBeLessThanOrEqual( 800 );
} );

test( 'S0025-AC8: with reduced motion the dialog does not animate', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await openLightbox( page );
	const durations = await page.evaluate( () =>
		Array.from(
			document.querySelectorAll(
				'dialog.storekit-lightbox, dialog.storekit-lightbox *'
			)
		).flatMap( ( el ) => {
			const style = window.getComputedStyle( el );
			return [ style.transitionDuration, style.animationDuration ]
				.join( ',' )
				.split( ',' )
				.map( ( value ) => parseFloat( value ) || 0 );
		} )
	);
	expect( durations.every( ( value ) => value === 0 ) ).toBe( true );
} );

test( 'S0025-AC9: every script is local and the dialog adds no external request or cookie', async ( {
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
	expect( names.filter( ( n ) => /lightbox|storekit/i.test( n ) ) ).toEqual(
		[]
	);
} );

test( 'S0025-AC10: in the Ukrainian locale the close control is Ukrainian', async ( {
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
	await expect(
		page.getByRole( 'button', { name: 'Закрити' } )
	).toBeVisible();
} );

test( 'S0025-AC11: the script loads on product pages only', async ( {
	page,
} ) => {
	await page.goto( PRODUCT );
	await expect(
		page.locator( 'script[src*="image-lightbox.js"]' )
	).toHaveCount( 1 );
	for ( const path of [ '/', '/shop/', '/cart/' ] ) {
		await page.goto( path );
		await expect(
			page.locator( 'script[src*="image-lightbox.js"]' )
		).toHaveCount( 0 );
	}
} );

test( 'S0025-AC1: the dialog shows the image the link points to when it opens', async ( {
	page,
} ) => {
	await openLightbox( page );
	await page.keyboard.press( 'Escape' );
	// WooCommerce rewrites the link when a variation is picked; the dialog must follow it.
	await page.evaluate( ( sel ) => {
		const link = document.querySelector( sel );
		link.href = link.href.replace( 'demo-gallery-1', 'demo-gallery-2' );
	}, mainLink );
	await page.locator( mainLink ).first().click();
	await expect(
		page.locator( `${ dialog } img[src*="demo-gallery-2"]` )
	).toBeVisible();
} );
