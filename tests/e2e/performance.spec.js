// @ts-check
const { test, expect } = require( '@playwright/test' );
const pages = require( './pages-list' );

// Spec: docs/specs/0001-theme-pure.md (S0001-AC7); the same specs verify S0002-AC6 (docs/specs/0002-theme-volt.md) with THEME_SLUG=volt. The Lighthouse score itself runs in lighthouserc.json.
for ( const path of pages ) {
	test( `S0001-AC7: ${ path } has no render-blocking script in the head`, async ( {
		page,
	} ) => {
		await page.goto( path );
		const blocking = await page.$$eval(
			'head script[src]:not([async]):not([defer]):not([type=module])',
			( els ) => els.map( ( el ) => el.getAttribute( 'src' ) )
		);
		expect( blocking ).toEqual( [] );
	} );
}
