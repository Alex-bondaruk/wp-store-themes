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

	function bar() {
		return document.querySelector( '[data-storekit-compare-bar]' );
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
		region.querySelector(
			'[data-storekit-compare-count-text]'
		).textContent = region.dataset.countText.replace(
			'%s',
			String( ids.length )
		);
		region.querySelector( '[data-storekit-compare-link]' ).href =
			region.querySelector( '[data-storekit-compare-link]' ).pathname +
			'?ids=' +
			ids.join( ',' );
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
			? page.dataset.base + '?ids=' + list.join( ',' )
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
		const button = event.target.closest( '[data-storekit-compare]' );
		if ( button ) {
			toggle( parseInt( button.dataset.storekitCompare, 10 ) );
		}
	} );

	sync();
	document
		.querySelectorAll( '[data-storekit-compare-page]' )
		.forEach( initPage );
} )();
