<?php
/**
 * Not found page: a short message, search and a way back home.
 *
 * @package Pure
 */

get_header();
?>
<main class="pure-container pure-page pure-404">
	<p class="pure-404__code">404</p>
	<h1 class="pure-page__title"><?php esc_html_e( 'Page not found', 'pure' ); ?></h1>
	<p class="pure-page__lead"><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'pure' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'pure' ); ?></a></p>
</main>
<?php
get_footer();
