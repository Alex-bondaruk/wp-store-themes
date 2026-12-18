// @ts-check
/* eslint-disable @wordpress/no-global-active-element -- The page under test is read through page.evaluate, not an editor iframe. */
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { isBlock } = require( './theme' );

// Spec: docs/specs/0024-back-to-top.md (S0024-AC1 to S0024-AC9, the back-to-top button).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

// The first control of a page is its skip link; Frame's block theme names the target differently.
const skipTarget = isBlock ? '#wp--skip-link--target' : '#content';

const button = '[data-storekit-top]';

/**
 * Scrolls the page to an absolute offset and waits for the button state to settle.
 *
 * @param {import('@playwright/test').Page} page Page.
 * @param {number}                          top  Offset in pixels.
 */
async function scrollTo( page, top ) {
	await page.evaluate( ( y ) => window.scrollTo( 0, y ), top );
	await page.evaluate(
		() =>
			new Promise( ( resolve ) =>
				window.requestAnimationFrame( () =>
					window.requestAnimationFrame( resolve )
				)
			)
	);
}

test( 'S0024-AC1: the button is hidden and not reachable by keyboard on a short or unscrolled page', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 1280, height: 600 } );
	await page.goto( '/shop/' );
	await expect( page.locator( button ) ).toBeHidden();
	await scrollTo( page, 600 );
	await expect( page.locator( button ) ).toBeHidden();
	// A viewport taller than the page: nothing to scroll back from.
	await page.setViewportSize( { width: 1280, height: 6000 } );
	await page.goto( '/shop/' );
	await expect( page.locator( button ) ).toBeHidden();
	// Hidden controls are skipped by Tab.
	for ( let press = 0; press < 60; press++ ) {
		await page.keyboard.press( 'Tab' );
		const onButton = await page.evaluate( () =>
			document.activeElement?.hasAttribute( 'data-storekit-top' )
		);
		expect( onButton ).toBe( false );
	}
} );

test( 'S0024-AC2: after more than two viewport heights of scroll the button is visible', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 1280, height: 400 } );
	await page.goto( '/shop/' );
	const height = await page.evaluate(
		() => document.documentElement.scrollHeight
	);
	expect( height ).toBeGreaterThan( 1400 );
	await scrollTo( page, 700 );
	await expect( page.locator( button ) ).toBeHidden();
	await scrollTo( page, 900 );
	await expect( page.locator( button ) ).toBeVisible();
} );

test( 'S0024-AC3: activating the button returns to the top and hides it', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 1280, height: 400 } );
	await page.goto( '/shop/' );
	await scrollTo( page, 1200 );
	await page.locator( button ).click();
	await expect.poll( () => page.evaluate( () => window.scrollY ) ).toBe( 0 );
	await expect( page.locator( button ) ).toBeHidden();
} );

test( 'S0024-AC4: after a keyboard activation the next Tab lands on the first control of the page', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 1280, height: 400 } );
	await page.goto( '/shop/' );
	await scrollTo( page, 1200 );
	await page.locator( button ).focus();
	await page.keyboard.press( 'Enter' );
	await expect.poll( () => page.evaluate( () => window.scrollY ) ).toBe( 0 );
	await page.keyboard.press( 'Tab' );
	const href = await page.evaluate( () =>
		document.activeElement
			? document.activeElement.getAttribute( 'href' )
			: null
	);
	expect( href ).toBe( skipTarget );
	expect(
		await page.evaluate( () =>
			document.activeElement?.hasAttribute( 'data-storekit-top' )
		)
	).toBe( false );
} );

test( 'S0024-AC5: with reduced motion the page jumps without smooth scrolling', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 1280, height: 400 } );
	await page.goto( '/shop/' );
	await scrollTo( page, 1200 );
	await page.evaluate( () => {
		const original = window.scrollTo.bind( window );
		window.storekitBehaviour = null;
		window.scrollTo = ( ...args ) => {
			window.storekitBehaviour = args[ 0 ] && args[ 0 ].behavior;
			return original( ...args );
		};
	} );
	await page.locator( button ).click();
	expect( await page.evaluate( () => window.storekitBehaviour ) ).toBe(
		'auto'
	);
	// The same click without the preference scrolls smoothly.
	await page.emulateMedia( { reducedMotion: 'no-preference' } );
	await scrollTo( page, 1200 );
	await page.locator( button ).click();
	expect( await page.evaluate( () => window.storekitBehaviour ) ).toBe(
		'smooth'
	);
} );

