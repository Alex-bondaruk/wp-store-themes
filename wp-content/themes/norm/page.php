<?php
/**
 * Generic page: the title and the editable content (company pages are built from patterns).
 *
 * @package Norm
 */

get_header();
?>
<main class="norm-container norm-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<h1 class="norm-page__title"><?php the_title(); ?></h1>
			<div class="norm-page__content entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
