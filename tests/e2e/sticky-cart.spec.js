// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix, selectors } = require( './theme' );

// Spec: docs/specs/0016-sticky-add-to-cart.md (S0016-AC1 to S0016-AC5, the bar on simple and variable products).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

// Themes join slice by slice; the rest are skipped until their slice lands.
test.beforeEach( () => {
	test.skip(
		! [ 'pure' ].includes( prefix ),
		'This theme joins in a later slice of spec 0016'
	);
} );

const bar = '[data-storekit-sticky]';
const simple = '/product/demo-product-1/';
const variable = '/product/sample-variable-laptop/';
const soldOut = '/product/sample-sold-out-laptop/';

async function scrollToEnd( page ) {
	await page.evaluate( () =>
		window.scrollTo( 0, document.body.scrollHeight )
	);
}

test( 'S0016-AC1: the bar shows name, price and button only after the real button has scrolled away', async ( {
	page,
} ) => {
	await page.goto( simple );
	await expect( page.locator( bar ) ).toBeHidden();
	await scrollToEnd( page );
	await expect( page.locator( bar ) ).toBeVisible();
	await expect(
		page.locator( `${ bar } .storekit-sticky__name` )
	).toHaveText( 'Demo product 1' );
	await expect(
		page.locator( `${ bar } .storekit-sticky__price` )
	).not.toBeEmpty();
	await expect( page.locator( `${ bar } button` ) ).toHaveText(
		/Add to cart|Додати в кошик/
	);
} );

test( 'S0016-AC2: the bar hides again when the real button is back in view', async ( {
	page,
} ) => {
	await page.goto( simple );
	await scrollToEnd( page );
	await expect( page.locator( bar ) ).toBeVisible();
	await page.evaluate( () => window.scrollTo( 0, 0 ) );
	await expect( page.locator( bar ) ).toBeHidden();
} );

test( 'S0016-AC3: the bar button adds a simple product once and the cart count changes', async ( {
	page,
} ) => {
	await page.goto( simple );
	await scrollToEnd( page );
	await page.locator( `${ bar } button` ).click();
	await expect( page.locator( selectors.cartCount ).first() ).toHaveText(
		'1'
	);
} );

test( 'S0016-AC4: on a variable product the bar button scrolls to the options and focuses the first one', async ( {
	page,
} ) => {
	await page.goto( variable );
	await scrollToEnd( page );
	await expect( page.locator( `${ bar } button` ) ).toHaveText(
		/Choose options|Обрати параметри/
	);
	await page.locator( `${ bar } button` ).click();
	await expect( page.locator( '.variations select' ).first() ).toBeFocused();
	await expect(
		page.locator( '.variations select' ).first()
	).toBeInViewport();
} );

test( 'S0016-AC5: a sold-out product has no bar', async ( { page } ) => {
	await page.goto( soldOut );
	await expect( page.locator( bar ) ).toHaveCount( 0 );
} );
