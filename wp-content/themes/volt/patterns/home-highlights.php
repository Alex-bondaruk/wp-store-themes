<?php
/**
 * Title: Home highlights
 * Slug: volt/home-highlights
 * Categories: volt-home
 * Keywords: highlights, tiles, benefits
 * Description: Two large tiles for brand promises or campaigns.
 *
 * @package Volt
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"volt-section","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull volt-section"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"volt-tile","backgroundColor":"soft","textColor":"ink","layout":{"type":"constrained"}} -->
<div class="wp-block-group volt-tile has-ink-color has-soft-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Made to last.', 'volt' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Five-year warranty on every product.', 'volt' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Read more', 'volt' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"volt-tile","backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group volt-tile has-base-color has-accent-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Carbon neutral.', 'volt' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Shipping included, always.', 'volt' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Read more', 'volt' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
