// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0004-theme-mart.md (S0004-AC8).
// Only the marketplace theme lists categories beside the products.
test.describe( 'catalog layout', () => {
	test.skip(
		'mart' !== prefix,
		'Only the marketplace theme has a category list.'
	);
	test.use( { viewport: { width: 1440, height: 900 } } );

	test( 'S0004-AC8: categories sit beside a grid of at least four columns', async ( {
		page,
	} ) => {
		await page.goto( '/shop/' );
		const sidebar = page.locator( '.mart-shop__sidebar' );
		await expect( sidebar ).toBeVisible();
		await expect( sidebar.locator( '.current-cat' ) ).toHaveCount( 1 );

		const side = await sidebar.boundingBox();
		const firstCard = await page
			.locator( 'ul.products li.product' )
			.first()
			.boundingBox();
		expect( side && firstCard && side.x + side.width <= firstCard.x ).toBe(
			true
		);

		const columns = await page
			.locator( 'ul.products' )
			.evaluate(
				( el ) =>
					window
						.getComputedStyle( el )
						.gridTemplateColumns.split( ' ' ).length
			);
		expect( columns ).toBeGreaterThanOrEqual( 4 );
	} );

	test( 'S0004-AC8: a category page marks the current category', async ( {
		page,
	} ) => {
		await page.goto( '/shop/' );
		await page
			.locator( '.mart-categories li:not(.current-cat) a' )
			.first()
			.click();
		await expect(
			page.locator( '.mart-categories .current-cat' )
		).toHaveCount( 1 );
		await expect(
			page.locator( '.mart-categories .current-cat' )
		).not.toHaveText( /All products|Усі товари/ );
	} );
} );

// Spec: docs/specs/0005-theme-norm.md (S0005-AC8).
// Only the utility theme shows category pills above the grid.
test.describe( 'catalog pills', () => {
	test.skip(
		'norm' !== prefix,
		'Only the utility theme has category pills.'
	);
	test.use( { viewport: { width: 1440, height: 900 } } );

	test( 'S0005-AC8: pills sit above a grid of at least four columns', async ( {
		page,
	} ) => {
		await page.goto( '/shop/' );
		const pills = page.locator( '.norm-pills' );
		await expect( pills ).toBeVisible();
		await expect( pills.locator( '[aria-current="page"]' ) ).toHaveCount(
			1
		);

		const bar = await pills.boundingBox();
		const firstCard = await page
			.locator( 'ul.products li.product' )
			.first()
			.boundingBox();
		expect( bar && firstCard && bar.y + bar.height <= firstCard.y ).toBe(
			true
		);

		const columns = await page
			.locator( 'ul.products' )
			.evaluate(
				( el ) =>
					window
						.getComputedStyle( el )
						.gridTemplateColumns.split( ' ' ).length
			);
		expect( columns ).toBeGreaterThanOrEqual( 4 );
	} );

	test( 'S0005-AC8: a category pill marks the current category', async ( {
		page,
	} ) => {
		await page.goto( '/shop/' );
		await page.locator( '.norm-pills li:nth-child(2) a' ).click();
		const current = page.locator( '.norm-pills [aria-current="page"]' );
		await expect( current ).toHaveCount( 1 );
		await expect( current ).not.toHaveText( /All products|Усі товари/ );
	} );
} );
