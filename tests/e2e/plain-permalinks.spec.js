// @ts-check
const { test, expect } = require( '@playwright/test' );

// With plain permalinks WordPress prints REST addresses as `/?rest_route=/...`, which already carry a query. The
// scripts must add their own argument with `&`, not a second `?` (a bug the review of 2026-12-17 found). The test
// rewrites the REST addresses in the served HTML to that form; the route itself still answers on the site.
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh.

/**
 * Serves every page with its store-kit REST addresses in the plain-permalink form and records the REST calls.
 *
 * @param {import('@playwright/test').Page} page Page.
 * @return {Promise<{url: string, status: number}[]>} The REST calls, filled while the test runs.
 */
async function usePlainRestAddresses( page ) {
	const calls = [];
	await page.route( '**/*', async ( route ) => {
		if ( route.request().resourceType() !== 'document' ) {
			return route.continue();
		}
		const response = await route.fetch();
		const body = ( await response.text() ).replaceAll(
			'/wp-json/store-kit/v1/',
			'/?rest_route=/store-kit/v1/'
		);
		return route.fulfill( { response, body } );
	} );
	page.on( 'response', ( response ) => {
		if (
			decodeURIComponent( response.url() ).includes(
				'rest_route=/store-kit/v1/'
			)
		) {
			calls.push( { url: response.url(), status: response.status() } );
		}
	} );
	return calls;
}

test( 'plain permalinks: the compare bar loads its items', async ( {
	page,
} ) => {
	const calls = await usePlainRestAddresses( page );
	await page.goto( '/shop/' );
	await page.locator( '[data-storekit-compare]' ).nth( 0 ).click();
	await page.locator( '[data-storekit-compare]' ).nth( 1 ).click();
	await expect( page.locator( '.storekit-compare-bar__item' ) ).toHaveCount(
		2
	);
	expect( calls.length ).toBeGreaterThan( 0 );
	for ( const call of calls ) {
		expect( call.url ).not.toMatch( /\?[^?]*\?/ );
		expect( call.status ).toBe( 200 );
	}
} );

test( 'plain permalinks: the wishlist page loads its items', async ( {
	page,
} ) => {
	const calls = await usePlainRestAddresses( page );
	await page.goto( '/product/demo-product-1/' );
	await page.locator( '.storekit-wishlist-button' ).first().click();
	await page.goto( '/wishlist/' );
	await expect( page.locator( '.storekit-wishlist__item' ) ).toHaveCount( 1 );
	expect( calls.length ).toBeGreaterThan( 0 );
	for ( const call of calls ) {
		expect( call.url ).not.toMatch( /\?[^?]*\?/ );
		expect( call.status ).toBe( 200 );
	}
} );
