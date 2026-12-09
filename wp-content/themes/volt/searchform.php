<?php
/**
 * Search form: used on the search page, the 404 page and in the header search panel.
 *
 * @package Volt
 */

// Every form needs its own field ID: the suggestion list refers to it.
static $volt_search_count = 0;
++$volt_search_count;
$volt_search_id = 1 === $volt_search_count ? 'volt-search-field' : 'volt-search-field-' . $volt_search_count;

if ( class_exists( '\StoreKit\Suggest' ) && current_theme_supports( 'storekit-search' ) ) {
	// The plugin prints the form with the suggestion list; the classes keep the theme's look.
	$volt_search_form = \StoreKit\Suggest::form(
		array(
			'id'           => $volt_search_id,
			'form_class'   => 'volt-search',
			'field_class'  => 'volt-search__field',
			'submit_class' => 'volt-search__submit',
			'placeholder'  => __( 'Search products', 'volt' ),
		)
	);
	echo $volt_search_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin.
	return;
}
?>
<form role="search" method="get" class="volt-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $volt_search_id ); ?>"><?php esc_html_e( 'Search', 'volt' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $volt_search_id ); ?>" class="volt-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'volt' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="volt-search__submit"><?php esc_html_e( 'Search', 'volt' ); ?></button>
</form>
