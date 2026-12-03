// @ts-check
const { test, expect } = require( '@playwright/test' );

// Spec: docs/specs/0001-theme-pure.md (S0001-AC1, S0001-AC9). Needs scripts/seed-pages.sh.
const pages = [
	[ '/', '.pure-hero' ],
	[ '/shop/', 'ul.products' ],
	[ '/about/', '.pure-company' ],
	[ '/contacts/', '.pure-company' ],
	[ '/delivery/', '.pure-company' ],
	[ '/returns/', '.pure-company' ],
	[ '/faq/', '.wp-block-details' ],
	[ '/privacy/', '.pure-company' ],
	[ '/terms/', '.pure-company' ],
	[ '/blog/', '.pure-post-card' ],
	[ '/lorem-post-1/', '.pure-post' ],
	[ '/cart/', '.pure-page__title, .woocommerce-cart' ],
	[ '/my-account/', '.woocommerce-form-login' ],
];

for ( const [ path, marker ] of pages ) {
	test( `S0001-AC1: ${ path } renders its own template`, async ( {
		page,
	} ) => {
		const response = await page.goto( path );
		expect( response?.status() ).toBe( 200 );
		await expect( page.locator( marker ).first() ).toBeVisible();
		await expect( page.locator( '.pure-header' ) ).toBeVisible();
		await expect( page.locator( '.pure-footer' ) ).toBeVisible();
	} );
}

// Translations are seeded in English with Polylang; their slugs carry the language suffix.
for ( const [ path, marker ] of [
	[ '/en/home-en/', '.pure-hero' ],
	[ '/en/about-en/', '.pure-company' ],
	[ '/en/faq-en/', '.wp-block-details' ],
	[ '/en/blog-en/', '.pure-post-card' ],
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
	await expect( page.locator( '.pure-404' ) ).toBeVisible();
} );

test( 'S0001-AC1: the search page finds a demo product', async ( { page } ) => {
	await page.goto( '/?s=demo&post_type=product' );
	await expect( page.locator( 'li.product' ).first() ).toBeVisible();
} );

test( 'S0001-AC9: menus are seeded in the header and footer', async ( {
	page,
} ) => {
	await page.goto( '/' );
	await expect( page.locator( '.pure-menu a' ) ).toHaveCount( 4 );
	await expect( page.locator( '.pure-footer__menu a' ) ).not.toHaveCount( 0 );
} );
