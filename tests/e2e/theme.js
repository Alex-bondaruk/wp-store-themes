// CSS prefix of the theme under test: the theme slug doubles as the class prefix (pure -> .pure-hero).
// Run against another theme with THEME_SLUG=volt (the seeded site must have that theme active).
const prefix = process.env.THEME_SLUG || 'pure';

// Frame is a block theme (spec 0010): its shop, cart and checkout come from WooCommerce Blocks, so the
// selectors differ from the classic themes. Specs take what they need from here.
const isBlock = prefix === 'frame';

const selectors = isBlock
	? {
			productCard: 'li.wc-block-product',
			productTitle: '.wp-block-post-title',
			addToCart: '.wp-block-button__link.add_to_cart_button',
			cartCount: '.wc-block-mini-cart__badge',
			shopMarker: 'li.wc-block-product',
			cartMarker: '.wp-block-woocommerce-cart',
			commentsRoot: '.frame-comments',
			commentAuthor: '.wp-block-comment-author-name',
			commentContent: '.wp-block-comment-content',
			commentSubmit: '.form-submit [type="submit"]',
			commentReply: '.comment-reply-link',
		}
	: {
			productCard: 'li.product',
			productTitle: '.woocommerce-loop-product__title',
			addToCart: 'a.add_to_cart_button',
			cartCount: `.${ prefix }-cart__count`,
			shopMarker: 'ul.products',
			cartMarker: `.${ prefix }-page__title, .woocommerce-cart`,
			commentsRoot: '.storekit-comments',
			commentAuthor: '.comment-author',
			commentContent: '.comment-content',
			commentSubmit: '.form-submit .submit',
			commentReply: '.reply a',
		};

/**
 * Clicks an add-to-cart button. The block theme updates the cart badge optimistically, so the test waits for the
 * Store API answer before it leaves the page; otherwise the request is cancelled and the cart stays empty.
 *
 * @param {import('@playwright/test').Page}    page    Page.
 * @param {import('@playwright/test').Locator} button  Button.
 */
async function addToCart( page, button ) {
	const stored = isBlock
		? page.waitForResponse( ( r ) =>
				r.url().includes( 'wc/store/v1/batch' )
			)
		: null;
	await button.click();
	if ( stored ) {
		await stored;
	}
}

module.exports = { prefix, isBlock, selectors, addToCart };
