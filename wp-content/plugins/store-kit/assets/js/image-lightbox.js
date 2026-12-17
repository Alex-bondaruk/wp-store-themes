/**
 * Product image lightbox (spec 0025). Opens the clicked gallery image in a native dialog. The dialog is built on the
 * first click, so the page load only pays for this file, and it reads the image link every time it opens, because
 * WooCommerce rewrites that link when a variation is picked. Without JavaScript the link opens the large file.
 */
( function () {
	'use strict';

	const selector = '.woocommerce-product-gallery__image a';
	if ( ! document.querySelector( selector ) || ! window.HTMLDialogElement ) {
		return;
	}

	const label =
		( window.storekitLightbox && window.storekitLightbox.close ) || 'Close';
	let dialog = null;
	let opener = null;

	/**
	 * Builds the dialog once.
	 *
	 * @return {HTMLDialogElement} The dialog.
	 */
	function build() {
		const box = document.createElement( 'dialog' );
		box.className = 'storekit-lightbox';

		const image = document.createElement( 'img' );
		image.className = 'storekit-lightbox__image';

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
		box.addEventListener( 'close', () => opener && opener.focus() );
		document.body.append( box );
		return box;
	}

	document.addEventListener( 'click', ( event ) => {
		const link = event.target.closest( selector );
		if ( ! link ) {
			return;
		}
		event.preventDefault();
		dialog = dialog || build();
		opener = link;

		const name =
			link.querySelector( 'img' )?.alt ||
			document.querySelector( 'h1' )?.textContent.trim() ||
			label;
		const image = dialog.querySelector( 'img' );
		image.setAttribute( 'src', link.href );
		image.alt = link.querySelector( 'img' )?.alt || '';
		dialog.setAttribute( 'aria-label', name );
		dialog.showModal();
		dialog.querySelector( 'button' ).focus();
	} );
} )();
