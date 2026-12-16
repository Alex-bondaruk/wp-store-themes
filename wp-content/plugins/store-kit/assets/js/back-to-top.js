/**
 * Back-to-top button (spec 0024). Shows the button after two viewport heights of scroll, returns the page to the top
 * and moves keyboard focus there too, so the next Tab starts at the first control of the page.
 */
( function () {
	'use strict';

	const button = document.querySelector( '[data-storekit-top]' );
	if ( ! button ) {
		return;
	}

	let waiting = false;

	function update() {
		waiting = false;
		button.hidden = window.scrollY <= window.innerHeight * 2;
	}

	function schedule() {
		if ( ! waiting ) {
			waiting = true;
			window.requestAnimationFrame( update );
		}
	}

	function focusTop() {
		// The page body takes focus for a moment, so the next Tab lands on the first control after it.
		const body = document.body;
		body.setAttribute( 'tabindex', '-1' );
		body.focus( { preventScroll: true } );
		body.addEventListener(
			'blur',
			function () {
				body.removeAttribute( 'tabindex' );
			},
			{ once: true }
		);
	}

	button.addEventListener( 'click', function () {
		const reduced = window.matchMedia(
			'(prefers-reduced-motion: reduce)'
		).matches;
		focusTop();
		window.scrollTo( { top: 0, behavior: reduced ? 'auto' : 'smooth' } );
	} );

	window.addEventListener( 'scroll', schedule, { passive: true } );
	window.addEventListener( 'resize', schedule );
	update();
} )();
