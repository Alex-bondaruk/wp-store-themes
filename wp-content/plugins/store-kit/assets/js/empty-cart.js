/**
 * Empty cart suggestions (spec 0022): shows the last products from the recently viewed history (spec 0014).
 * The only request fetches card data for the IDs, and only when there is history.
 */
( function () {
	'use strict';

	const KEY = 'storekit_recent';
	const store = window.storekitStore;

	function el( tag, className ) {
		const node = document.createElement( tag );
		if ( className ) {
			node.className = className;
		}
		return node;
	}

	function buildCard( item ) {
		const li = el( 'li', 'storekit-recent__item' );
		const image = el( 'a', 'storekit-recent__image' );
		image.href = item.url;
		image.setAttribute( 'tabindex', '-1' );
		image.setAttribute( 'aria-hidden', 'true' );
		// Markup comes from WooCommerce on the server (escaped there).
		image.innerHTML = item.image;
		li.appendChild( image );
		const title = el( 'a', 'storekit-recent__link' );
		title.href = item.url;
		title.textContent = item.title;
		li.appendChild( title );
		const price = el( 'p', 'storekit-recent__price' );
		price.innerHTML = item.price_html;
		li.appendChild( price );
		return li;
	}

	function init( section ) {
		const list = section.querySelector( '[data-storekit-empty-cart-list]' );
		if ( list.children.length ) {
			return;
		}
		const max = parseInt( section.dataset.max, 10 ) || 4;
		const ids = store.read( KEY ).slice( 0, max );
		if ( ! ids.length ) {
			return;
		}
		window
			.fetch(
				window.storekitStore.withQuery(
					section.dataset.endpoint,
					'ids',
					ids.join( ',' )
				)
			)
			.then( function ( response ) {
				if ( ! response.ok ) {
					throw new Error( 'bad response' );
				}
				return response.json();
			} )
			.then( function ( data ) {
				if ( ! data.items.length ) {
					return;
				}
				data.items.forEach( function ( item ) {
					list.appendChild( buildCard( item ) );
				} );
				section.hidden = false;
			} )
			.catch( function () {
				// No suggestions on an error; the empty cart works without them.
			} );
	}

	function scan() {
		document
			.querySelectorAll( '[data-storekit-empty-cart]' )
			.forEach( init );
	}

	/**
	 * The block cart (Frame) never reloads: its section is always in the page and follows the cart store.
	 * Only a change between empty and filled does anything, so the store's many updates stay cheap.
	 *
	 * @param {HTMLElement} section The suggestions section.
	 */
	function followBlockCart( section ) {
		let wasEmpty = null;
		function check() {
			let cart;
			try {
				cart = window.wp.data.select( 'wc/store/cart' );
			} catch {
				return;
			}
			if ( ! cart || ! cart.hasFinishedResolution( 'getCartData' ) ) {
				return;
			}
			const empty = cart.getCartData().items.length === 0;
			if ( empty === wasEmpty ) {
				return;
			}
			wasEmpty = empty;
			section.hidden = true;
			section.querySelector(
				'[data-storekit-empty-cart-list]'
			).textContent = '';
			if ( empty ) {
				init( section );
			}
		}
		window.wp.data.subscribe( check );
		check();
	}

	const blockSection = document.querySelector(
		'[data-storekit-empty-cart][data-block]'
	);
	if ( blockSection ) {
		if ( window.wp && window.wp.data ) {
			followBlockCart( blockSection );
		}
	} else {
		scan();
		// WooCommerce swaps the cart markup after an ajax update; the empty cart arrives with a new section.
		if ( window.jQuery ) {
			window.jQuery( document.body ).on( 'updated_wc_div', scan );
		}
	}
} )();
