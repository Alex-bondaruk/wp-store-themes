<?php
/**
 * Title: Home picks
 * Slug: frame/home-picks
 * Categories: frame-home
 * Keywords: products, collection, cards
 * Description: A heading and three product or collection cards.
 *
 * @package Frame
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"frame-section","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull frame-section"><!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'Take your pick.', 'frame' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"frame-card","backgroundColor":"soft","layout":{"type":"constrained"}} -->
<div class="wp-block-group frame-card has-soft-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( \Frame\Theme\shop_url() ); ?>"><?php esc_html_e( 'Series One', 'frame' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'From $199', 'frame' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"frame-card","backgroundColor":"soft","layout":{"type":"constrained"}} -->
<div class="wp-block-group frame-card has-soft-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( \Frame\Theme\shop_url() ); ?>"><?php esc_html_e( 'Series Air', 'frame' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'From $149', 'frame' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"frame-card","backgroundColor":"soft","layout":{"type":"constrained"}} -->
<div class="wp-block-group frame-card has-soft-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( \Frame\Theme\shop_url() ); ?>"><?php esc_html_e( 'Series Pro', 'frame' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'From $349', 'frame' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
