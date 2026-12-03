<?php
/**
 * Generic page: the title and the editable content (company pages are built from patterns).
 *
 * @package Folio
 */

get_header();
?>
<main class="folio-container folio-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<h1 class="folio-page__title"><?php the_title(); ?></h1>
			<div class="folio-page__content entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
