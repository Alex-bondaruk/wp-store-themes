<?php
/**
 * Search form: used on the search page and the 404 page.
 *
 * @package Folio
 */

?>
<form role="search" method="get" class="folio-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="folio-search-field"><?php esc_html_e( 'Search', 'folio' ); ?></label>
	<input type="search" id="folio-search-field" class="folio-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'folio' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="folio-search__submit"><?php esc_html_e( 'Search', 'folio' ); ?></button>
</form>
