<?php
/**
 * Title: Home highlights
 * Slug: {{p}}/home-highlights
 * Categories: {{p}}-home
 * Keywords: highlights, tiles, benefits
 * Description: Two large tiles for brand promises or campaigns.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"{{p}}-section","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull {{p}}-section"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"{{p}}-tile","backgroundColor":"soft","textColor":"ink","layout":{"type":"constrained"}} -->
<div class="wp-block-group {{p}}-tile has-ink-color has-soft-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Made to last.', '{{p}}' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Five-year warranty on every product.', '{{p}}' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Read more', '{{p}}' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"{{p}}-tile","backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group {{p}}-tile has-base-color has-accent-background-color has-text-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Carbon neutral.', '{{p}}' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Shipping included, always.', '{{p}}' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Read more', '{{p}}' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
