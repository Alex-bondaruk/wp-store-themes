/**
 * Recently viewed products (spec 0014): the product page records its own ID in localStorage and shows the
 * previous ones as cards. The only request fetches card data for the IDs, and only when there is history.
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
		const current = parseInt( section.dataset.storekitRecent, 10 );
		const max = parseInt( section.dataset.max, 10 ) || 8;
		const before = store.read( KEY );
		const others = before.filter( function ( id ) {
			return id !== current;
		} );
		// The page's product goes to the front; the list never holds more than the limit.
		store.write( KEY, [ current ].concat( others ).slice( 0, max ) );

		const list = section.querySelector( '[data-storekit-recent-list]' );
		section
			.querySelector( '[data-storekit-recent-clear]' )
			.addEventListener( 'click', function () {
				store.write( KEY, [ current ] );
				section.hidden = true;
				list.textContent = '';
				const heading = document.querySelector( 'h1' );
				if ( heading ) {
					heading.setAttribute( 'tabindex', '-1' );
					heading.focus();
				}
			} );

		if ( ! others.length ) {
			return;
		}
		window
			.fetch(
				window.storekitStore.withQuery(
					section.dataset.endpoint,
					'ids',
					others.join( ',' )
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
				// Products that no longer exist drop out of the history.
				store.write(
					KEY,
					[ current ]
						.concat(
							others.filter( function ( id ) {
								return found.indexOf( id ) !== -1;
							} )
						)
						.slice( 0, max )
				);
				if ( ! data.items.length ) {
					return;
				}
				data.items.forEach( function ( item ) {
					list.appendChild( buildCard( item ) );
				} );
				section.hidden = false;
			} )
			.catch( function () {
				// No history row on an error; the page works without it.
			} );
	}

	document.querySelectorAll( '[data-storekit-recent]' ).forEach( init );
} )();
