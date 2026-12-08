<?php
/**
 * Title: Site footer
 * Slug: frame/footer
 * Inserter: no
 * Description: Site name, short text and the copyright line.
 *
 * @package Frame
 */

?>
<!-- wp:group {"tagName":"footer","className":"frame-footer","backgroundColor":"soft","layout":{"type":"constrained","wideSize":"1200px"}} -->
<footer class="wp-block-group frame-footer has-soft-background-color has-background"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-title {"level":0,"className":"frame-footer__title"} /-->

<!-- wp:site-tagline {"className":"frame-footer__about"} /-->

<!-- wp:paragraph {"className":"frame-footer__bottom","fontSize":"small"} -->
<p class="frame-footer__bottom has-small-font-size">
<?php
/* translators: %s: year. */
printf( esc_html__( '© %s. All rights reserved.', 'frame' ), esc_html( wp_date( 'Y' ) ) );
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></footer>
<!-- /wp:group -->
