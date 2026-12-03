// @ts-check
const { test, expect } = require( '@playwright/test' );
const pages = require( './pages-list' );

// Spec: docs/specs/0001-theme-pure.md (S0001-AC11); the same specs verify S0002-AC9, S0003-AC9, S0004-AC9 and S0005-AC9 (docs/specs/0002-theme-volt.md, 0003-theme-folio.md, 0004-theme-mart.md, 0005-theme-norm.md) with THEME_SLUG=volt, folio, mart or norm, docs/adr/0004-fonts-and-icons.md.
for ( const path of pages ) {
	test( `S0001-AC11: ${ path } loads at most 60 KB of self-hosted fonts and one icon sprite`, async ( {
		page,
		baseURL,
	} ) => {
		/** @type {{url: string, size: number}[]} */
		const fonts = [];
		page.on( 'response', async ( response ) => {
			const url = response.url();
			if ( /\.(woff2?|ttf|otf|eot)(\?|$)/i.test( url ) ) {
				const body = await response
					.body()
					.catch( () => Buffer.from( '' ) );
				fonts.push( { url, size: body.length } );
			}
		} );
		await page.goto( path, { waitUntil: 'networkidle' } );

		expect( fonts.length ).toBeLessThanOrEqual( 2 );
		for ( const font of fonts ) {
			expect( font.url.startsWith( baseURL || '' ) ).toBe( true );
			expect( font.url ).toMatch( /\.woff2(\?|$)/ );
		}
		expect(
			fonts.reduce( ( sum, font ) => sum + font.size, 0 )
		).toBeLessThanOrEqual( 60 * 1024 );

		// Icons come from one inline sprite: every <use> points inside the page, and no icon font is used.
		const external = await page.$$eval( 'use', ( els ) =>
			els
				.map(
					( el ) =>
						el.getAttribute( 'href' ) ||
						el.getAttribute( 'xlink:href' ) ||
						''
				)
				.filter( ( href ) => ! href.startsWith( '#' ) )
		);
		expect( external ).toEqual( [] );
		expect(
			await page.locator( 'i[class*="fa-"], .dashicons-before' ).count()
		).toBe( 0 );
	} );
}
