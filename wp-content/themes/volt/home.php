<?php
/**
 * Blog index (the page chosen as the posts page).
 *
 * @package Volt
 */

get_header();
?>
<main class="volt-container volt-page">
	<h1 class="volt-page__title"><?php echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Blog', 'volt' ) ); ?></h1>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();
