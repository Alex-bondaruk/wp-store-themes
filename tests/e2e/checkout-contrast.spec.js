// @ts-check
const { test, expect } = require( '@playwright/test' );
const { isBlock, selectors, addToCart } = require( './theme' );

// The payment method description must have a text contrast of at least 4.5:1 (WCAG 1.4.3) on its box.
// Review of 2026-12-17: Pure measured 4.15 and Folio 3.75. Needs scripts/seed-demo.sh (cash on delivery).
test( 'the payment method description is readable on its box', async ( {
	page,
} ) => {
	test.skip( isBlock, 'The block checkout has its own markup' );
	await page.goto( '/shop/' );
	await addToCart( page, page.locator( selectors.addToCart ).first() );
	await expect( page.locator( selectors.cartCount ).first() ).toHaveText(
		'1'
	);
	await page.goto( '/checkout/' );
	const box = page.locator( '#payment .payment_box' ).first();
	await expect( box ).toBeVisible();

	const ratio = await box.evaluate( ( el ) => {
		const toRgb = ( value ) => {
			const canvas = document.createElement( 'canvas' );
			canvas.width = 1;
			canvas.height = 1;
			const ctx = canvas.getContext( '2d' );
			ctx.fillStyle = value;
			ctx.fillRect( 0, 0, 1, 1 );
			const [ r, g, b ] = ctx.getImageData( 0, 0, 1, 1 ).data;
			return { r, g, b };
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
		const style = window.getComputedStyle( el );
		const [ hi, lo ] = [
			luminance( toRgb( style.color ) ),
			luminance( toRgb( style.backgroundColor ) ),
		].sort( ( a, b ) => b - a );
		return ( hi + 0.05 ) / ( lo + 0.05 );
	} );
	expect( ratio ).toBeGreaterThanOrEqual( 4.5 );
} );
