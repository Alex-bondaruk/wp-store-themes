<?php
/**
 * Title: Home hero
 * Slug: folio/home-hero
 * Categories: folio-home
 * Keywords: hero, banner, intro
 * Description: Large intro with a headline, short text, two links and an image.
 *
 * @package Folio
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"folio-section folio-hero","backgroundColor":"soft","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull folio-section folio-hero has-soft-background-color has-background"><!-- wp:paragraph {"align":"center","textColor":"sale","className":"folio-eyebrow"} -->
<p class="has-text-align-center folio-eyebrow has-sale-color has-text-color"><?php esc_html_e( 'New collection', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'Everything you need. Nothing you don\'t.', 'folio' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"large"} -->
<p class="has-text-align-center has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Well-made products with a calm, clear presentation. Free delivery and 30-day returns.', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop now', 'folio' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Learn more', 'folio' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:image {"align":"wide","className":"folio-hero__image"} -->
<figure class="wp-block-image alignwide folio-hero__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->
