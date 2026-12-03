<?php
/**
 * Site footer: about text, three menu columns, copyright.
 *
 * @package Norm
 */

?>
</div>
<footer class="norm-footer">
	<div class="norm-container">
		<div class="norm-footer__grid">
			<div>
				<p class="norm-footer__title"><?php bloginfo( 'name' ); ?></p>
				<p class="norm-footer__about"><?php echo esc_html( Norm\Theme\setting( 'footer_about', get_bloginfo( 'description' ) ) ); ?></p>
				<?php Norm\Theme\footer_contacts(); ?>
			</div>
			<?php Norm\Theme\footer_menus(); ?>
		</div>
		<p class="norm-footer__bottom">
			<?php
			/* translators: 1: year, 2: site name. */
			printf( esc_html__( '© %1$s %2$s', 'norm' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
			?>
		</p>
	</div>
</footer>
<?php
wp_footer();
?>
</body>
</html>
