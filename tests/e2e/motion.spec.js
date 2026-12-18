// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0002-theme-volt.md (S0002-AC8), docs/specs/0003-theme-folio.md (S0003-AC8).
// Only themes with an animated hero are checked; the value is the element that animates by default.
const animated = {
	volt: '.volt-hero > h1',
	folio: '.folio-hero__image img',
};

test.describe( 'hero motion', () => {
	test.skip( ! ( prefix in animated ), 'This theme has no animated hero.' );

	test( 'S0002-AC8: the hero animates by default', async ( { page } ) => {
		await page.goto( '/' );
		const name = await page
			.locator( animated[ prefix ] )
			.evaluate( ( el ) => window.getComputedStyle( el ).animationName );
		expect( name ).not.toBe( 'none' );
	} );

	test( 'S0002-AC8: no animation runs when reduced motion is preferred', async ( {
		browser,
		baseURL,
	} ) => {
		const context = await browser.newContext( {
			reducedMotion: 'reduce',
			baseURL,
		} );
		const page = await context.newPage();
		await page.goto( '/' );
		const hero = page.locator( `.${ prefix }-hero` );
		const names = await hero.evaluate( ( el ) =>
			[ el, ...el.querySelectorAll( '*' ) ].flatMap( ( node ) => [
				window.getComputedStyle( node ).animationName,
				window.getComputedStyle( node, '::before' ).animationName,
			] )
		);
		expect( names.filter( ( n ) => n !== 'none' ) ).toEqual( [] );
		await context.close();
	} );
} );
