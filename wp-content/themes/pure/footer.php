<?php
/**
 * Site footer.
 *
 * @package Pure
 */

?>
<footer class="pure-footer">
	<div class="pure-container">
		<p class="pure-footer__copy">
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
