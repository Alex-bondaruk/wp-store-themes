/**
 * Add-to-cart confirmation (spec 0021). After WooCommerce's ajax add succeeds on a catalog card, writes "Added to
 * cart: <name>" into a live region that already exists in the page, so assistive technology announces it, and shows
 * it for a few seconds. A failed add fires no `added_to_cart` event, so nothing shows. The name is written as text.
 */
( function () {
	'use strict';

	const config = window.storekitAdd;
	const region = document.querySelector( '[data-storekit-add]' );
	const $ = window.jQuery;
	if ( ! config || ! region ) {
		return;
	}
	const text = region.querySelector( '[data-storekit-add-text]' );
	const link = region.querySelector( '[data-storekit-add-link]' );
	const visibleFor = 5000;
	let timer = 0;

	function hide() {
		window.clearTimeout( timer );
		region.removeAttribute( 'data-open' );
	}

	function show( name ) {
		text.textContent = config.added.replace( '%s', () => name );
		link.hidden = false;
		region.setAttribute( 'data-open', '' );
		window.clearTimeout( timer );
		timer = window.setTimeout( hide, visibleFor );
	}

	function nameOf( button ) {
		const card = button.closest( 'li.product, .product' );
		const title =
			card &&
			card.querySelector(
				'.woocommerce-loop-product__title, .wp-block-post-title'
			);
		return title ? title.textContent.trim() : '';
	}

	// Classic themes: WooCommerce's ajax add fires a jQuery event that carries the clicked button.
	if ( $ ) {
		$( document.body ).on(
			'added_to_cart',
			function ( event, fragments, hash, $button ) {
				const button = $button && $button[ 0 ];
				if ( button ) {
					show( nameOf( button ) );
				}
			}
		);
	}

	// Block themes: the product button block announces a successful add with a DOM event but no product, so the
	// name comes from the last card button the visitor pressed.
	let lastCard = null;
	document.addEventListener( 'click', ( event ) => {
		const target = event.target.closest
			? event.target.closest(
					'.wp-block-button__link.add_to_cart_button'
				)
			: null;
		lastCard = target;
	} );
	document.body.addEventListener( 'wc-blocks_added_to_cart', () => {
		if ( lastCard ) {
			show( nameOf( lastCard ) );
		}
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( 'Escape' === event.key && region.hasAttribute( 'data-open' ) ) {
			hide();
		}
	} );
} )();
