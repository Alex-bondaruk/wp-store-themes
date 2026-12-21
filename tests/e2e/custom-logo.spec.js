// @ts-check
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { prefix, isBlock } = require( './theme' );
const { setLogo, removeLogo } = require( './logo' );

// Spec: docs/specs/0027-custom-logo.md (S0027-AC2 to S0027-AC8). The logo is set and removed through WP-CLI
// (tests/e2e/logo.js); S0027-AC1, the Customizer control, is checked by hand. Frame uses the Site Logo block instead.
// Needs scripts/seed-pages.sh and scripts/seed-demo.sh, and the compose stack for WP-CLI.

test.skip( isBlock, 'Frame uses the Site Logo block (spec 0027 non-goals)' );
test.describe.configure( { mode: 'serial' } );

const logo = `.${ prefix }-header__logo`;
const logoLink = `${ logo } a`;

/**
 * Header controls that sit outside the viewport. Elements inside a strip that scrolls by design (Norm's category
 * pills) are not controls the visitor expects to see without scrolling, so they are left out.
 *
 * @param {import('@playwright/test').Page} page Page.
 * @return {Promise<string[]>} Descriptions of the offenders.
 */
function controlsOutside( page ) {
	return page.evaluate( () => {
		const scrolls = ( el ) => {
			for ( let n = el.parentElement; n; n = n.parentElement ) {
				const overflow = window.getComputedStyle( n ).overflowX;
				if ( overflow === 'auto' || overflow === 'scroll' ) {
					return true;
				}
			}
			return false;
		};
		return [
			...document
				.querySelector( 'header' )
				.querySelectorAll( 'a, button' ),
		]
			.filter( ( el ) => {
				const r = el.getBoundingClientRect();
				return (
					r.width > 0 &&
					r.height > 0 &&
					( r.right > window.innerWidth + 1 || r.left < -1 ) &&
					! scrolls( el )
				);
			} )
			.map( ( el ) => el.className || el.tagName );
	} );
}

test.beforeAll( () => removeLogo() );
test.afterAll( () => removeLogo() );

test( 'S0027-AC2: with no logo the header shows the site name as text in a link to the home page', async ( {
	page,
} ) => {
	await page.goto( '/' );
	const link = page.locator( `a${ logo }` );
	await expect( link ).toBeVisible();
	await expect( link ).toHaveAttribute( 'href', /\/$/ );
	await expect( link ).toHaveText( /\S/ );
	await expect( page.locator( `${ logo } img` ) ).toHaveCount( 0 );
} );

