/**
 * Search suggestions (spec 0015): an ARIA combobox over the product search. The form is an ordinary search form
 * without this script. One request is in flight at a time, started after a pause in typing.
 */
( function () {
	'use strict';

	/**
	 * Adds or replaces one query argument. The address may already carry a query (plain permalinks give
	 * `?rest_route=...` and `?page_id=...`), so it is never built by string concatenation.
	 *
	 * @param {string} address Absolute or root-relative address.
	 * @param {string} name    Query argument.
	 * @param {string} value   Its value.
	 * @return {string} The address with the argument set.
	 */
	function withQuery( address, name, value ) {
		const url = new window.URL( address, window.location.href );
		url.searchParams.set( name, value );
		return url.href;
	}

	const MIN = 2;
	const DELAY = 250;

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

	// The header search icon links to the search page; with JavaScript it opens the search panel instead.
	function setDrawer( drawer, open ) {
		const toggle = document.querySelector(
			'[data-storekit-search-toggle="' + drawer.id + '"]'
		);
		drawer.hidden = ! open;
		if ( toggle ) {
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
		if ( open ) {
			drawer.querySelector( 'input[name="s"]' ).focus();
		} else if ( toggle ) {
			toggle.focus();
		}
	}

	function initToggle( toggle ) {
		const drawer = document.getElementById(
			toggle.dataset.storekitSearchToggle
		);
		if ( ! drawer ) {
			return;
		}
		toggle.setAttribute( 'role', 'button' );
		toggle.setAttribute( 'aria-controls', drawer.id );
		toggle.setAttribute( 'aria-expanded', 'false' );
		toggle.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			setDrawer( drawer, drawer.hidden );
		} );
	}

	function init( form ) {
		const field = form.querySelector( 'input[name="s"]' );
		const panel = form.querySelector( '[data-storekit-suggest-panel]' );
		const list = form.querySelector( '[role="listbox"]' );
		const none = form.querySelector( '[data-storekit-suggest-none]' );
		const status = form.querySelector( '[data-storekit-suggest-status]' );
		const drawer = form.closest( '[data-storekit-search-panel]' );
		let timer = 0;
		let controller = null;
		let active = -1;

		function options() {
			return Array.from( list.querySelectorAll( '[role="option"]' ) );
		}

		function close() {
			window.clearTimeout( timer );
			if ( controller ) {
				controller.abort();
				controller = null;
			}
			panel.hidden = true;
			// Empty list: the arrow keys and Enter look at its options, and a closed list has none to offer.
			list.textContent = '';
			field.setAttribute( 'aria-expanded', 'false' );
			field.removeAttribute( 'aria-activedescendant' );
			active = -1;
		}

		function highlight( index ) {
			const items = options();
			items.forEach( function ( item, at ) {
				item.setAttribute(
					'aria-selected',
					at === index ? 'true' : 'false'
				);
			} );
			active = index;
			if ( index >= 0 && items[ index ] ) {
				field.setAttribute(
					'aria-activedescendant',
					items[ index ].id
				);
				items[ index ].scrollIntoView( { block: 'nearest' } );
			} else {
				field.removeAttribute( 'aria-activedescendant' );
			}
		}

		function searchUrl() {
			const url = new window.URL( form.action, window.location.href );
			url.searchParams.set( 's', field.value );
			url.searchParams.set( 'post_type', 'product' );
			return url.toString();
		}

		function option( id, className ) {
			const item = el( 'li', 'storekit-suggest__option ' + className );
			item.id = id;
			item.setAttribute( 'role', 'option' );
			item.setAttribute( 'aria-selected', 'false' );
			return item;
		}

		function show( items ) {
			list.textContent = '';
			items.forEach( function ( product, at ) {
				const item = option(
					field.id + '-opt-' + at,
					'storekit-suggest__product'
				);
				item.dataset.href = product.url;
				const image = el( 'span', 'storekit-suggest__image' );
				// Markup comes from WooCommerce on the server (escaped there).
				image.innerHTML = product.image;
				item.appendChild( image );
				item.appendChild(
					el( 'span', 'storekit-suggest__name', product.title )
				);
				const price = el( 'span', 'storekit-suggest__price' );
				price.innerHTML = product.price_html;
				item.appendChild( price );
				list.appendChild( item );
			} );
			const all = option(
				field.id + '-opt-all',
				'storekit-suggest__all'
			);
			all.dataset.href = searchUrl();
			all.textContent = form.dataset.allText;
			list.appendChild( all );
			none.hidden = items.length > 0;
			none.textContent = items.length ? '' : form.dataset.noneText;
			panel.hidden = false;
			field.setAttribute( 'aria-expanded', 'true' );
			highlight( -1 );
			status.textContent = items.length
				? form.dataset.countText.replace( '%s', String( items.length ) )
				: form.dataset.noneText;
		}

		function request() {
			const query = field.value.trim();
			if ( query.length < MIN ) {
				close();
				return;
			}
			if ( controller ) {
				controller.abort();
			}
			controller = new window.AbortController();
			window
				.fetch( withQuery( form.dataset.endpoint, 'q', query ), {
					signal: controller.signal,
				} )
				.then( function ( response ) {
					if ( ! response.ok ) {
						throw new Error( 'bad response' );
					}
					return response.json();
				} )
				.then( function ( data ) {
					if ( field.value.trim() === query ) {
						show( data.items );
					}
				} )
				.catch( function ( error ) {
					// An aborted request is normal; any other error closes the list and the form still works.
					if ( error.name !== 'AbortError' ) {
						close();
					}
				} );
		}

		field.addEventListener( 'input', function () {
			window.clearTimeout( timer );
			if ( field.value.trim().length < MIN ) {
				close();
				return;
			}
			timer = window.setTimeout( request, DELAY );
		} );

		field.addEventListener( 'keydown', function ( event ) {
			const items = options();
			if ( event.key === 'Escape' ) {
				if ( ! panel.hidden ) {
					event.preventDefault();
					close();
				} else if ( drawer && ! drawer.hidden ) {
					event.preventDefault();
					setDrawer( drawer, false );
				}
			} else if ( event.key === 'ArrowDown' && items.length ) {
				event.preventDefault();
				highlight( ( active + 1 ) % items.length );
			} else if ( event.key === 'ArrowUp' && items.length ) {
				event.preventDefault();
				highlight( active <= 0 ? items.length - 1 : active - 1 );
			} else if (
				event.key === 'Enter' &&
				active >= 0 &&
				items[ active ]
			) {
				event.preventDefault();
				window.location.assign( items[ active ].dataset.href );
			}
		} );

		list.addEventListener( 'mousedown', function ( event ) {
			// Keeps the focus in the field, so the click is not lost to a blur.
			event.preventDefault();
		} );
		list.addEventListener( 'click', function ( event ) {
			const item = event.target.closest( '[role="option"]' );
			if ( item ) {
				window.location.assign( item.dataset.href );
			}
		} );
		document.addEventListener( 'click', function ( event ) {
			if ( ! form.contains( event.target ) ) {
				close();
			}
		} );
		form.addEventListener( 'focusout', function () {
			window.setTimeout( function () {
				if ( ! form.contains( form.ownerDocument.activeElement ) ) {
					close();
				}
			}, 0 );
		} );
	}

	document.querySelectorAll( '[data-storekit-suggest]' ).forEach( init );
	document
		.querySelectorAll( '[data-storekit-search-toggle]' )
		.forEach( initToggle );
} )();
