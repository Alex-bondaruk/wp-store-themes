<?php
/**
 * Search form: used on the search page, the 404 page and in the header search panel.
 *
 * @package Pure
 */

// Every form needs its own field ID: the suggestion list refers to it.
static $pure_search_count = 0;
++$pure_search_count;
$pure_search_id = 1 === $pure_search_count ? 'pure-search-field' : 'pure-search-field-' . $pure_search_count;

if ( class_exists( '\StoreKit\Suggest' ) && current_theme_supports( 'storekit-search' ) ) {
	// The plugin prints the form with the suggestion list; the classes keep the theme's look.
	$pure_search_form = \StoreKit\Suggest::form(
		array(
			'id'           => $pure_search_id,
			'form_class'   => 'pure-search',
			'field_class'  => 'pure-search__field',
			'submit_class' => 'pure-search__submit',
			'placeholder'  => __( 'Search products', 'pure' ),
		)
	);
	echo $pure_search_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin.
	return;
}
?>
<form role="search" method="get" class="pure-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $pure_search_id ); ?>"><?php esc_html_e( 'Search', 'pure' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $pure_search_id ); ?>" class="pure-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', 'pure' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="pure-search__submit"><?php esc_html_e( 'Search', 'pure' ); ?></button>
</form>
