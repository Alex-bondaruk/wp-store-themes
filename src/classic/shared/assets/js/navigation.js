/**
 * Mobile menu toggle: one button shows or hides the main navigation.
 *
 * {{generated}}
 */
( function () {
	const toggle = document.querySelector( '.{{p}}-header__toggle' );
	const nav = document.getElementById( '{{p}}-nav' );

	if ( ! toggle || ! nav ) {
		return;
	}

	toggle.addEventListener( 'click', function () {
		const open = toggle.getAttribute( 'aria-expanded' ) === 'true';
		toggle.setAttribute( 'aria-expanded', open ? 'false' : 'true' );
		nav.classList.toggle( 'is-open', ! open );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if (
			event.key === 'Escape' &&
			toggle.getAttribute( 'aria-expanded' ) === 'true'
		) {
			toggle.setAttribute( 'aria-expanded', 'false' );
			nav.classList.remove( 'is-open' );
			toggle.focus();
		}
	} );
} )();
