<?php
/**
 * Search form: used on the search page and the 404 page.
 *
 * @package Pure
 */

?>
<form role="search" method="get" class="pure-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="pure-search-field"><?php esc_html_e( 'Search', 'pure' ); ?></label>
	<input type="search" id="pure-search-field" class="pure-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'pure' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="pure-search__submit"><?php esc_html_e( 'Search', 'pure' ); ?></button>
</form>
