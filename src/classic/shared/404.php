<?php
/**
 * Not found page: a short message, search and a way back home.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

get_header();
?>
<main class="{{p}}-container {{p}}-page {{p}}-404">
	<p class="{{p}}-404__code">404</p>
	<h1 class="{{p}}-page__title"><?php esc_html_e( 'Page not found', '{{p}}' ); ?></h1>
	<p class="{{p}}-page__lead"><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', '{{p}}' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', '{{p}}' ); ?></a></p>
</main>
<?php
get_footer();
