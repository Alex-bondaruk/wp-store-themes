// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );
const pages = require( './pages-list' );

// Spec: docs/specs/0001-theme-pure.md (S0001-AC5); the same specs verify S0002-AC4, S0003-AC4, S0004-AC4 and S0005-AC4 (docs/specs/0002-theme-volt.md, 0003-theme-folio.md, 0004-theme-mart.md, 0005-theme-norm.md) with THEME_SLUG=volt, folio, mart or norm.
const widths = [ 1440, 700, 390 ];
// Controls that are a primary target; inline links inside running text are exempt (WCAG 2.5.8).
const targets = `header a, footer a, nav a, button, input:not([type=hidden]):not([type=checkbox]):not([type=radio]), select, .button, .wp-element-button, .${ prefix }-card a`;

for ( const width of widths ) {
	for ( const path of pages ) {
		test( `S0001-AC5: ${ path } at ${ width }px has no horizontal scroll`, async ( {
			page,
		} ) => {
			await page.setViewportSize( { width, height: 900 } );
			await page.goto( path );
			const overflow = await page.evaluate(
				() =>
					document.documentElement.scrollWidth -
					document.documentElement.clientWidth
			);
			expect( overflow ).toBeLessThanOrEqual( 0 );
		} );
	}
}

for ( const path of pages ) {
	test( `S0001-AC5: ${ path } has touch targets of 44px on mobile`, async ( {
		page,
	} ) => {
		await page.setViewportSize( { width: 390, height: 900 } );
		await page.goto( path );
		const small = await page.$$eval( targets, ( els ) =>
			els
				.filter( ( el ) => {
					const r = el.getBoundingClientRect();
					const style = window.getComputedStyle( el );
					return (
						r.width > 0 &&
						r.height > 0 &&
						style.visibility !== 'hidden' &&
						// A text link is as wide as its text; only icon-only controls need 44px of width.
						( r.height < 44 ||
							( r.width < 44 &&
								! ( el.textContent || '' ).trim() ) )
					);
				} )
				.map( ( el ) => {
					const r = el.getBoundingClientRect();
					return `${ el.tagName.toLowerCase() }.${
						el.className
					} "${ ( el.textContent || '' )
						.trim()
						.slice(
							0,
							30
						) }" ${ Math.round( r.width ) }x${ Math.round(
						r.height
					) }`;
				} )
		);
		expect( small ).toEqual( [] );
	} );
}
