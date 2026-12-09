/**
 * Browser storage for the lists of product IDs shared by the wishlist and the comparison (specs 0011 and 0012).
 * No cookies and no requests: a list is a JSON array of positive integers under one localStorage key.
 */
( function () {
	'use strict';

	window.storekitStore = {
		read( key ) {
			try {
				const list = JSON.parse(
					window.localStorage.getItem( key ) || '[]'
				);
				return Array.isArray( list )
					? list.filter( function ( id ) {
							return Number.isInteger( id ) && id > 0;
						} )
					: [];
			} catch {
				return [];
			}
		},
		write( key, list ) {
			try {
				window.localStorage.setItem( key, JSON.stringify( list ) );
			} catch {
				// Storage is blocked (private mode): the list lasts for this page only.
			}
		},
	};
} )();
