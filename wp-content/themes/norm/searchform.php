<?php
/**
 * Search form: used in the header, on the search page and on the 404 page.
 *
 * @package Norm
 */

// Every form needs its own field ID: the suggestion list refers to it.
static $norm_search_count = 0;
++$norm_search_count;
$norm_search_id = 1 === $norm_search_count ? 'norm-search-field' : 'norm-search-field-' . $norm_search_count;

if ( class_exists( '\StoreKit\Suggest' ) && current_theme_supports( 'storekit-search' ) ) {
	// The plugin prints the form with the suggestion list; the classes keep the theme's look.
	$norm_search_form = \StoreKit\Suggest::form(
		array(
			'id'           => $norm_search_id,
			'form_class'   => 'norm-search',
			'field_class'  => 'norm-search__field',
			'submit_class' => 'norm-search__submit',
			'placeholder'  => __( 'Search products', 'norm' ),
		)
	);
	echo $norm_search_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin.
	return;
}
?>
<form role="search" method="get" class="norm-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $norm_search_id ); ?>"><?php esc_html_e( 'Search', 'norm' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $norm_search_id ); ?>" class="norm-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'norm' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="norm-search__submit"><?php esc_html_e( 'Search', 'norm' ); ?></button>
</form>
