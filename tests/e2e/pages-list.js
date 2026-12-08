// Shared list of pages for the layout and accessibility checks (needs scripts/seed-pages.sh).
const { isBlock } = require( './theme' );

const all = [
	'/',
	'/shop/',
	'/product/demo-product-1/',
	'/about/',
	'/contacts/',
	'/delivery/',
	'/returns/',
	'/faq/',
	'/privacy/',
	'/terms/',
	'/blog/',
	'/lorem-post-1/',
	'/cart/',
	'/checkout/',
	'/my-account/',
	'/?s=demo',
	'/no-such-page/',
];

// Frame (spec 0010) gains its pages slice by slice; later slices extend this list until it matches `all`.
const frameReady = [
	'/',
	'/shop/',
	'/product/demo-product-1/',
	'/cart/',
	'/checkout/',
];

module.exports = isBlock ? frameReady : all;
