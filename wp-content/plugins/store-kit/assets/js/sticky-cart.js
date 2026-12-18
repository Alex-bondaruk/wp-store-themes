/**
 * Sticky add-to-cart bar (spec 0016). It shows once the product's own add-to-cart button has scrolled above the
 * viewport and hides again when that button is back in view. No scroll listener: an IntersectionObserver decides.
 */
( function () {
	'use strict';

	const bar = document.querySelector( '[data-storekit-sticky]' );
	const form = document.querySelector( 'form.cart' );
	if ( ! bar || ! form || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	const target = form.querySelector( '.single_add_to_cart_button' );
	const button = bar.querySelector( '[data-storekit-sticky-button]' );
	if ( ! target || ! button ) {
		return;
	}
	const variable = 'variable' === bar.getAttribute( 'data-type' );
	const reduced = window.matchMedia(
		'(prefers-reduced-motion: reduce)'
	).matches;

	function setVisible( visible ) {
		bar.hidden = ! visible;
		document.body.classList.toggle( 'storekit-sticky-on', visible );
	}

	// The root reaches far below the viewport, so the button counts as "intersecting" while it is in view or still
	// further down, and the observer fires exactly when it leaves through the top. Without the extra margin a fast
	// scroll from below the fold to past the button would never change the state, and no callback would run.
	new window.IntersectionObserver(
		( entries ) => {
			const entry = entries[ entries.length - 1 ];
			setVisible(
				! entry.isIntersecting && entry.boundingClientRect.top < 0
			);
		},
		{ rootMargin: '0px 0px 100000px 0px' }
	).observe( target );

	button.addEventListener( 'click', () => {
		if ( variable ) {
			const options = form.querySelector( '.variations select' );
			form.scrollIntoView( {
				behavior: reduced ? 'auto' : 'smooth',
				block: 'center',
			} );
			if ( options ) {
				options.focus( { preventScroll: true } );
			}
			return;
		}
		// The browser refuses to submit an invalid form (for example a quantity of 0). Show its message and keep
		// the button usable: nothing is submitted, so nothing would ever switch it back on.
		if ( ! form.reportValidity() ) {
			return;
		}
		// The real button submits the form, so WooCommerce validation and notices stay in one place.
		button.setAttribute( 'aria-busy', 'true' );
		button.disabled = true;
		target.click();
	} );

	// A page restored from the back-forward cache keeps the busy state of the click that left it.
	window.addEventListener( 'pageshow', ( event ) => {
		if ( event.persisted ) {
			button.removeAttribute( 'aria-busy' );
			button.disabled = false;
		}
	} );
} )();
