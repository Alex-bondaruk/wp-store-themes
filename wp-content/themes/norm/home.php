<?php
/**
 * Blog index (the page chosen as the posts page).
 *
 * @package Norm
 */

get_header();
?>
<main class="norm-container norm-page">
	<h1 class="norm-page__title"><?php echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Blog', 'norm' ) ); ?></h1>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();
