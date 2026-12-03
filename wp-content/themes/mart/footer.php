<?php
/**
 * Site footer: about text, three menu columns, copyright.
 *
 * @package Mart
 */

?>
</div>
<footer class="mart-footer">
	<div class="mart-container">
		<div class="mart-footer__grid">
			<div>
				<p class="mart-footer__title"><?php bloginfo( 'name' ); ?></p>
				<p class="mart-footer__about"><?php echo esc_html( Mart\Theme\setting( 'footer_about', get_bloginfo( 'description' ) ) ); ?></p>
				<?php Mart\Theme\footer_contacts(); ?>
			</div>
			<?php Mart\Theme\footer_menus(); ?>
		</div>
		<p class="mart-footer__bottom">
			<?php
			/* translators: 1: year, 2: site name. */
			printf( esc_html__( '© %1$s %2$s', 'mart' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
			?>
		</p>
	</div>
</footer>
<?php
wp_footer();
?>
</body>
</html>
