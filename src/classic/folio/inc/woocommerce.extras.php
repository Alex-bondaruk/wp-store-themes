/**
 * Uses the theme's warm placeholder instead of WooCommerce's grey one.
 *
 * @return string Placeholder image URL.
 */
function placeholder_image(): string {
	return get_theme_file_uri( 'assets/images/placeholder.svg' );
}
add_filter( 'woocommerce_placeholder_img_src', __NAMESPACE__ . '\\placeholder_image' );
