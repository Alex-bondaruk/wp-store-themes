/**
 * Product image lightbox (spec 0025). Opens the main gallery image in a native dialog on click. The dialog is built on
 * the first click, so the page load only pays for this file. Without JavaScript the link opens the large file.
 */
( function () {
	'use strict';

	const link = document.querySelector(
		'.woocommerce-product-gallery__image a'
	);
	if ( ! link || ! window.HTMLDialogElement ) {
		return;
	}

	const label =
		( window.storekitLightbox && window.storekitLightbox.close ) || 'Close';
	let dialog = null;

	/**
	 * Builds the dialog once.
	 *
	 * @return {HTMLDialogElement} The dialog.
	 */
	function build() {
		const box = document.createElement( 'dialog' );
		box.className = 'storekit-lightbox';
		box.setAttribute(
			'aria-label',
			link.querySelector( 'img' )?.alt || label
		);

		const image = document.createElement( 'img' );
		image.className = 'storekit-lightbox__image';
		image.alt = link.querySelector( 'img' )?.alt || '';
		image.setAttribute( 'src', link.href );

		const close = document.createElement( 'button' );
		close.type = 'button';
		close.className = 'storekit-lightbox__close';
		close.setAttribute( 'aria-label', label );
		close.textContent = '×';
		close.addEventListener( 'click', () => box.close() );

		box.append( image, close );
		// A click on the backdrop lands on the dialog element itself, not on its children.
		box.addEventListener( 'click', ( event ) => {
			if ( event.target === box ) {
				box.close();
			}
		} );
		// The close button is the only control, so Tab keeps the focus on it instead of leaving the page.
		box.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Tab' ) {
				event.preventDefault();
				close.focus();
			}
		} );
		box.addEventListener( 'close', () => link.focus() );
		document.body.append( box );
		return box;
	}

	link.addEventListener( 'click', ( event ) => {
		event.preventDefault();
		dialog = dialog || build();
		dialog.showModal();
		dialog.querySelector( 'button' ).focus();
	} );
} )();
