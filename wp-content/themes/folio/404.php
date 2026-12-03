<?php
/**
 * Not found page: a short message, search and a way back home.
 *
 * @package Folio
 */

get_header();
?>
<main class="folio-container folio-page folio-404">
	<p class="folio-404__code">404</p>
	<h1 class="folio-page__title"><?php esc_html_e( 'Page not found', 'folio' ); ?></h1>
	<p class="folio-page__lead"><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'folio' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'folio' ); ?></a></p>
</main>
<?php
get_footer();
