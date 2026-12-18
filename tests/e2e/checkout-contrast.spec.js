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
	// WooCommerce rebuilds #payment after the page loads, which detaches any element taken earlier
	// (a detached element has no computed style). Wait for it to settle and re-read the element on every try.
	await expect( page.locator( '.blockUI' ) ).toHaveCount( 0 );
	const box = page.locator( '#payment .payment_box' ).first();
	await expect( box ).toBeVisible();

	const measure = () =>
		box.evaluate( ( el ) => {
			// Computed colours are serialised as rgb() or rgba(); anything else is reported, not guessed.
			const parse = ( value ) => {
				const m =
					/^rgba?\(\s*(\d+)[,\s]+(\d+)[,\s]+(\d+)(?:[,\s/]+([\d.]+%?))?\s*\)$/.exec(
						value
					);
				if ( ! m ) {
					return null;
				}
				const alpha =
					undefined === m[ 4 ]
						? 1
						: parseFloat( m[ 4 ] ) /
							( m[ 4 ].endsWith( '%' ) ? 100 : 1 );
				return { r: +m[ 1 ], g: +m[ 2 ], b: +m[ 3 ], a: alpha };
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
			const textValue = window.getComputedStyle( el ).color;
			// The surface is the first ancestor-or-self with a mostly opaque background.
			let surfaceValue = '';
			for ( let node = el; node; node = node.parentElement ) {
				surfaceValue = window.getComputedStyle( node ).backgroundColor;
				const parsed = parse( surfaceValue );
				if ( parsed && parsed.a > 0.5 ) {
					break;
				}
			}
			const text = parse( textValue );
			const surface = parse( surfaceValue );
			if ( ! text || ! surface ) {
				return { ratio: 0, textValue, surfaceValue };
			}
			const [ hi, lo ] = [ luminance( text ), luminance( surface ) ].sort(
				( a, b ) => b - a
			);
			return {
				ratio: ( hi + 0.05 ) / ( lo + 0.05 ),
				textValue,
				surfaceValue,
			};
		} );

	/** @type {{ratio: number, textValue: string, surfaceValue: string}} */
	let measured = { ratio: 0, textValue: '', surfaceValue: '' };
	await expect
		.poll( async () => {
			measured = await measure();
			return measured.textValue;
		} )
		.not.toBe( '' );
	expect(
		measured.ratio,
		`text ${ measured.textValue } on ${ measured.surfaceValue }`
	).toBeGreaterThanOrEqual( 4.5 );
} );
