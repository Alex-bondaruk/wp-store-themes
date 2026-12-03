<?php
/**
 * Search form: used on the search page and the 404 page.
 *
 * @package Volt
 */

?>
<form role="search" method="get" class="volt-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="volt-search-field"><?php esc_html_e( 'Search', 'volt' ); ?></label>
	<input type="search" id="volt-search-field" class="volt-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'volt' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="volt-search__submit"><?php esc_html_e( 'Search', 'volt' ); ?></button>
</form>
