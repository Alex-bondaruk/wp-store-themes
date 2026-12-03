<?php
/**
 * Not found page: a short message, search and a way back home.
 *
 * @package Mart
 */

get_header();
?>
<main class="mart-container mart-page mart-404">
	<p class="mart-404__code">404</p>
	<h1 class="mart-page__title"><?php esc_html_e( 'Page not found', 'mart' ); ?></h1>
	<p class="mart-page__lead"><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'mart' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'mart' ); ?></a></p>
</main>
<?php
get_footer();