test.describe( 'with a logo', () => {
	test.beforeAll( () => setLogo( 176, 80 ) );

	test( 'S0027-AC3: the header shows the image in a link to the home page, named after the site', async ( {
		page,
	} ) => {
		await page.goto( '/' );
		const link = page.locator( `${ logo } a` );
		await expect( link ).toHaveCount( 1 );
		await expect( link.locator( 'img' ) ).toBeVisible();
		await expect( link ).toHaveAttribute( 'href', /\/$/ );
		// The text name is not printed next to the image: the link holds only the image.
		expect( ( await link.innerText() ).trim() ).toBe( '' );
		const alt = await link.locator( 'img' ).getAttribute( 'alt' );
		expect( alt ).toBeTruthy();
		await expect(
			page.getByRole( 'link', { name: alt || '', exact: true } )
		).toHaveCount( 1 );
	} );

	for ( const width of [ 1280, 390 ] ) {
		test( `S0027-AC4: the logo is at most 44px tall and the header does not overflow at ${ width }px`, async ( {
			page,
		} ) => {
			await page.setViewportSize( { width, height: 800 } );
			await page.goto( '/' );
			const box = await page.locator( `${ logo } img` ).boundingBox();
			expect( box ).not.toBeNull();
			expect( box?.height ).toBeLessThanOrEqual( 44 );
			const scrolls = await page.evaluate(
				() =>
					document.documentElement.scrollWidth >
					document.documentElement.clientWidth
			);
			expect( scrolls ).toBe( false );
			// Every header control stays inside the viewport.
			const outside = await controlsOutside( page );
			expect( outside ).toEqual( [] );
		} );
	}

	test( 'S0027-AC6: axe finds no serious violation, the focus ring shows and the target is 44px tall', async ( {
		page,
	} ) => {
		await page.emulateMedia( { reducedMotion: 'reduce' } );
		await page.goto( '/' );
		const results = await new AxeBuilder( { page } ).analyze();
		const serious = results.violations
			.filter( ( v ) =>
				[ 'serious', 'critical' ].includes( v.impact || '' )
			)
			.map( ( v ) => v.id );
		expect( serious ).toEqual( [] );
		const link = page.locator( logoLink );
		const box = await link.boundingBox();
		expect( box?.height ).toBeGreaterThanOrEqual( 44 );
		for ( let i = 0; i < 6; i++ ) {
			await page.keyboard.press( 'Tab' );
			if (
				await link.evaluate(
					( el ) => el === el.ownerDocument.activeElement
				)
			) {
				break;
			}
		}
		await expect( link ).toBeFocused();
		const ring = await link.evaluate( ( el ) => {
			const style = window.getComputedStyle( el );
			return {
				style: style.outlineStyle,
				width: parseFloat( style.outlineWidth ),
			};
		} );
		expect( ring.style ).not.toBe( 'none' );
		expect( ring.width ).toBeGreaterThan( 0 );
	} );

	test( 'S0027-AC7: the image has dimensions, is not lazy and adds no cookie or external request', async ( {
		page,
		baseURL,
	} ) => {
		const origin = new URL( baseURL || 'http://localhost' ).origin;
		const external = [];
		/** @type {string[]} */
		const logoCookies = [];
		page.on( 'request', ( request ) => {
			// Same-origin and in-browser (blob:, data:) URLs are not external requests.
			if (
				! request.url().startsWith( origin ) &&
				! /^(blob|data):/.test( request.url() )
			) {
				external.push( request.url() );
			}
		} );
		page.on( 'response', async ( response ) => {
			if ( response.url().includes( 'storekit-test-logo' ) ) {
				const header = await response.headerValue( 'set-cookie' );
				if ( header ) {
					logoCookies.push( header );
				}
			}
		} );
		await page.goto( '/' );
		const img = page.locator( `${ logo } img` );
		await expect( img ).toHaveAttribute( 'width', /^\d+$/ );
		await expect( img ).toHaveAttribute( 'height', /^\d+$/ );
		expect( await img.getAttribute( 'loading' ) ).not.toBe( 'lazy' );
		await page.waitForLoadState( 'networkidle' );
		expect( external ).toEqual( [] );
		expect( logoCookies ).toEqual( [] );
	} );
} );

test( 'S0027-AC5: a very wide logo shrinks to the space available at 390px', async ( {
	page,
} ) => {
	setLogo( 800, 100 );
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( '/' );
	const scrolls = await page.evaluate(
		() =>
			document.documentElement.scrollWidth >
			document.documentElement.clientWidth
	);
	expect( scrolls ).toBe( false );
	const box = await page.locator( `${ logo } img` ).boundingBox();
	expect( box ).not.toBeNull();
	expect( box?.height ).toBeLessThanOrEqual( 44 );
	// The controls that follow the logo stay inside the viewport.
	const outside = await controlsOutside( page );
	expect( outside ).toEqual( [] );
} );

test( 'S0027-AC8: when the logo is removed the text name returns', async ( {
	page,
} ) => {
	removeLogo();
	await page.goto( '/' );
	await expect( page.locator( `${ logo } img` ) ).toHaveCount( 0 );
	await expect( page.locator( `a${ logo }` ) ).toHaveText( /\S/ );
} );
