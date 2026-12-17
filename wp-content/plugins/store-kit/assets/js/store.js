/**
 * Browser storage for the lists of product IDs shared by the wishlist and the comparison (specs 0011 and 0012),
 * plus the address helper the scripts that call the REST routes share. No cookies and no requests: a list is a JSON
 * array of positive integers under one localStorage key.
 */
( function () {
	'use strict';

	/**
	 * Adds or replaces one query argument. The address may already carry a query (plain permalinks give
	 * `?rest_route=...` and `?page_id=...`), so it is never built by string concatenation.
	 *
	 * @param {string} address Absolute or root-relative address.
	 * @param {string} name    Query argument.
	 * @param {string} value   Its value.
	 * @return {string} The address with the argument set.
	 */
	function withQuery( address, name, value ) {
		const url = new window.URL( address, window.location.href );
		url.searchParams.set( name, value );
		return url.href;
	}

	window.storekitStore = {
		withQuery,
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
