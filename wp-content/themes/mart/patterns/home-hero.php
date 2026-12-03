<?php
/**
 * Title: Home hero
 * Slug: mart/home-hero
 * Categories: mart-home
 * Keywords: hero, banner, promo
 * Description: A large promo banner with two smaller promo cards beside it.
 *
 * @package Mart
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"mart-section mart-hero","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull mart-section mart-hero"><!-- wp:columns {"align":"wide","className":"mart-hero__grid"} -->
<div class="wp-block-columns alignwide mart-hero__grid"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"className":"mart-banner","backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group mart-banner has-base-color has-accent-background-color has-text-color has-background"><!-- wp:paragraph {"className":"mart-eyebrow"} -->
<p class="mart-eyebrow"><?php esc_html_e( 'Big sale', 'mart' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Everything you need, at the best price.', 'mart' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Thousands of products, free delivery and 30-day returns.', 'mart' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop now', 'mart' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"className":"mart-promo","layout":{"type":"constrained"}} -->
<div class="wp-block-group mart-promo"><!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'New arrivals', 'mart' ); ?></a></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Fresh products every week.', 'mart' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mart-promo","layout":{"type":"constrained"}} -->
<div class="wp-block-group mart-promo"><!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Gift ideas', 'mart' ); ?></a></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Something for everyone.', 'mart' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
