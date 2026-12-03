<?php
/**
 * Title: Home product rows
 * Slug: mart/home-picks
 * Categories: mart-home
 * Keywords: products, popular, sale
 * Description: Two rows of products: the newest and the ones on sale. Change the number in the shortcode.
 *
 * @package Mart
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"mart-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull mart-section"><!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'New products', 'mart' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[products limit="5" columns="5" orderby="date" order="DESC"]
<!-- /wp:shortcode -->

<!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'On sale', 'mart' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[products limit="5" columns="5" on_sale="true"]
<!-- /wp:shortcode --></section>
<!-- /wp:group -->
