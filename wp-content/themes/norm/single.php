<?php
/**
 * Single post: title, date, content and previous/next links.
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
		<article <?php post_class( 'norm-post' ); ?>>
			<header class="norm-post__header">
				<p class="norm-post-card__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
				<h1 class="norm-page__title"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="norm-post__image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="norm-post__content entry-content is-layout-constrained">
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
