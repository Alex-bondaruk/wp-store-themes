<?php
/**
 * Search form: used in the header, on the search page and on the 404 page.
 *
 * @package Mart
 */

// Every form needs its own field ID: the suggestion list refers to it.
static $mart_search_count = 0;
++$mart_search_count;
$mart_search_id = 1 === $mart_search_count ? 'mart-search-field' : 'mart-search-field-' . $mart_search_count;

if ( class_exists( '\StoreKit\Suggest' ) && current_theme_supports( 'storekit-search' ) ) {
	// The plugin prints the form with the suggestion list; the classes keep the theme's look.
	$mart_search_form = \StoreKit\Suggest::form(
		array(
			'id'           => $mart_search_id,
			'form_class'   => 'mart-search',
			'field_class'  => 'mart-search__field',
			'submit_class' => 'mart-search__submit',
			'placeholder'  => __( 'Search products', 'mart' ),
		)
	);
	echo $mart_search_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin.
	return;
}
?>
<form role="search" method="get" class="mart-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $mart_search_id ); ?>"><?php esc_html_e( 'Search', 'mart' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $mart_search_id ); ?>" class="mart-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'mart' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="mart-search__submit"><?php esc_html_e( 'Search', 'mart' ); ?></button>
</form>
