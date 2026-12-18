/**
 * Wishlist for guests: the list of product IDs lives in localStorage (spec 0011).
 * No cookies, no requests except the one that loads product data for the wishlist page.
 */
( function () {
	'use strict';

	const KEY = 'storekit_wishlist';
	const MAX = 50;

	// Logged-in customers keep the list on the server; guests keep it in the browser.
	const config = window.storekitWishlist || {};

	function read() {
		if ( config.loggedIn ) {
			return ( config.ids || [] ).slice();
		}
		return window.storekitStore.read( KEY );
	}

	// Saves of a signed-in list go one at a time: each request carries the whole list, so two in flight
	// could reach the server in the wrong order and leave an older list behind. Only the latest waits.
	let saving = false;
	let queued = null;

	function flush() {
		if ( saving || null === queued ) {
			return;
		}
		const list = queued;
		queued = null;
		saving = true;
		const body = new window.FormData();
		body.append( 'action', config.action );
		body.append( 'nonce', config.nonce );
		body.append( 'ids', list.join( ',' ) );
		window
			.fetch( config.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				// The request outlives the page when the visitor leaves right after a click.
				keepalive: true,
				body,
			} )
			.catch( function () {} )
			.then( function () {
				saving = false;
				flush();
			} );
	}

	function write( list ) {
		if ( config.loggedIn ) {
			queued = list;
			flush();
			return;
		}
		window.storekitStore.write( KEY, list );
	}

	let ids = read();

	function sync() {
		document
			.querySelectorAll( '[data-storekit-wishlist]' )
			.forEach( function ( button ) {
				const id = parseInt( button.dataset.storekitWishlist, 10 );
				button.setAttribute(
					'aria-pressed',
					ids.indexOf( id ) !== -1 ? 'true' : 'false'
				);
			} );
		document
			.querySelectorAll( '[data-storekit-wishlist-count]' )
			.forEach( function ( count ) {
				count.textContent = String( ids.length );
				count.dataset.count = String( ids.length );
			} );
	}

	function announce() {
		document
			.querySelectorAll( '[data-storekit-wishlist-status]' )
			.forEach( function ( status ) {
				status.textContent = String( ids.length );
			} );
	}

	function toggle( id ) {
		// A guest list lives in the browser and another tab may have changed it since this page loaded.
		if ( ! config.loggedIn ) {
			ids = read();
		}
		const at = ids.indexOf( id );
		if ( at === -1 ) {
			if ( ids.length >= MAX ) {
				return;
			}
			ids.push( id );
		} else {
			ids.splice( at, 1 );
		}
		write( ids );
		sync();
		announce();
	}

	function el( tag, className, text ) {
		const node = document.createElement( tag );
		if ( className ) {
			node.className = className;
		}
		if ( text ) {
			node.textContent = text;
		}
		return node;
	}

	function buildItem( item, page ) {
		const li = el( 'li', 'storekit-wishlist__item' );
		li.dataset.productId = String( item.id );

		const image = el( 'a', 'storekit-wishlist__image' );
		image.href = item.url;
		image.setAttribute( 'tabindex', '-1' );
		image.setAttribute( 'aria-hidden', 'true' );
		// Markup comes from WooCommerce on the server (escaped there).
		image.innerHTML = item.image;
		li.appendChild( image );

		const body = el( 'div', 'storekit-wishlist__body' );
		const title = el( 'h2', 'storekit-wishlist__title' );
		const link = el( 'a', '', item.title );
		link.href = item.url;
		title.appendChild( link );
		body.appendChild( title );

		const price = el( 'p', 'storekit-wishlist__price' );
		price.innerHTML = item.price_html;
		body.appendChild( price );

		const actions = el( 'div', 'storekit-wishlist__actions' );
		const add = el(
			'a',
			'button storekit-wishlist__add',
			item.add_to_cart_text
		);
		add.href = item.add_to_cart_url;
		actions.appendChild( add );

		const remove = el(
			'button',
			'storekit-wishlist__remove',
			page.dataset.removeText
		);
		remove.type = 'button';
		remove.setAttribute(
			'aria-label',
			page.dataset.removeLabel.replace( '%s', () => item.title )
		);
		remove.addEventListener( 'click', function () {
			if ( ! config.loggedIn ) {
				ids = read();
			}
			ids = ids.filter( function ( id ) {
				return id !== item.id;
			} );
			write( ids );
			sync();
			announce();
			li.remove();
			if ( ! ids.length ) {
				showEmpty( page );
			}
			page.focus();
		} );
		actions.appendChild( remove );
		body.appendChild( actions );
		li.appendChild( body );
		return li;
	}

	function showEmpty( page ) {
		page.querySelector( '[data-storekit-wishlist-loading]' ).hidden = true;
		page.querySelector( '[data-storekit-wishlist-list]' ).hidden = true;
		page.querySelector( '[data-storekit-wishlist-empty]' ).hidden = false;
	}

	function renderPage( page ) {
		if ( ! ids.length ) {
			showEmpty( page );
			return;
		}
		const loading = page.querySelector(
			'[data-storekit-wishlist-loading]'
		);
		const list = page.querySelector( '[data-storekit-wishlist-list]' );
		window
			.fetch(
				window.storekitStore.withQuery(
					page.dataset.endpoint,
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
				const found = data.items.map( function ( item ) {
					return item.id;
				} );
				// Products that no longer exist drop out of the list.
				ids = ids.filter( function ( id ) {
					return found.indexOf( id ) !== -1;
				} );
				write( ids );
				sync();
				if ( ! data.items.length ) {
					showEmpty( page );
					return;
				}
				data.items.forEach( function ( item ) {
					list.appendChild( buildItem( item, page ) );
				} );
				loading.hidden = true;
				list.hidden = false;
			} )
			.catch( function () {
				loading.textContent = page.dataset.errorText;
			} );
	}

	document.addEventListener( 'click', function ( event ) {
		const button = event.target.closest( '[data-storekit-wishlist]' );
		if ( button ) {
			toggle( parseInt( button.dataset.storekitWishlist, 10 ) );
		}
	} );

	// A guest list changed in another tab: show it here too.
	window.addEventListener( 'storage', function ( event ) {
		if ( ! config.loggedIn && event.key === KEY ) {
			ids = read();
			sync();
		}
	} );

	sync();
	document
		.querySelectorAll( '[data-storekit-wishlist-page]' )
		.forEach( renderPage );
} )();
