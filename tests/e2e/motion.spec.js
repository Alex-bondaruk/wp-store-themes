// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0002-theme-volt.md (S0002-AC8). Only themes with an animated hero are checked.
test.describe( 'hero motion', () => {
	test.skip( prefix !== 'volt', 'Only Volt has an animated hero.' );

	test( 'S0002-AC8: the hero animates by default', async ( { page } ) => {
		await page.goto( '/' );
		const name = await page
			.locator( `.${ prefix }-hero > h1` )
			.evaluate( ( el ) => getComputedStyle( el ).animationName );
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
		const names = await page
			.locator( `.${ prefix }-hero, .${ prefix }-hero > *` )
			.evaluateAll( ( els ) =>
				els.map( ( el ) => getComputedStyle( el ).animationName )
			);
		expect( names.filter( ( n ) => n !== 'none' ) ).toEqual( [] );
		const glow = await page
			.locator( `.${ prefix }-hero` )
			.evaluate(
				( el ) => getComputedStyle( el, '::before' ).animationName
			);
		expect( glow ).toBe( 'none' );
		await context.close();
	} );
} );
