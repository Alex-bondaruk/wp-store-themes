<?php
/**
 * Title: Home highlights
 * Slug: norm/home-highlights
 * Categories: norm-home
 * Keywords: highlights, tiles, benefits
 * Description: Two large tiles for brand promises or campaigns.
 *
 * @package Norm
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"norm-section","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull norm-section"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"norm-tile","backgroundColor":"soft","textColor":"ink","layout":{"type":"constrained"}} -->
<div class="wp-block-group norm-tile has-ink-color has-soft-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Made to last.', 'norm' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Five-year warranty on every product.', 'norm' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Read more', 'norm' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"norm-tile","backgroundColor":"ink","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group norm-tile has-base-color has-ink-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Carbon neutral.', 'norm' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Shipping included, always.', 'norm' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Read more', 'norm' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
