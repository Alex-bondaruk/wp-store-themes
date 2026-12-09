<?php
/**
 * Search form: used on the search page, the 404 page and in the header search panel.
 *
 * @package Folio
 */

// Every form needs its own field ID: the suggestion list refers to it.
static $folio_search_count = 0;
++$folio_search_count;
$folio_search_id = 1 === $folio_search_count ? 'folio-search-field' : 'folio-search-field-' . $folio_search_count;

if ( class_exists( '\StoreKit\Suggest' ) && current_theme_supports( 'storekit-search' ) ) {
	// The plugin prints the form with the suggestion list; the classes keep the theme's look.
	$folio_search_form = \StoreKit\Suggest::form(
		array(
			'id'           => $folio_search_id,
			'form_class'   => 'folio-search',
			'field_class'  => 'folio-search__field',
			'submit_class' => 'folio-search__submit',
			'placeholder'  => __( 'Search products', 'folio' ),
		)
	);
	echo $folio_search_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin.
	return;
}
?>
<form role="search" method="get" class="folio-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $folio_search_id ); ?>"><?php esc_html_e( 'Search', 'folio' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $folio_search_id ); ?>" class="folio-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'folio' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="folio-search__submit"><?php esc_html_e( 'Search', 'folio' ); ?></button>
</form>
