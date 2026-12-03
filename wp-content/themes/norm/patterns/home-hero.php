<?php
/**
 * Title: Home mosaic
 * Slug: norm/home-hero
 * Categories: norm-home
 * Keywords: hero, mosaic, tiles, categories
 * Description: One large and four small tiles that link to categories or campaigns.
 *
 * @package Norm
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"norm-section norm-hero","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull norm-section norm-hero"><!-- wp:group {"align":"wide","className":"norm-mosaic","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide norm-mosaic"><!-- wp:group {"className":"norm-tile norm-tile--big","layout":{"type":"default"}} -->
<div class="wp-block-group norm-tile norm-tile--big"><!-- wp:paragraph {"className":"norm-tile__tag"} -->
<p class="norm-tile__tag"><?php esc_html_e( 'New season', 'norm' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"x-large"} -->
<h1 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Everything for your home', 'norm' ); ?></a></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"norm-tile ","layout":{"type":"default"}} -->
<div class="wp-block-group norm-tile "><!-- wp:paragraph {"className":"norm-tile__tag"} -->
<p class="norm-tile__tag"><?php esc_html_e( 'Up to 30% off', 'norm' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Kitchen', 'norm' ); ?></a></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"norm-tile ","layout":{"type":"default"}} -->
<div class="wp-block-group norm-tile "><!-- wp:paragraph {"className":"norm-tile__tag"} -->
<p class="norm-tile__tag"><?php esc_html_e( 'New arrivals', 'norm' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Living room', 'norm' ); ?></a></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"norm-tile ","layout":{"type":"default"}} -->
<div class="wp-block-group norm-tile "><!-- wp:paragraph {"className":"norm-tile__tag"} -->
<p class="norm-tile__tag"><?php esc_html_e( 'Bestsellers', 'norm' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Bedroom', 'norm' ); ?></a></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"norm-tile ","layout":{"type":"default"}} -->
<div class="wp-block-group norm-tile "><!-- wp:paragraph {"className":"norm-tile__tag"} -->
<p class="norm-tile__tag"><?php esc_html_e( 'Ideas for everyone', 'norm' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Gifts', 'norm' ); ?></a></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
