// @ts-check
const { test, expect } = require( '@playwright/test' );
const { prefix, isBlock, selectors } = require( './theme' );

// Spec: docs/specs/0001-theme-pure.md (S0001-AC1, S0001-AC9); the same specs verify S0002-AC1, S0003-AC1, S0004-AC1 and S0005-AC1 (docs/specs/0002-theme-volt.md, 0003-theme-folio.md, 0004-theme-mart.md, 0005-theme-norm.md) with THEME_SLUG=volt, folio, mart or norm. Needs scripts/seed-pages.sh.
const pages = [
	[ '/', `.${ prefix }-hero` ],
	[ '/shop/', selectors.shopMarker ],
	[ '/about/', `.${ prefix }-company` ],
	[ '/contacts/', `.${ prefix }-company` ],
	[ '/delivery/', `.${ prefix }-company` ],
	[ '/returns/', `.${ prefix }-company` ],
	[ '/faq/', '.wp-block-details' ],
	[ '/privacy/', `.${ prefix }-company` ],
	[ '/terms/', `.${ prefix }-company` ],
	[ '/blog/', `.${ prefix }-post-card` ],
	[ '/lorem-post-1/', `.${ prefix }-post` ],
	[ '/cart/', `.${ prefix }-page__title, .woocommerce-cart` ],
	[ '/my-account/', '.woocommerce-form-login' ],
	[ '/wishlist/', '[data-storekit-wishlist-page]' ],
];

for ( const [ path, marker ] of pages ) {
	test( `S0001-AC1: ${ path } renders its own template`, async ( {
		page,
	} ) => {
		const response = await page.goto( path );
		expect( response?.status() ).toBe( 200 );
		await expect( page.locator( marker ).first() ).toBeVisible();
		await expect( page.locator( `.${ prefix }-header` ) ).toBeVisible();
		await expect( page.locator( `.${ prefix }-footer` ) ).toBeVisible();
	} );
}

// Translations are seeded in English with Polylang; their slugs carry the language suffix.
for ( const [ path, marker ] of [
	[ '/en/home-en/', `.${ prefix }-hero` ],
	[ '/en/about-en/', `.${ prefix }-company` ],
	[ '/en/faq-en/', '.wp-block-details' ],
	[ '/en/blog-en/', `.${ prefix }-post-card` ],
] ) {
	test( `S0001-AC9: the English page ${ path } is seeded`, async ( {
		page,
	} ) => {
		const response = await page.goto( path );
		expect( response?.status() ).toBe( 200 );
		await expect( page.locator( marker ).first() ).toBeVisible();
		await expect( page.locator( 'html' ) ).toHaveAttribute(
			'lang',
			'en-US'
		);
	} );
}

test( 'S0001-AC1: an unknown address shows the 404 page', async ( {
	page,
} ) => {
	const response = await page.goto( '/no-such-page/' );
	expect( response?.status() ).toBe( 404 );
	await expect( page.locator( `.${ prefix }-404` ) ).toBeVisible();
} );

test( 'S0001-AC1: the search page finds a demo product', async ( { page } ) => {
	await page.goto( '/?s=demo&post_type=product' );
	await expect( page.locator( selectors.productCard ).first() ).toBeVisible();
} );

test( 'S0001-AC9: menus are seeded in the header and footer', async ( {
	page,
} ) => {
	await page.goto( '/' );
	// Frame (block theme) keeps its links inline in the header pattern, not in seeded menus.
	await expect(
		page.locator( isBlock ? '.frame-header__nav a' : `.${ prefix }-menu a` )
	).toHaveCount( 4 );
	await expect(
		page.locator( `.${ prefix }-footer__menu a` )
	).not.toHaveCount( 0 );
} );
