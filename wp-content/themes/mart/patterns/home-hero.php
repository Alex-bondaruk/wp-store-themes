<?php
/**
 * Title: Home hero
 * Slug: mart/home-hero
 * Categories: mart-home
 * Keywords: hero, banner, intro
 * Description: Large intro with a headline, short text, two links and an image.
 *
 * @package Mart
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"mart-section mart-hero","backgroundColor":"soft","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull mart-section mart-hero has-soft-background-color has-background"><!-- wp:paragraph {"align":"center","textColor":"sale","className":"mart-eyebrow"} -->
<p class="has-text-align-center mart-eyebrow has-sale-color has-text-color"><?php esc_html_e( 'New collection', 'mart' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'Everything you need. Nothing you don\'t.', 'mart' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"large"} -->
<p class="has-text-align-center has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Well-made products with a calm, clear presentation. Free delivery and 30-day returns.', 'mart' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop now', 'mart' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Learn more', 'mart' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:image {"align":"wide","className":"mart-hero__image"} -->
<figure class="wp-block-image alignwide mart-hero__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->
