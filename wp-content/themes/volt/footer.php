<?php
/**
 * Site footer: about text, three menu columns, copyright.
 *
 * @package Volt
 */

?>
</div>
<footer class="volt-footer">
	<div class="volt-container">
		<div class="volt-footer__grid">
			<div>
				<p class="volt-footer__title"><?php bloginfo( 'name' ); ?></p>
				<p class="volt-footer__about"><?php echo esc_html( Volt\Theme\setting( 'footer_about', get_bloginfo( 'description' ) ) ); ?></p>
				<?php Volt\Theme\footer_contacts(); ?>
			</div>
			<?php Volt\Theme\footer_menus(); ?>
		</div>
		<p class="volt-footer__bottom">
			<?php
			/* translators: 1: year, 2: site name. */
			printf( esc_html__( '© %1$s %2$s', 'volt' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
			?>
		</p>
	</div>
</footer>
<?php
wp_footer();
?>
</body>
</html>
