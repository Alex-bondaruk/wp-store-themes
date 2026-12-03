<?php
/**
 * Title: Home hero
 * Slug: volt/home-hero
 * Categories: volt-home
 * Keywords: hero, banner, intro
 * Description: Large intro with a headline, short text, two links and an image.
 *
 * @package Volt
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"volt-section volt-hero","backgroundColor":"base","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull volt-section volt-hero has-base-background-color has-background"><!-- wp:paragraph {"align":"center","textColor":"accent","className":"volt-eyebrow"} -->
<p class="has-text-align-center volt-eyebrow has-accent-color has-text-color"><?php esc_html_e( 'New collection', 'volt' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'Everything you need. Nothing you don\'t.', 'volt' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"large"} -->
<p class="has-text-align-center has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Well-made products with a calm, clear presentation. Free delivery and 30-day returns.', 'volt' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop now', 'volt' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Learn more', 'volt' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:image {"align":"wide","className":"volt-hero__image"} -->
<figure class="wp-block-image alignwide volt-hero__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->
