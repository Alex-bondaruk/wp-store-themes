// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix } = require( './theme' );

// Spec: docs/specs/0018-sale-percentage.md (S0018-AC1 to S0018-AC4, the badge text; AC5 is a unit test).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

// Themes join slice by slice; the rest are skipped until their slice lands.
const ready = [ 'pure' ];
test.beforeEach( () => {
	test.skip(
		! ready.includes( prefix ),
		'This theme joins in a later slice of spec 0018'
	);
} );

const badge = '.onsale';

test( 'S0018-AC1: a simple product 20% off reads "−20%" on its page and on its card', async ( {
	page,
} ) => {
	await page.goto( '/product/demo-product-3/' );
	await expect( page.locator( badge ) ).toHaveText( '−20%' );
	await page.goto( '/shop/' );
	const card = page.locator( 'li.product', { hasText: 'Demo product 3' } );
	await expect( card.locator( badge ) ).toHaveText( '−20%' );
} );

test( 'S0018-AC2: a variable product reads "Up to −N%" with the largest discount', async ( {
	page,
} ) => {
	await page.goto( '/product/sample-variable-laptop/' );
	await expect( page.locator( badge ).first() ).toHaveText(
		/Up to −35%|До −35%/
	);
} );

test( 'S0018-AC3: a negligible discount keeps the plain "Sale" text', async ( {
	page,
} ) => {
	await page.goto( '/product/sample-tiny-sale-laptop/' );
	await expect( page.locator( badge ) ).toHaveText( /^(Sale|Знижка|Акція)$/ );
	await expect( page.locator( badge ) ).not.toHaveText( /%/ );
} );

test( 'S0018-AC4: a product without a sale has no badge of its own', async ( {
	page,
} ) => {
	await page.goto( '/product/demo-product-1/' );
	// Related products below may be on sale; only the product's own badge counts.
	const own = await page.evaluate(
		() =>
			Array.from( document.querySelectorAll( '.onsale' ) ).filter(
				( el ) =>
					! el.closest( '.related, .up-sells, .storekit-recent' )
			).length
	);
	expect( own ).toBe( 0 );
} );
