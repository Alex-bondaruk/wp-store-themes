<?php
/**
 * Archives: category, tag, author and date listings.
 *
 * @package Norm
 */

get_header();
?>
<main class="norm-container norm-page">
	<h1 class="norm-page__title"><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<div class="norm-page__lead">', '</div>' ); ?>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();
