<?php
/**
 * Site footer: about text, three menu columns, copyright.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

?>
</div>
<footer class="{{p}}-footer">
	<div class="{{p}}-container">
		<div class="{{p}}-footer__grid">
			<div>
				<p class="{{p}}-footer__title"><?php bloginfo( 'name' ); ?></p>
				<p class="{{p}}-footer__about"><?php echo esc_html( {{P}}\Theme\setting( 'footer_about', get_bloginfo( 'description' ) ) ); ?></p>
				<?php {{P}}\Theme\footer_contacts(); ?>
			</div>
			<?php {{P}}\Theme\footer_menus(); ?>
		</div>
		<p class="{{p}}-footer__bottom">
			<?php
			/* translators: 1: year, 2: site name. */
			printf( esc_html__( '© %1$s %2$s', '{{p}}' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
			?>
		</p>
	</div>
</footer>
<?php
wp_footer();
?>
</body>
</html>
