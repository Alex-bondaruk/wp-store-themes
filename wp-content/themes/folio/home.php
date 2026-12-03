<?php
/**
 * Blog index (the page chosen as the posts page).
 *
 * @package Folio
 */

get_header();
?>
<main class="folio-container folio-page">
	<h1 class="folio-page__title"><?php echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Blog', 'folio' ) ); ?></h1>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();
