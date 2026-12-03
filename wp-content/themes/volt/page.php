<?php
/**
 * Generic page: the title and the editable content (company pages are built from patterns).
 *
 * @package Volt
 */

get_header();
?>
<main class="volt-container volt-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<h1 class="volt-page__title"><?php the_title(); ?></h1>
			<div class="volt-page__content entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
