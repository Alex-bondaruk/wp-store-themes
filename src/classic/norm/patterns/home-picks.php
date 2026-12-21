<?php
/**
 * Title: Home product rows
 * Slug: {{p}}/home-picks
 * Categories: {{p}}-home
 * Keywords: products, popular, sale
 * Description: Two rows of products: the newest and the ones on sale. Change the number in the shortcode.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"{{p}}-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull {{p}}-section"><!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'Popular right now', '{{p}}' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[products limit="4" columns="4" orderby="date" order="DESC"]
<!-- /wp:shortcode -->

<!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'Low prices', '{{p}}' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[products limit="4" columns="4" on_sale="true"]
<!-- /wp:shortcode --></section>
<!-- /wp:group -->
