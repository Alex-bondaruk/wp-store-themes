// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { isBlock, selectors } = require( './theme' );

// Spec: docs/specs/0018-sale-percentage.md (S0018-AC1 to S0018-AC9, the badge text and look; AC5 is a unit test).
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

const badge = '.onsale';
// On a block theme the cards carry the product sale badge block instead of the classic span.
const cardBadge = isBlock
	? '.wc-block-components-product-sale-badge__text'
	: '.onsale';
// The product's own badge; related products below may carry badges of their own.
const ownBadge =
	'.onsale:not(.related .onsale):not(.up-sells .onsale):not(.storekit-recent .onsale)';

test( 'S0018-AC1: a simple product 20% off reads "−20%" on its page and on its card', async ( {
	page,
} ) => {
	await page.goto( '/product/demo-product-3/' );
	await expect( page.locator( ownBadge ) ).toHaveText( '−20%' );
	await page.goto( '/shop/' );
	const card = page.locator( selectors.productCard, {
		hasText: 'Demo product 3',
	} );
	await expect( card.locator( cardBadge ) ).toHaveText( '−20%' );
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
	await expect( page.locator( ownBadge ) ).toHaveText(
		/^(Sale|Знижка|Акція)$/
	);
	await expect( page.locator( ownBadge ) ).not.toHaveText( /%/ );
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

test( 'S0018-AC6: cards and a product page with the badge have no serious axe violations in the badge', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	for ( const path of [
		'/shop/',
		'/product/demo-product-3/',
		'/product/sample-variable-laptop/',
	] ) {
		await page.goto( path );
		const target = path === '/shop/' ? cardBadge : badge;
		await expect( page.locator( target ).first() ).toBeVisible();
		const results = await new AxeBuilder( { page } )
			.include( target )
			.analyze();
		const serious = results.violations
			.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact || '' )
			)
			.map( ( v ) => `${ path }: ${ v.id } (${ v.impact })` );
		expect( serious ).toEqual( [] );
	}
} );

test( 'S0018-AC7: at 390px the badge on a card stays on the screen, off the title, and causes no horizontal scroll', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( '/shop/' );
	const card = page
		.locator( `${ selectors.productCard }:has(${ cardBadge })` )
		.first();
	await expect( card.locator( cardBadge ) ).toBeVisible();
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth -
			document.documentElement.clientWidth
	);
	expect( overflow ).toBeLessThanOrEqual( 0 );
	const badgeBox = await card.locator( cardBadge ).boundingBox();
	// WooCommerce lets the badge overhang the card corner by a few pixels; it must stay on the screen.
	expect( badgeBox ).toBeTruthy();
	if ( badgeBox ) {
		expect( badgeBox.x ).toBeGreaterThanOrEqual( 0 );
		expect( badgeBox.x + badgeBox.width ).toBeLessThanOrEqual( 390 );
	}
	// The badge sits over the image, not over the title.
	const title = await card.locator( selectors.productTitle ).boundingBox();
	if ( title && badgeBox ) {
		expect( badgeBox.y + badgeBox.height <= title.y + 1 ).toBe( true );
	}
} );

test( 'S0018-AC8: the badge adds no script, no external request and no cookie', async ( {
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
	await page.goto( '/product/demo-product-3/' );
	await expect( page.locator( ownBadge ) ).toBeVisible();
	await expect( page.locator( 'script[src*="sale"]' ) ).toHaveCount( 0 );
	expect( external ).toEqual( [] );
	const cookies = ( await page.context().cookies() ).filter( ( cookie ) =>
		cookie.name.startsWith( 'storekit' )
	);
	expect( cookies ).toEqual( [] );
} );

test( 'S0018-AC9: the badge wording is Ukrainian in the Ukrainian locale', async ( {
	page,
} ) => {
	await page.goto( '/product/sample-variable-laptop/' );
	await expect( page.locator( ownBadge ) ).toHaveText( 'До \u221235%' );
	await page.goto( '/product/sample-tiny-sale-laptop/' );
	await expect( page.locator( ownBadge ) ).toHaveText( 'Знижка' );
} );
