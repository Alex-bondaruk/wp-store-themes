// @ts-check
/* eslint-disable @wordpress/no-global-active-element -- The page under test is read through page.evaluate, not an editor iframe. */
const { test, expect } = require( '@playwright/test' );
const { selectors, isBlock } = require( './theme' );

// The focus ring must stand out from the surface it sits on (WCAG 2.4.7 and 1.4.11, at least 3:1). The ring colour
// is global, so dark surfaces (the add-to-cart toast, Mart's top bar and menu) need their own. Review of 2026-12-17.
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

/**
 * Contrast ratio between the focus ring of the focused element and the surface behind it.
 *
 * @param {import('@playwright/test').Page} page Page.
 * @return {Promise<number>} The ratio.
 */
function ringContrast( page ) {
	return page.evaluate( () => {
		const toRgb = ( value ) => {
			const canvas = document.createElement( 'canvas' );
			canvas.width = 1;
			canvas.height = 1;
			const ctx = canvas.getContext( '2d' );
			ctx.clearRect( 0, 0, 1, 1 );
			ctx.fillStyle = value;
			ctx.fillRect( 0, 0, 1, 1 );
			const [ r, g, b, a ] = ctx.getImageData( 0, 0, 1, 1 ).data;
			return { r, g, b, a: a / 255 };
		};
		const luminance = ( { r, g, b } ) => {
			const channel = ( c ) => {
				const v = c / 255;
				return v <= 0.03928
					? v / 12.92
					: ( ( v + 0.055 ) / 1.055 ) ** 2.4;
			};
			return (
				0.2126 * channel( r ) +
				0.7152 * channel( g ) +
				0.0722 * channel( b )
			);
		};
		const focused = document.activeElement;
		const ring = toRgb( window.getComputedStyle( focused ).outlineColor );
		let surface = { r: 255, g: 255, b: 255, a: 1 };
		// The ring is drawn outside the element, so the surface is whatever sits behind its parent.
		for ( let el = focused.parentElement; el; el = el.parentElement ) {
			const bg = toRgb( window.getComputedStyle( el ).backgroundColor );
			if ( bg.a > 0.5 ) {
				surface = bg;
				break;
			}
		}
		const [ hi, lo ] = [ luminance( ring ), luminance( surface ) ].sort(
			( a, b ) => b - a
		);
		return ( hi + 0.05 ) / ( lo + 0.05 );
	} );
}

/**
 * Focuses an element the way a keyboard user does, so :focus-visible applies.
 *
 * @param {import('@playwright/test').Page}    page Page.
 * @param {import('@playwright/test').Locator} link Element to focus.
 */
async function focusByKeyboard( page, link ) {
	await page.keyboard.press( 'Tab' );
	await link.focus();
}

test( 'the add-to-cart toast shows a visible focus ring', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.goto( '/shop/' );
	await page.locator( selectors.addToCart ).first().click();
	const link = page.locator( '.storekit-add[data-open] a' ).first();
	await expect( link ).toBeVisible();
	await focusByKeyboard( page, link );
	expect( await ringContrast( page ) ).toBeGreaterThanOrEqual( 3 );
} );

test( 'Mart: the top bar and the menu show a visible focus ring', async ( {
	page,
} ) => {
	test.skip( isBlock || process.env.THEME_SLUG !== 'mart', 'Mart only' );
	await page.setViewportSize( { width: 1280, height: 800 } );
	await page.goto( '/' );
	for ( const sel of [ '.mart-topbar a', '.mart-header__nav a' ] ) {
		const link = page.locator( sel ).first();
		if ( ( await link.count() ) === 0 ) {
			continue;
		}
		await focusByKeyboard( page, link );
		expect( await ringContrast( page ), sel ).toBeGreaterThanOrEqual( 3 );
	}
} );
