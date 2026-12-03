<?php
/**
 * Title: Home highlights
 * Slug: pure/home-highlights
 * Categories: pure-home
 * Keywords: highlights, tiles, benefits
 * Description: Two large tiles for brand promises or campaigns.
 *
 * @package Pure
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"pure-section","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull pure-section"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"pure-tile","backgroundColor":"soft","textColor":"ink","layout":{"type":"constrained"}} -->
<div class="wp-block-group pure-tile has-ink-color has-soft-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Made to last.', 'pure' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Five-year warranty on every product.', 'pure' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Read more', 'pure' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"pure-tile","backgroundColor":"ink","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group pure-tile has-base-color has-ink-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Carbon neutral.', 'pure' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Shipping included, always.', 'pure' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Read more', 'pure' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
