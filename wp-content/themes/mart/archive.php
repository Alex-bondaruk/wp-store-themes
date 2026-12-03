<?php
/**
 * Archives: category, tag, author and date listings.
 *
 * @package Mart
 */

get_header();
?>
<main class="mart-container mart-page">
	<h1 class="mart-page__title"><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<div class="mart-page__lead">', '</div>' ); ?>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();
