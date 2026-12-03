<?php
/**
 * Blog index (the page chosen as the posts page).
 *
 * @package Pure
 */

get_header();
?>
<main class="pure-container pure-page">
	<h1 class="pure-page__title"><?php echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Blog', 'pure' ) ); ?></h1>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();
