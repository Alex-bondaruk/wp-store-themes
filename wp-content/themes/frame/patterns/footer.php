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
<div class="wp-block-group alignwide"><!-- wp:columns {"align":"wide","className":"frame-footer__grid"} -->
<div class="wp-block-columns alignwide frame-footer__grid"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:site-title {"level":0,"className":"frame-footer__title"} /-->

<!-- wp:site-tagline {"className":"frame-footer__about"} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"small"} -->
<h3 class="wp-block-heading has-small-font-size"><?php esc_html_e( 'Shop', 'frame' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php echo esc_attr__( 'Shop', 'frame' ); ?>","className":"frame-footer__menu","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'All products', 'frame' ); ?>","url":"<?php echo esc_url( \Frame\Theme\shop_url() ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Cart', 'frame' ); ?>","url":"/cart/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'My account', 'frame' ); ?>","url":"/my-account/","kind":"custom"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"small"} -->
<h3 class="wp-block-heading has-small-font-size"><?php esc_html_e( 'Company', 'frame' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php echo esc_attr__( 'Company', 'frame' ); ?>","className":"frame-footer__menu","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'About us', 'frame' ); ?>","url":"/about/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Contacts', 'frame' ); ?>","url":"/contacts/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Blog', 'frame' ); ?>","url":"/blog/","kind":"custom"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"small"} -->
<h3 class="wp-block-heading has-small-font-size"><?php esc_html_e( 'Help', 'frame' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php echo esc_attr__( 'Help', 'frame' ); ?>","className":"frame-footer__menu","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Delivery and payment', 'frame' ); ?>","url":"/delivery/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Returns', 'frame' ); ?>","url":"/returns/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'FAQ', 'frame' ); ?>","url":"/faq/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Privacy policy', 'frame' ); ?>","url":"/privacy/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Terms and conditions', 'frame' ); ?>","url":"/terms/","kind":"custom"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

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
