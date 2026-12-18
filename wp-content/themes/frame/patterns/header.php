<?php
/**
 * Title: Site header
 * Slug: frame/header
 * Inserter: no
 * Description: Logo, main menu, the mini cart and a search row with product suggestions.
 *
 * @package Frame
 */

?>
<!-- wp:group {"tagName":"header","className":"frame-header","layout":{"type":"constrained","wideSize":"1200px"}} -->
<header class="wp-block-group frame-header"><!-- wp:group {"align":"wide","className":"frame-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide frame-header__inner is-vertically-aligned-center"><!-- wp:site-title {"level":0,"className":"frame-header__logo"} /-->

<!-- wp:navigation {"overlayMenu":"mobile","ariaLabel":"<?php echo esc_attr__( 'Main menu', 'frame' ); ?>","className":"frame-header__nav","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Shop', 'frame' ); ?>","url":"<?php echo esc_url( \Frame\Theme\shop_url() ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'About', 'frame' ); ?>","url":"/about/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Blog', 'frame' ); ?>","url":"/blog/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Contacts', 'frame' ); ?>","url":"/contacts/","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:woocommerce/mini-cart {"onCartClickBehaviour":"navigate_to_cart_page"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"frame-header__search","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide frame-header__search"></div>
<!-- /wp:group --></header>
<!-- /wp:group -->
