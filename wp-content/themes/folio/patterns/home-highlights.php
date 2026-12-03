<?php
/**
 * Title: Home highlights
 * Slug: folio/home-highlights
 * Categories: folio-home
 * Keywords: highlights, tiles, benefits
 * Description: Two large tiles for brand promises or campaigns.
 *
 * @package Folio
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"folio-section","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull folio-section"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"folio-tile","backgroundColor":"soft","textColor":"ink","layout":{"type":"constrained"}} -->
<div class="wp-block-group folio-tile has-ink-color has-soft-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Made to last.', 'folio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Five-year warranty on every product.', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Read more', 'folio' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"folio-tile","backgroundColor":"ink","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group folio-tile has-base-color has-ink-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Carbon neutral.', 'folio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Shipping included, always.', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Read more', 'folio' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
