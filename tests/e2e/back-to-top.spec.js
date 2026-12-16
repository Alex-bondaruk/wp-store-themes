// @ts-check
const { test, expect } = require( '@playwright/test' );

// Spec: docs/specs/0024-back-to-top.md (S0024-AC1 to S0024-AC9, the back-to-top button).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

// Slice 1 styles and opts in Pure only; the other themes join in slice 2 and this gate goes away then.
test.skip(
	( process.env.THEME_SLUG || 'pure' ) !== 'pure',
	'Only Pure has the button until slice 2 (spec 0024)'
);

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
	expect( href ).toBe( '#content' );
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
