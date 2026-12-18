<?php
/**
 * Title: Home hero
 * Slug: frame/home-hero
 * Categories: frame-home
 * Keywords: hero, banner, intro
 * Description: Large intro with a headline, short text, two links and an image.
 *
 * @package Frame
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"frame-section frame-hero","backgroundColor":"soft","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull frame-section frame-hero has-soft-background-color has-background"><!-- wp:paragraph {"align":"center","textColor":"sale","className":"frame-eyebrow"} -->
<p class="has-text-align-center frame-eyebrow has-sale-color has-text-color"><?php esc_html_e( 'New collection', 'frame' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'Everything you need. Nothing you don\'t.', 'frame' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"large"} -->
<p class="has-text-align-center has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Well-made products with a calm, clear presentation. Free delivery and 30-day returns.', 'frame' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( \Frame\Theme\shop_url() ); ?>"><?php esc_html_e( 'Shop now', 'frame' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Learn more', 'frame' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:image {"align":"wide","className":"frame-hero__image"} -->
<figure class="wp-block-image alignwide frame-hero__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->
