<?php
/**
 * Generic page: the title and the editable content (company pages are built from patterns).
 *
 * {{generated}}
 *
 * @package {{P}}
 */

get_header();
?>
<main class="{{p}}-container {{p}}-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<h1 class="{{p}}-page__title"><?php the_title(); ?></h1>
			<div class="{{p}}-page__content entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
