// Captures screenshots of the key pages of the active theme for the static gallery.
// Usage: node scripts/capture-gallery.js <theme> [baseUrl]   (writes gallery/img/<theme>/<page>-<device>.png)
const path = require( 'path' );
const fs = require( 'fs' );
const { chromium } = require( '@playwright/test' );

const theme = process.argv[ 2 ];
const base = process.argv[ 3 ] || 'http://localhost:8103';
if ( ! theme ) {
	// A command line tool: usage goes to stderr.
	// eslint-disable-next-line no-console
	console.error( 'Usage: node scripts/capture-gallery.js <theme> [baseUrl]' );
	process.exit( 1 );
}

const pages = [
	[ 'home', '/' ],
	[ 'catalog', '/shop/' ],
	[ 'product', '/product/demo-product-1/' ],
	[ 'cart', '/cart/', true ],
	[ 'checkout', '/checkout/', true ],
	[ 'contacts', '/contacts/' ],
];
const devices = {
	desktop: { width: 1440, height: 900 },
	mobile: { width: 390, height: 844 },
};

( async () => {
	const out = path.join( __dirname, '..', 'gallery', 'img', theme );
	fs.mkdirSync( out, { recursive: true } );
	const browser = await chromium.launch();
	for ( const [ device, viewport ] of Object.entries( devices ) ) {
		const context = await browser.newContext( {
			viewport,
			reducedMotion: 'reduce',
		} );
		const page = await context.newPage();
		// A product in the cart makes the cart and checkout screenshots meaningful.
		await page.goto( base + '/shop/' );
		await page
			.locator( '.add_to_cart_button.ajax_add_to_cart' )
			.first()
			.click();
		await page.waitForTimeout( 1500 );
		for ( const [ name, url ] of pages ) {
			await page.goto( base + url );
			await page.waitForLoadState( 'networkidle' );
			await page.screenshot( {
				path: path.join( out, `${ name }-${ device }.png` ),
				fullPage: true,
			} );
		}
		await context.close();
	}
	await browser.close();
} )();
