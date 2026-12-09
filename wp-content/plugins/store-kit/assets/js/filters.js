/**
 * Catalog filters (spec 0013): the form works without JavaScript; this only opens the panel at wide widths.
 */
( function () {
	'use strict';

	if ( ! window.matchMedia( '(min-width: 782px)' ).matches ) {
		return;
	}
	document
		.querySelectorAll( '[data-storekit-filters]' )
		.forEach( function ( panel ) {
			panel.open = true;
		} );
} )();
