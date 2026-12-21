<?php
/**
 * Post card used in the blog index and archives.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

?>
<article <?php post_class( '{{p}}-post-card' ); ?>>
	<a class="{{p}}-post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) );
		} else {
			echo '<img src="' . esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ) . '" alt="" loading="lazy" width="800" height="450">';
		}
		?>
	</a>
	<p class="{{p}}-post-card__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
	<h2 class="{{p}}-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<p class="{{p}}-post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
</article>
