// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const pages = require( './pages-list' );

// Spec: docs/specs/0001-theme-pure.md (S0001-AC6); S0010-AC4 (docs/specs/0010-block-theme.md) is the same check with THEME_SLUG=frame; S0009-AC5 (docs/specs/0009-comments-and-reviews.md) is the same check on the post and the product, which carry seeded comments; the same specs verify S0002-AC5, S0003-AC5, S0004-AC5 and S0005-AC5 (docs/specs/0002-theme-volt.md, 0003-theme-folio.md, 0004-theme-mart.md, 0005-theme-norm.md) with THEME_SLUG=volt, folio, mart or norm.
for ( const path of pages ) {
	test( `S0001-AC6: ${ path } has no serious or critical axe violations`, async ( {
		page,
	} ) => {
		// Axe judges the settled page: reduced motion removes mid-animation opacity (motion has its own spec).
		await page.emulateMedia( { reducedMotion: 'reduce' } );
		await page.goto( path );
		const results = await new AxeBuilder( { page } ).analyze();
		const serious = results.violations
			.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact || '' )
			)
			.map(
				( v ) =>
					`${ v.id } (${ v.impact }): ${ v.nodes
						.slice( 0, 3 )
						.map( ( n ) => n.target.join( ' ' ) )
						.join( ' | ' ) }`
			);
		expect( serious ).toEqual( [] );
	} );
}
