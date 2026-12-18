/**
 * Product comparison (spec 0012): up to four product IDs live in localStorage. The Compare page is built on the
 * server from the IDs in its address, so the script only keeps the list and moves the visitor there.
 */
( function () {
	'use strict';

	const KEY = 'storekit_compare';
	const MAX = 4;
	const store = window.storekitStore;

	let ids = store.read( KEY ).slice( 0, MAX );

	// Product data for the bar, kept in memory; only ids not seen yet are requested (spec 0026).
	const known = {};

	function bar() {
		return document.querySelector( '[data-storekit-compare-bar]' );
	}

	/**
	 * Builds one bar item from a product's data. The image comes from the card markup the route returns; only its
	 * address and text are copied, no HTML from the response is inserted.
	 *
	 * @param {Object} region The bar element.
	 * @param {number} id     Product id.
	 * @return {HTMLLIElement} The item.
	 */
	function buildItem( region, id ) {
		const data = known[ id ];
		const item = document.createElement( 'li' );
		item.className = 'storekit-compare-bar__item';
		const source = new window.DOMParser()
			.parseFromString( data.image, 'text/html' )
			.querySelector( 'img' );
		if ( source && source.getAttribute( 'src' ) ) {
			const image = document.createElement( 'img' );
			image.setAttribute( 'src', source.getAttribute( 'src' ) );
			image.alt = '';
			image.width = 40;
			image.height = 40;
			item.append( image );
		}
		const name = document.createElement( 'span' );
		name.className = 'storekit-compare-bar__name';
		name.textContent = data.title;
		const remove = document.createElement( 'button' );
		remove.type = 'button';
		remove.className = 'storekit-compare-bar__remove';
		remove.dataset.storekitCompareBarRemove = String( id );
		remove.setAttribute(
			'aria-label',
			region.dataset.removeText.replace( '%s', () => data.title )
		);
		remove.textContent = '\u00d7';
		item.append( name, remove );
		return item;
	}

	/**
	 * Lifts the sticky add-to-cart bar of the themes above this bar, so the two never overlap (spec 0026).
	 *
	 * @param {Object} region The bar element.
	 */
	function reserveSpace( region ) {
		const root = document.documentElement;
		if ( region.hidden ) {
			root.style.removeProperty( '--storekit-sticky-offset' );
			return;
		}
		root.style.setProperty(
			'--storekit-sticky-offset',
			region.offsetHeight + 'px'
		);
	}

	function renderItems( region ) {
		const list = region.querySelector( '[data-storekit-compare-items]' );
		list.replaceChildren(
			...ids
				.filter( function ( id ) {
					return known[ id ];
				} )
				.map( function ( id ) {
					return buildItem( region, id );
				} )
		);
		reserveSpace( region );
	}

	function loadItems( region ) {
		const missing = ids.filter( function ( id ) {
			return ! known[ id ];
		} );
		if ( ! missing.length || ! region.dataset.endpoint ) {
			return;
		}
		window
			.fetch(
				store.withQuery(
					region.dataset.endpoint,
					'ids',
					missing.join( ',' )
				)
			)
			.then( function ( response ) {
				return response.ok ? response.json() : { items: [] };
			} )
			.then( function ( body ) {
				body.items.forEach( function ( item ) {
					known[ item.id ] = item;
				} );
				renderItems( region );
			} )
			.catch( function () {
				// The count and the link keep working without the item list.
			} );
	}

	function sync() {
		document
			.querySelectorAll( '[data-storekit-compare]' )
			.forEach( function ( button ) {
				const id = parseInt( button.dataset.storekitCompare, 10 );
				button.setAttribute(
					'aria-pressed',
					ids.indexOf( id ) !== -1 ? 'true' : 'false'
				);
			} );
		const region = bar();
		if ( ! region ) {
			return;
		}
		region.hidden = ! ids.length;
		renderItems( region );
		loadItems( region );
		region.querySelector(
			'[data-storekit-compare-count-text]'
		).textContent = region.dataset.countText.replace(
			'%s',
			String( ids.length )
		);
		const link = region.querySelector( '[data-storekit-compare-link]' );
		link.href = store.withQuery( link.href, 'ids', ids.join( ',' ) );
		reserveSpace( region );
	}

	function message( text ) {
		const region = bar();
		if ( region ) {
			region.querySelector(
				'[data-storekit-compare-message]'
			).textContent = text;
		}
	}

	function toggle( id ) {
		// Another tab may have changed the list since this page loaded.
		ids = store.read( KEY ).slice( 0, MAX );
		const at = ids.indexOf( id );
		if ( at === -1 ) {
			if ( ids.length >= MAX ) {
				const region = bar();
				message( region ? region.dataset.limitText : '' );
				return;
			}
			ids.push( id );
		} else {
			ids.splice( at, 1 );
		}
		message( '' );
		store.write( KEY, ids );
		sync();
	}

	function listUrl( page, list ) {
		return list.length
			? store.withQuery( page.dataset.base, 'ids', list.join( ',' ) )
			: page.dataset.base;
	}

	function initPage( page ) {
		const inAddress = new URLSearchParams( window.location.search ).get(
			'ids'
		);
		// Opening the page without a list: continue with the one kept in the browser.
		if ( ! inAddress && ids.length ) {
			window.location.replace( listUrl( page, ids ) );
			return;
		}
		const diff = page.querySelector( '[data-storekit-compare-diff]' );
		if ( diff ) {
			diff.addEventListener( 'change', function () {
				page.querySelectorAll( '[data-storekit-compare-row]' ).forEach(
					function ( row ) {
						const values = Array.from(
							row.querySelectorAll( 'td' )
						).map( function ( cell ) {
							return cell.textContent.trim();
						} );
						const same = values.every( function ( value ) {
							return value === values[ 0 ];
						} );
						row.hidden = diff.checked && same;
					}
				);
			} );
		}
		page.addEventListener( 'click', function ( event ) {
			const remove = event.target.closest(
				'[data-storekit-compare-remove]'
			);
			if ( ! remove ) {
				return;
			}
			const id = parseInt( remove.dataset.storekitCompareRemove, 10 );
			ids = store.read( KEY ).slice( 0, MAX );
			ids = ids.filter( function ( other ) {
				return other !== id;
			} );
			store.write( KEY, ids );
			const shown = remove.dataset.ids
				.split( ',' )
				.map( Number )
				.filter( function ( other ) {
					return other !== id;
				} );
			window.location.href = listUrl( page, shown );
		} );
	}

	document.addEventListener( 'click', function ( event ) {
		const region = bar();
		const barRemove = event.target.closest(
			'[data-storekit-compare-bar-remove]'
		);
		if ( barRemove && region ) {
			toggle(
				parseInt( barRemove.dataset.storekitCompareBarRemove, 10 )
			);
			// The removed button is gone; keep keyboard focus inside the bar, or, when the bar hides because
			// the list is now empty, on the control of the product that was just removed.
			const next = ids.length
				? region.querySelector(
						'[data-storekit-compare-bar-remove]'
					) || region.querySelector( '[data-storekit-compare-link]' )
				: document.querySelector(
						'[data-storekit-compare="' +
							barRemove.dataset.storekitCompareBarRemove +
							'"]'
					) || document.querySelector( '[data-storekit-compare]' );
			if ( next ) {
				next.focus();
			}
			return;
		}
		if ( event.target.closest( '[data-storekit-compare-clear]' ) ) {
			ids = [];
			message( '' );
			store.write( KEY, ids );
			sync();
			// The bar hides with the focused button inside it: hand focus to the first control on the page.
			const first = document.querySelector( '[data-storekit-compare]' );
			if ( first ) {
				first.focus();
			}
			return;
		}
		const button = event.target.closest( '[data-storekit-compare]' );
		if ( button ) {
			toggle( parseInt( button.dataset.storekitCompare, 10 ) );
		}
	} );

	// The list changed in another tab: show it here too.
	window.addEventListener( 'storage', function ( event ) {
		if ( event.key === KEY ) {
			ids = store.read( KEY ).slice( 0, MAX );
			sync();
		}
	} );

	sync();
	document
		.querySelectorAll( '[data-storekit-compare-page]' )
		.forEach( initPage );
} )();
