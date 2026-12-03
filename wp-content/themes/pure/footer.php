<?php
/**
 * Site footer: about text, three menu columns, copyright.
 *
 * @package Pure
 */

?>
</div>
<footer class="pure-footer">
	<div class="pure-container">
		<div class="pure-footer__grid">
			<div>
				<p class="pure-footer__title"><?php bloginfo( 'name' ); ?></p>
				<p class="pure-footer__about"><?php bloginfo( 'description' ); ?></p>
			</div>
			<?php Pure\Theme\footer_menus(); ?>
		</div>
		<p class="pure-footer__bottom">
			<?php
			/* translators: 1: year, 2: site name. */
			printf( esc_html__( '© %1$s %2$s', 'pure' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
			?>
		</p>
	</div>
</footer>
<?php
wp_footer();
?>
</body>
</html>
