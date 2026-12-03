<?php
/**
 * Search form: used on the search page and the 404 page.
 *
 * @package Mart
 */

?>
<form role="search" method="get" class="mart-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="mart-search-field"><?php esc_html_e( 'Search', 'mart' ); ?></label>
	<input type="search" id="mart-search-field" class="mart-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'mart' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="mart-search__submit"><?php esc_html_e( 'Search', 'mart' ); ?></button>
</form>
