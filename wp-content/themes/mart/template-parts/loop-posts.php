<?php
/**
 * Grid of post cards with pagination, or an empty state.
 *
 * @package Mart
 */

if ( have_posts() ) :
	?>
	<div class="mart-post-grid">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/post-card' );
		endwhile;
		?>
	</div>
	<?php the_posts_pagination(); ?>
<?php else : ?>
	<p class="mart-empty"><?php esc_html_e( 'No posts yet.', 'mart' ); ?></p>
<?php endif; ?>
