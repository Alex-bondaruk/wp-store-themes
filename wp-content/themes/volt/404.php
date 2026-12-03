<?php
/**
 * Not found page: a short message, search and a way back home.
 *
 * @package Volt
 */

get_header();
?>
<main class="volt-container volt-page volt-404">
	<p class="volt-404__code">404</p>
	<h1 class="volt-page__title"><?php esc_html_e( 'Page not found', 'volt' ); ?></h1>
	<p class="volt-page__lead"><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'volt' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'volt' ); ?></a></p>
</main>
<?php
get_footer();
