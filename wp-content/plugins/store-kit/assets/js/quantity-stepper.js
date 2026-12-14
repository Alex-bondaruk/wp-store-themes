/**
 * Quantity stepper (spec 0020). Wraps every `input.qty` with minus and plus buttons. The input stays the source of
 * truth (WooCommerce, the sticky bar and form submission read it as before); the buttons only change its value,
 * respecting min, max and step, and fire the input and change events so the cart form notices.
 */
( function () {
	'use strict';

	const text = window.storekitQuantity || {};
	const marker = 'data-storekit-qty';

	function number( value, fallback ) {
		const parsed = parseFloat( value );
		return Number.isNaN( parsed ) ? fallback : parsed;
	}

	function limits( input ) {
		return {
			step: number( input.step, 1 ) || 1,
			min: number( input.min, 0 ),
			max: number( input.max, Infinity ),
		};
	}

	function sync( wrap ) {
		const input = wrap.querySelector( 'input.qty' );
		const less = wrap.querySelector( '[data-storekit-qty-step="-1"]' );
		const more = wrap.querySelector( '[data-storekit-qty-step="1"]' );
		if ( ! input || ! less || ! more ) {
			return;
		}
		const { step, min, max } = limits( input );
		const value = number( input.value, min );
		less.disabled = input.disabled || value - step < min;
		more.disabled = input.disabled || value + step > max;
	}

	function button( direction, label ) {
		const node = document.createElement( 'button' );
		node.type = 'button';
		node.className = 'storekit-qty__button';
		node.setAttribute( marker + '-step', String( direction ) );
		node.setAttribute( 'aria-label', label );
		node.textContent = direction < 0 ? '−' : '+';
		return node;
	}

	function enhance( wrap ) {
		const input = wrap.querySelector( 'input.qty[type="number"]' );
		if ( ! input || wrap.hasAttribute( marker ) ) {
			return;
		}
		wrap.setAttribute( marker, '' );
		wrap.setAttribute( 'role', 'group' );
		wrap.setAttribute(
			'aria-label',
			input.getAttribute( 'aria-label' ) || text.group || 'Quantity'
		);
		wrap.insertBefore( button( -1, text.decrease || 'Decrease' ), input );
		input.after( button( 1, text.increase || 'Increase' ) );
		sync( wrap );
	}

	function scan() {
		document.querySelectorAll( '.quantity' ).forEach( enhance );
	}

	document.addEventListener( 'click', ( event ) => {
		const target = event.target.closest
			? event.target.closest( '[data-storekit-qty-step]' )
			: null;
		if ( ! target ) {
			return;
		}
		const wrap = target.closest( '.quantity' );
		const input = wrap && wrap.querySelector( 'input.qty' );
		if ( ! input || target.disabled ) {
			return;
		}
		const { step, min, max } = limits( input );
		const direction = Number(
			target.getAttribute( 'data-storekit-qty-step' )
		);
		const current = number( input.value, min );
		const next = Math.min(
			max,
			Math.max( min, current + direction * step )
		);
		// Avoid floating point noise such as 0.30000000000000004 for fractional steps.
		input.value = String( Math.round( next * 1e6 ) / 1e6 );
		input.dispatchEvent( new window.Event( 'input', { bubbles: true } ) );
		input.dispatchEvent( new window.Event( 'change', { bubbles: true } ) );
		sync( wrap );
	} );

	document.addEventListener( 'input', ( event ) => {
		const wrap = event.target.closest
			? event.target.closest( '.quantity' )
			: null;
		if ( wrap ) {
			sync( wrap );
		}
	} );

	scan();
	// The cart form is replaced after an update, so look again when the page changes.
	new window.MutationObserver( scan ).observe( document.body, {
		childList: true,
		subtree: true,
	} );
} )();
