// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { selectors } = require( './theme' );

// Spec: docs/specs/0016-sticky-add-to-cart.md (S0016-AC1 to S0016-AC9, the bar on simple and variable products).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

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

test( 'the bar button stays usable when the browser refuses an invalid quantity', async ( {
	page,
} ) => {
	await page.goto( simple );
	await scrollToEnd( page );
	await expect( page.locator( bar ) ).toBeVisible();
	// A quantity of 0 is below the minimum: the browser blocks the submit, so the page never reloads.
	await page.evaluate( () => {
		document.querySelector( 'form.cart .qty' ).value = '0';
	} );
	const button = page.locator( `${ bar } [data-storekit-sticky-button]` );
	await button.click();
	await expect( button ).toBeEnabled();
	await expect( button ).not.toHaveAttribute( 'aria-busy', 'true' );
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

test( 'S0016-AC6: the visible bar has no serious axe violations, a 44px button and does not hide the focused element', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( simple );
	await scrollToEnd( page );
	await expect( page.locator( bar ) ).toBeVisible();
	const results = await new AxeBuilder( { page } ).analyze();
	const serious = results.violations
		.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact || '' ) )
		.filter( ( v ) =>
			JSON.stringify( v.nodes ).includes( 'storekit-sticky' )
		)
		.map( ( v ) => `${ v.id } (${ v.impact })` );
	expect( serious ).toEqual( [] );
	const box = await page.locator( `${ bar } button` ).boundingBox();
	expect( box ? box.height : 0 ).toBeGreaterThanOrEqual( 44 );
	expect( box ? box.width : 0 ).toBeGreaterThanOrEqual( 44 );
	// Tabbing to the last focusable element on the page must scroll it above the bar.
	const barTop = ( await page.locator( bar ).boundingBox() )?.y ?? 0;
	await page.locator( 'footer a' ).last().focus();
	const link = await page.locator( 'footer a' ).last().boundingBox();
	expect( ( link ? link.y + link.height : 0 ) <= barTop + 1 ).toBe( true );
} );

test( 'S0016-AC7: at 390px the bar causes no horizontal scroll and a long name truncates', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( simple );
	await page.evaluate( () => {
		const name = document.querySelector( '.storekit-sticky__name' );
		if ( name ) {
			name.textContent =
				'A very long product name that would wrap the bar if it were allowed to wrap at all';
		}
	} );
	await scrollToEnd( page );
	await expect( page.locator( bar ) ).toBeVisible();
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth -
			document.documentElement.clientWidth
	);
	expect( overflow ).toBeLessThanOrEqual( 0 );
	const box = await page.locator( bar ).boundingBox();
	expect( box ? box.height : 999 ).toBeLessThanOrEqual( 80 );
} );

test( 'S0016-AC8: the script is deferred and local, there are no external requests or cookies, and reduced motion removes the animation', async ( {
	page,
	baseURL,
} ) => {
	const origin = new URL( baseURL || 'http://localhost' ).origin;
	const external = [];
	page.on( 'request', ( request ) => {
		const url = request.url();
		if ( ! url.startsWith( origin ) && ! /^(data|blob):/.test( url ) ) {
			external.push( url );
		}
	} );
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.goto( simple );
	const script = page.locator( 'script[src*="sticky-cart.js"]' );
	await expect( script ).toHaveAttribute( 'defer', /.*/ );
	await expect(
		page.locator( 'head script[src*="sticky-cart.js"]' )
	).toHaveCount( 0 );
	await scrollToEnd( page );
	await expect( page.locator( bar ) ).toBeVisible();
	const animation = await page
		.locator( bar )
		.evaluate( ( el ) => window.getComputedStyle( el ).animationName );
	expect( animation ).toBe( 'none' );
	expect( external ).toEqual( [] );
	const cookies = ( await page.context().cookies() ).filter( ( cookie ) =>
		cookie.name.startsWith( 'storekit' )
	);
	expect( cookies ).toEqual( [] );
} );

test( 'S0016-AC9: the labels are Ukrainian in the Ukrainian locale', async ( {
	page,
} ) => {
	await page.goto( simple );
	await scrollToEnd( page );
	await expect( page.locator( bar ) ).toHaveAttribute(
		'aria-label',
		'Швидка покупка'
	);
	await expect( page.locator( `${ bar } button` ) ).toHaveText(
		'Додати в кошик'
	);
	await page.goto( variable );
	await scrollToEnd( page );
	await expect( page.locator( `${ bar } button` ) ).toHaveText(
		'Обрати параметри'
	);
} );
