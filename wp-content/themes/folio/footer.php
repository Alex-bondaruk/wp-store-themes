<?php
/**
 * Site footer: about text, three menu columns, copyright.
 *
 * @package Folio
 */

?>
</div>
<footer class="folio-footer">
	<div class="folio-container">
		<div class="folio-footer__grid">
			<div>
				<p class="folio-footer__title"><?php bloginfo( 'name' ); ?></p>
				<p class="folio-footer__about"><?php echo esc_html( Folio\Theme\setting( 'footer_about', get_bloginfo( 'description' ) ) ); ?></p>
				<?php Folio\Theme\footer_contacts(); ?>
			</div>
			<?php Folio\Theme\footer_menus(); ?>
		</div>
		<p class="folio-footer__bottom">
			<?php
			/* translators: 1: year, 2: site name. */
			printf( esc_html__( '© %1$s %2$s', 'folio' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
			?>
		</p>
	</div>
</footer>
<?php
wp_footer();
?>
</body>
</html>
