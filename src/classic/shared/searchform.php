<?php
/**
 * Search form: used on the search page, the 404 page and in the header search panel.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

// Every form needs its own field ID: the suggestion list refers to it.
static ${{p}}_search_count = 0;
++${{p}}_search_count;
${{p}}_search_id = 1 === ${{p}}_search_count ? '{{p}}-search-field' : '{{p}}-search-field-' . ${{p}}_search_count;

if ( class_exists( '\StoreKit\Suggest' ) && current_theme_supports( 'storekit-search' ) ) {
	// The plugin prints the form with the suggestion list; the classes keep the theme's look.
	${{p}}_search_form = \StoreKit\Suggest::form(
		array(
			'id'           => ${{p}}_search_id,
			'form_class'   => '{{p}}-search',
			'field_class'  => '{{p}}-search__field',
			'submit_class' => '{{p}}-search__submit',
			'placeholder'  => __( 'Search products', '{{p}}' ),
		)
	);
	echo ${{p}}_search_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the plugin.
	return;
}
?>
<form role="search" method="get" class="{{p}}-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( ${{p}}_search_id ); ?>"><?php esc_html_e( 'Search', '{{p}}' ); ?></label>
	<input type="search" id="<?php echo esc_attr( ${{p}}_search_id ); ?>" class="{{p}}-search__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products', '{{p}}' ); ?>">
	<?php if ( function_exists( 'WC' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="{{p}}-search__submit"><?php esc_html_e( 'Search', '{{p}}' ); ?></button>
</form>
