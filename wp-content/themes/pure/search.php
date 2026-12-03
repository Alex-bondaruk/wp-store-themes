<?php
/**
 * Search results: a search form and the list of matches (products use the shop grid).
 *
 * @package Pure
 */

get_header();
?>
<main class="pure-container pure-shop">
	<h1 class="page-title">
		<?php
		/* translators: %s: search query. */
		printf( esc_html__( 'Search results for: %s', 'pure' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
		?>
	</h1>
	<?php get_search_form(); ?>

	<?php if ( have_posts() ) : ?>
		<ul class="pure-results">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
			<?php endwhile; ?>
		</ul>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="pure-empty"><?php esc_html_e( 'Nothing found. Try a different search.', 'pure' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
