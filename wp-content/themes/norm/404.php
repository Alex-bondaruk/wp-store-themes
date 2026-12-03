<?php
/**
 * Not found page: a short message, search and a way back home.
 *
 * @package Norm
 */

get_header();
?>
<main class="norm-container norm-page norm-404">
	<p class="norm-404__code">404</p>
	<h1 class="norm-page__title"><?php esc_html_e( 'Page not found', 'norm' ); ?></h1>
	<p class="norm-page__lead"><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'norm' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'norm' ); ?></a></p>
</main>
<?php
get_footer();
