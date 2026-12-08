// @ts-check
const { test, expect } = require( '@playwright/test' );
const { selectors } = require( './theme' );

// Spec: docs/specs/0009-comments-and-reviews.md (S0009-AC1, S0009-AC3, S0009-AC4); runs for every theme with THEME_SLUG.
// S0009-AC5 is covered by a11y.spec.js (pages-list.js holds a post and a product with seeded comments).

test( 'S0009-AC1: a post shows its comment and the comment form', async ( {
	page,
} ) => {
	await page.goto( '/lorem-post-1/' );
	const comments = page.locator( selectors.commentsRoot );
	await expect( comments.locator( selectors.commentAuthor ) ).toContainText(
		'Demo reader'
	);
	await expect( comments.locator( selectors.commentContent ) ).toContainText(
		'demo comment'
	);
	await expect( comments.locator( 'textarea#comment' ) ).toBeVisible();
	await expect( comments.locator( selectors.commentSubmit ) ).toBeVisible();
} );

test( 'S0009-AC3: comment form fields are touch-sized and fit at 375 px', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 375, height: 800 } );
	await page.goto( '/lorem-post-1/' );
	const comments = page.locator( selectors.commentsRoot );
	for ( const selector of [
		'input#author',
		'input#email',
		selectors.commentSubmit,
		selectors.commentReply,
	] ) {
		const box = await comments.locator( selector ).first().boundingBox();
		expect( box, selector ).not.toBeNull();
		expect( box?.height, selector ).toBeGreaterThanOrEqual( 44 );
	}
	const overflow = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( overflow ).toBe( false );
} );

test( 'S0009-AC4: the Reviews tab shows the review and the review form', async ( {
	page,
} ) => {
	await page.goto( '/product/demo-product-1/' );
	await page.locator( '.woocommerce-tabs a[href="#tab-reviews"]' ).click();
	const reviews = page.locator( '#reviews' );
	await expect( reviews.locator( '.description' ) ).toContainText(
		'Good quality'
	);
	await expect( reviews.locator( 'textarea#comment' ) ).toBeVisible();
} );
