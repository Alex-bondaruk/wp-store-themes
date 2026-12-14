// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

// Spec: docs/specs/0021-add-to-cart-confirmation.md (S0021-AC1 to S0021-AC10, the catalog confirmation).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.
// The classic themes are covered; Frame joins in the last slice.

const region = '[data-storekit-add]';
const card = ( n ) => `li.product:has(a[href*="/demo-product-${ n }/"])`;
const addButton = ( n ) => `${ card( n ) } a.add_to_cart_button`;

test( 'S0021-AC1: a successful add names the product and offers a link to the cart', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	await page.locator( addButton( 1 ) ).click();
	await expect( page.locator( region ) ).toHaveAttribute( 'data-open', '' );
	await expect( page.locator( region ) ).toContainText( 'Demo product 1' );
	await expect( page.locator( `${ region } a` ) ).toHaveAttribute(
		'href',
		/\/cart\/?$/
	);
} );

test( 'S0021-AC2: a second add updates the one message', async ( { page } ) => {
	await page.goto( '/shop/' );
	await page.locator( addButton( 1 ) ).click();
	await expect( page.locator( region ) ).toContainText( 'Demo product 1' );
	await page.locator( addButton( 2 ) ).click();
	await expect( page.locator( region ) ).toContainText( 'Demo product 2' );
	await expect( page.locator( region ) ).toHaveCount( 1 );
	await expect( page.locator( region ) ).not.toContainText(
		'Demo product 1'
	);
} );

test( 'S0021-AC3: the message goes away after five seconds or on Escape, and focus does not move', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	const button = page.locator( addButton( 1 ) );
	await button.click();
	await expect( page.locator( region ) ).toHaveAttribute( 'data-open', '' );
	await page.keyboard.press( 'Escape' );
	await expect( page.locator( region ) ).not.toHaveAttribute(
		'data-open',
		''
	);
	const focused = await page.evaluate(
		() => document.activeElement && document.activeElement.className
	);
	expect( focused ).toContain( 'add_to_cart_button' );
	await page.locator( addButton( 2 ) ).click();
	await expect( page.locator( region ) ).toHaveAttribute( 'data-open', '' );
	await expect( page.locator( region ) ).not.toHaveAttribute(
		'data-open',
		'',
		{ timeout: 8000 }
	);
} );

test( 'S0021-AC4: a failed add shows no confirmation', async ( { page } ) => {
	await page.route( '**/?wc-ajax=add_to_cart', ( route ) =>
		route.fulfill( {
			contentType: 'application/json',
			body: JSON.stringify( {
				error: true,
				product_url: 'http://localhost:8103/shop/',
			} ),
		} )
	);
	await page.goto( '/shop/' );
	await page.locator( addButton( 1 ) ).click();
	await page.waitForTimeout( 1000 );
	await expect( page.locator( region ) ).not.toHaveAttribute(
		'data-open',
		''
	);
	await expect( page.locator( '[data-storekit-add-text]' ) ).toHaveText( '' );
} );

test( 'S0021-AC5: the sticky bar add shows WooCommerce notice once and no second confirmation', async ( {
	page,
} ) => {
	await page.goto( '/product/demo-product-1/' );
	await page.evaluate( () =>
		window.scrollTo( 0, document.body.scrollHeight )
	);
	await page.locator( '[data-storekit-sticky] button' ).click();
	await expect( page.locator( '.woocommerce-message' ) ).toContainText(
		'Demo product 1'
	);
	await expect( page.locator( region ) ).not.toHaveAttribute(
		'data-open',
		''
	);
} );

test( 'S0021-AC6: the live region exists before the add and its text is written once per add', async ( {
	page,
} ) => {
	await page.goto( '/shop/' );
	await expect( page.locator( region ) ).toHaveAttribute( 'role', 'status' );
	await expect( page.locator( '[data-storekit-add-text]' ) ).toHaveText( '' );
	await page.evaluate( () => {
		window.__writes = 0;
		new MutationObserver( ( list ) => {
			window.__writes += list.length;
		} ).observe( document.querySelector( '[data-storekit-add-text]' ), {
			childList: true,
			characterData: true,
			subtree: true,
		} );
	} );
	await page.locator( addButton( 1 ) ).click();
	await expect( page.locator( region ) ).toContainText( 'Demo product 1' );
	expect( await page.evaluate( () => window.__writes ) ).toBe( 1 );
} );

test( 'S0021-AC7: the open message has no serious axe violations, a 44px link and no overflow at 390px', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( '/shop/' );
	await page.locator( addButton( 1 ) ).click();
	await expect( page.locator( region ) ).toHaveAttribute( 'data-open', '' );
	const results = await new AxeBuilder( { page } )
		.include( region )
		.analyze();
	const bad = results.violations.filter( ( v ) =>
		[ 'serious', 'critical' ].includes( v.impact || '' )
	);
	expect( bad.map( ( v ) => v.id ) ).toEqual( [] );
	const link = await page.locator( `${ region } a` ).boundingBox();
	expect( link.height ).toBeGreaterThanOrEqual( 44 );
	const box = await page.locator( region ).boundingBox();
	expect( box.x ).toBeGreaterThanOrEqual( 0 );
	expect( box.x + box.width ).toBeLessThanOrEqual( 390 );
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( overflow ).toBe( false );
} );

test( 'S0021-AC8: with reduced motion the message does not animate', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.goto( '/shop/' );
	await page.locator( addButton( 1 ) ).click();
	await expect( page.locator( region ) ).toHaveAttribute( 'data-open', '' );
	await expect( page.locator( region ) ).toHaveCSS(
		'animation-name',
		'none'
	);
} );
