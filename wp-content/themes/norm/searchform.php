<?php
/**
 * Search form: used on the search page and the 404 page.
 *
 * @package Norm
 */

?>
<form role="search" method="get" class="norm-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="norm-search-field"><?php esc_html_e( 'Search', 'norm' ); ?></label>
	<input type="search" id="norm-search-field" class="norm-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'norm' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="norm-search__submit"><?php esc_html_e( 'Search', 'norm' ); ?></button>
</form>
