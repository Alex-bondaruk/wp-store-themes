<?php
/**
 * Title: Company: delivery and payment
 * Slug: pure/company-delivery
 * Categories: pure-company
 * Keywords: delivery, payment, shipping
 * Description: Delivery methods table, payment methods and notes.
 *
 * @package Pure
 */

?>
<!-- wp:group {"className":"pure-company","templateLock":"contentOnly"} -->
<div class="wp-block-group pure-company"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Choose the delivery and payment method that suits you best.', 'pure' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Delivery', 'pure' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Method', 'pure' ); ?></th><th><?php esc_html_e( 'Time', 'pure' ); ?></th><th><?php esc_html_e( 'Price', 'pure' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Courier', 'pure' ); ?></td><td><?php esc_html_e( '1-2 days', 'pure' ); ?></td><td><?php esc_html_e( 'From 80 UAH', 'pure' ); ?></td></tr><tr><td><?php esc_html_e( 'Pickup point', 'pure' ); ?></td><td><?php esc_html_e( '1-3 days', 'pure' ); ?></td><td><?php esc_html_e( 'From 50 UAH', 'pure' ); ?></td></tr><tr><td><?php esc_html_e( 'Store pickup', 'pure' ); ?></td><td><?php esc_html_e( 'Same day', 'pure' ); ?></td><td><?php esc_html_e( 'Free', 'pure' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Orders over 2000 UAH ship free. Delivery times are estimates and may vary in remote areas.', 'pure' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Payment', 'pure' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Pay by card online', 'pure' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cash on delivery', 'pure' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Bank transfer for companies', 'pure' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'All card payments are processed securely by our payment partner.', 'pure' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
