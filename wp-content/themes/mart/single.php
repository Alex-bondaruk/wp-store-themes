<?php
/**
 * Single post: title, date, content and previous/next links.
 *
 * @package Mart
 */

get_header();
?>
<main class="mart-container mart-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'mart-post' ); ?>>
			<header class="mart-post__header">
				<p class="mart-post-card__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
				<h1 class="mart-page__title"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="mart-post__image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="mart-post__content entry-content is-layout-constrained">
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
