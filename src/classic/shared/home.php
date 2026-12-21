<?php
/**
 * Blog index (the page chosen as the posts page).
 *
 * {{generated}}
 *
 * @package {{P}}
 */

get_header();
?>
<main class="{{p}}-container {{p}}-page">
	<h1 class="{{p}}-page__title"><?php echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Blog', '{{p}}' ) ); ?></h1>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();
