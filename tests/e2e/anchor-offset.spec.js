// @ts-check
const { test, expect } = require( '@playwright/test' );

// An anchor jump must not land under a sticky header. Themes without one pass trivially.
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

for ( const width of [ 1280, 390 ] ) {
	test( `an anchor jump lands below the sticky header at ${ width }px`, async ( {
		page,
	} ) => {
		await page.setViewportSize( { width, height: 700 } );
		await page.goto(
			'/product/demo-product-1/#tab-additional_information'
		);
		const target = page.locator( '#tab-additional_information' );
		await expect( target ).toBeVisible();
		// Let the jump settle: the target stops moving once the browser has scrolled to it.
		await expect
			.poll( async () => ( await target.boundingBox() )?.y ?? -1, {
				timeout: 3000,
			} )
			.toBeGreaterThanOrEqual( -1 );
		const covered = await page.evaluate( () => {
			const top = window.document
				.getElementById( 'tab-additional_information' )
				.getBoundingClientRect().top;
			const sticky = [ ...window.document.querySelectorAll( 'body *' ) ]
				.filter(
					( el ) =>
						window.getComputedStyle( el ).position === 'sticky' &&
						el.getBoundingClientRect().top <= 1 &&
						el.getBoundingClientRect().height > 0
				)
				.map( ( el ) => el.getBoundingClientRect().bottom );
			return Math.max( 0, ...sticky ) - top;
		} );
		// How many pixels of the target the sticky header hides (one or less: none, allowing for rounding).
		expect( covered ).toBeLessThanOrEqual( 1 );
	} );
}
