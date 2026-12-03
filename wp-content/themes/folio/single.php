<?php
/**
 * Single post: title, date, content and previous/next links.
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
		<article <?php post_class( 'folio-post' ); ?>>
			<header class="folio-post__header">
				<p class="folio-post-card__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
				<h1 class="folio-page__title"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="folio-post__image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="folio-post__content entry-content is-layout-constrained">
				<?php the_content(); ?>
			</div>
		</article>
		<?php the_post_navigation(); ?>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
