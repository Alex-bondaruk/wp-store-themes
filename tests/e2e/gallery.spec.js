// @ts-check
const path = require( 'path' );
const { pathToFileURL } = require( 'url' );
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { prefix } = require( './theme' );

// Spec: docs/specs/0006-demo-gallery.md (S0006-AC2, S0006-AC3).
// The gallery is a static page opened from disk; it does not depend on the WordPress stack,
// so it runs once (with the first theme) instead of once per theme.
const url = pathToFileURL(
	path.join( __dirname, '..', '..', 'gallery', 'index.html' )
).href;

test.describe( 'demo gallery', () => {
	test.skip( 'pure' !== prefix, 'The gallery is theme independent.' );

	test( 'S0006-AC2: a theme and a device choice show only that set of screenshots', async ( {
		page,
	} ) => {
		await page.goto( url );
		await page.getByRole( 'button', { name: 'Volt' } ).click();
		await page.getByRole( 'button', { name: 'Mobile' } ).click();

		const sources = await page
			.locator( '#shots img' )
			.evaluateAll( ( imgs ) =>
				imgs.map( ( img ) => img.getAttribute( 'src' ) )
			);
		expect( sources ).toHaveLength( 6 );
		for ( const src of sources ) {
			expect( src ).toMatch( /^img\/volt\/[a-z]+-mobile\.webp$/ );
		}
		await expect(
			page.getByRole( 'button', { name: 'Volt' } )
		).toHaveAttribute( 'aria-pressed', 'true' );
	} );

	test( 'S0006-AC2: every screenshot file exists and loads', async ( {
		page,
	} ) => {
		await page.goto( url );
		const themes = [ 'Pure', 'Volt', 'Folio', 'Mart', 'Norm', 'Frame' ];
		for ( const theme of themes ) {
			for ( const device of [ 'Desktop', 'Mobile' ] ) {
				await page.getByRole( 'button', { name: theme } ).click();
				await page.getByRole( 'button', { name: device } ).click();
				const broken = await page
					.locator( '#shots img' )
					.evaluateAll( async ( imgs ) => {
						const results = await Promise.all(
							imgs.map(
								( img ) =>
									new Promise( ( resolve ) => {
										const probe = new window.Image();
										probe.onload = () => resolve( true );
										probe.onerror = () => resolve( false );
										probe.src =
											/** @type {HTMLImageElement} */ (
												img
											).src;
									} )
							)
						);
						return results.filter( ( ok ) => ! ok ).length;
					} );
				expect( broken, `${ theme } ${ device }` ).toBe( 0 );
			}
		}
	} );

	for ( const width of [ 1440, 700, 390 ] ) {
		test( `S0006-AC3: no horizontal scroll and no serious axe violations at ${ width }px`, async ( {
			page,
		} ) => {
			await page.setViewportSize( { width, height: 900 } );
			await page.goto( url );
			const overflow = await page.evaluate(
				() =>
					document.documentElement.scrollWidth -
					document.documentElement.clientWidth
			);
			expect( overflow ).toBeLessThanOrEqual( 0 );

			const results = await new AxeBuilder( { page } ).analyze();
			const serious = results.violations
				.filter( ( v ) =>
					[ 'serious', 'critical' ].includes( v.impact || '' )
				)
				.map( ( v ) => v.id );
			expect( serious ).toEqual( [] );
		} );
	}
} );
