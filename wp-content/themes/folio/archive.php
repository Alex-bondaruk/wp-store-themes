<?php
/**
 * Archives: category, tag, author and date listings.
 *
 * @package Folio
 */

get_header();
?>
<main class="folio-container folio-page">
	<h1 class="folio-page__title"><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<div class="folio-page__lead">', '</div>' ); ?>
	<?php get_template_part( 'template-parts/loop', 'posts' ); ?>
</main>
<?php
get_footer();
