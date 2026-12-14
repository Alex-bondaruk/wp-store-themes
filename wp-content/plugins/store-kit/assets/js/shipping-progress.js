/**
 * Free shipping progress for block themes (spec 0019). The block cart and mini cart update in the browser, so a
 * notice printed once by the server would go stale. This keeps every `.storekit-shipping` element in step with the
 * cart data WooCommerce already holds in the browser (the `wc/store/cart` store). No request of its own.
 * The cart page is the only place: no theme opens a mini cart drawer (Frame's mini cart links to the cart page).
 */
( function () {
	'use strict';

	const config = window.storekitShipping;
	if ( ! config || ! window.wp || ! window.wp.data ) {
		return;
	}
	const storeName = 'wc/store/cart';

	function money( minor, totals ) {
		const unit = Number( totals.currency_minor_unit );
		const parts = ( minor / Math.pow( 10, unit ) )
			.toFixed( unit )
			.split( '.' );
		const whole = parts[ 0 ].replace(
			/\B(?=(\d{3})+(?!\d))/g,
			totals.currency_thousand_separator
		);
		const fraction = parts[ 1 ]
			? totals.currency_decimal_separator + parts[ 1 ]
			: '';
		return (
			totals.currency_prefix + whole + fraction + totals.currency_suffix
		);
	}

	function counted( totals ) {
		let amount = Number( totals.total_items );
		if ( config.inclTax ) {
			amount += Number( totals.total_items_tax );
		}
		if ( ! config.ignoreDiscounts ) {
			amount -= Number( totals.total_discount );
			if ( config.inclTax ) {
				amount -= Number( totals.total_discount_tax );
			}
		}
		return amount;
	}

	function paint( root, totals, hasItems ) {
		// Writing to the DOM wakes the observer below, so repaint only when the cart amount really changed.
		const signature = hasItems + ':' + counted( totals );
		if ( root.getAttribute( 'data-signature' ) === signature ) {
			return;
		}
		root.setAttribute( 'data-signature', signature );
		root.hidden = ! hasItems;
		if ( ! hasItems ) {
			return;
		}
		const unit = Math.pow( 10, Number( totals.currency_minor_unit ) );
		const amount = counted( totals ) / unit;
		const missing = Math.max( 0, config.threshold - amount );
		const share = Math.max(
			0,
			Math.min( 100, Math.floor( ( amount / config.threshold ) * 100 ) )
		);
		const reached = missing <= 0;
		root.classList.toggle( 'storekit-shipping--reached', reached );
		root.setAttribute( 'data-reached', reached ? '1' : '0' );
		root.querySelector( '.storekit-shipping__text' ).textContent = reached
			? config.reached
			: config.add.replace(
					'%s',
					money( Math.round( missing * unit ), totals )
				);
		root.querySelector( '[role="progressbar"]' ).setAttribute(
			'aria-valuenow',
			String( share )
		);
		root.querySelector( '.storekit-shipping__fill' ).style.width =
			share + '%';
	}

	function update() {
		const select = window.wp.data.select( storeName );
		if ( ! select || ! select.hasFinishedResolution( 'getCartData' ) ) {
			return;
		}
		const totals = select.getCartTotals();
		const hasItems = select.getCartData().items.length > 0;
		document
			.querySelectorAll( '.storekit-shipping' )
			.forEach( ( root ) => paint( root, totals, hasItems ) );
	}

	window.wp.data.subscribe( update, storeName );
	new window.MutationObserver( update ).observe( document.body, {
		childList: true,
		subtree: true,
	} );
	update();
} )();