test( 'S0024-AC6: on the product page the button does not overlap the sticky bar', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 1280, height: 400 } );
	await page.goto( '/product/demo-product-1/' );
	await scrollTo( page, 1200 );
	const bar = page.locator( '[data-storekit-sticky]' );
	await expect( bar ).toBeVisible();
	await expect( page.locator( button ) ).toBeVisible();
	const overlap = await page.evaluate( () => {
		const a = document
			.querySelector( '[data-storekit-top]' )
			.getBoundingClientRect();
		const b = document
			.querySelector( '[data-storekit-sticky]' )
			.getBoundingClientRect();
		return (
			a.left < b.right &&
			a.right > b.left &&
			a.top < b.bottom &&
			a.bottom > b.top
		);
	} );
	expect( overlap ).toBe( false );
} );

test( 'S0024-AC7: the visible button has no serious axe violations, a name, 44px, 3:1 contrast and no horizontal scroll at 390px', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 500 } );
	await page.goto( '/shop/' );
	await scrollTo( page, 1500 );
	await expect( page.locator( button ) ).toBeVisible();
	const results = await new AxeBuilder( { page } ).analyze();
	const serious = results.violations
		.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact || '' ) )
		.filter( ( v ) => JSON.stringify( v.nodes ).includes( 'storekit-top' ) )
		.map( ( v ) => `${ v.id } (${ v.impact })` );
	expect( serious ).toEqual( [] );
	await expect( page.locator( button ) ).toHaveAttribute(
		'aria-label',
		/.+/
	);
	const box = await page.locator( button ).boundingBox();
	expect( box.width ).toBeGreaterThanOrEqual( 44 );
	expect( box.height ).toBeGreaterThanOrEqual( 44 );
	const ratios = await page.evaluate( () => {
		const channels = ( value ) =>
			( value.match( /[\d.]+/g ) || [] ).slice( 0, 3 ).map( Number );
		const luminance = ( value ) => {
			const [ r, g, b ] = channels( value ).map( ( c ) => {
				const v = c / 255;
				return v <= 0.03928
					? v / 12.92
					: Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
			} );
			return 0.2126 * r + 0.7152 * g + 0.0722 * b;
		};
		const ratio = ( a, b ) => {
			const [ hi, lo ] = [ luminance( a ), luminance( b ) ].sort(
				( x, y ) => y - x
			);
			return ( hi + 0.05 ) / ( lo + 0.05 );
		};
		const style = window.getComputedStyle(
			document.querySelector( '[data-storekit-top]' )
		);
		const pageBackground = window.getComputedStyle(
			document.body
		).backgroundColor;
		return {
			icon: ratio( style.color, style.backgroundColor ),
			page: ratio( style.backgroundColor, pageBackground ),
		};
	} );
	expect( ratios.icon ).toBeGreaterThanOrEqual( 3 );
	expect( ratios.page ).toBeGreaterThanOrEqual( 3 );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( overflow ).toBe( false );
} );

test( 'S0024-AC8: the script is local and deferred and adds no external request or cookie', async ( {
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
	await page.setViewportSize( { width: 1280, height: 400 } );
	await page.goto( '/shop/' );
	const script = page.locator( 'script[src*="back-to-top.js"]' );
	await expect( script ).toHaveCount( 1 );
	await expect( script ).toHaveAttribute( 'defer', /.*/ );
	await scrollTo( page, 1200 );
	await expect( page.locator( button ) ).toBeVisible();
	expect( external ).toEqual( [] );
	const names = ( await page.context().cookies() ).map( ( c ) => c.name );
	expect( names.filter( ( n ) => /storekit/i.test( n ) ) ).toEqual( [] );
} );

test( 'S0024-AC9: in the Ukrainian locale the button name is Ukrainian', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 1280, height: 400 } );
	await page.goto( '/shop/' );
	const lang = await page.locator( 'html' ).getAttribute( 'lang' );
	test.skip(
		! /^uk/.test( lang || '' ),
		'The site runs in another language'
	);
	await scrollTo( page, 1200 );
	await expect(
		page.getByRole( 'button', { name: 'Нагору' } )
	).toBeVisible();
} );
