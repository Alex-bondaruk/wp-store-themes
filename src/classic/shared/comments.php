<?php
/**
 * Comments: heading, list, navigation and the reply form.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="storekit-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="storekit-comments__title">
			<?php
			// Core string: the "Comments" heading is already translated by WordPress.
			echo esc_html( __( 'Comments' ) ); // phpcs:ignore WordPress.WP.I18n.MissingArgDomain
			?>
			<span class="storekit-comments__count"><?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?></span>
		</h2>
		<ol class="storekit-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
