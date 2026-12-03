<?php
/**
 * Title: Company: delivery and payment
 * Slug: norm/company-delivery
 * Categories: norm-company
 * Keywords: delivery, payment, shipping
 * Description: Delivery methods table, payment methods and notes.
 *
 * @package Norm
 */

?>
<!-- wp:group {"className":"norm-company","templateLock":"contentOnly"} -->
<div class="wp-block-group norm-company"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Choose the delivery and payment method that suits you best.', 'norm' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Delivery', 'norm' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Method', 'norm' ); ?></th><th><?php esc_html_e( 'Time', 'norm' ); ?></th><th><?php esc_html_e( 'Price', 'norm' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Courier', 'norm' ); ?></td><td><?php esc_html_e( '1-2 days', 'norm' ); ?></td><td><?php esc_html_e( 'From 80 UAH', 'norm' ); ?></td></tr><tr><td><?php esc_html_e( 'Pickup point', 'norm' ); ?></td><td><?php esc_html_e( '1-3 days', 'norm' ); ?></td><td><?php esc_html_e( 'From 50 UAH', 'norm' ); ?></td></tr><tr><td><?php esc_html_e( 'Store pickup', 'norm' ); ?></td><td><?php esc_html_e( 'Same day', 'norm' ); ?></td><td><?php esc_html_e( 'Free', 'norm' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Orders over 2000 UAH ship free. Delivery times are estimates and may vary in remote areas.', 'norm' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Payment', 'norm' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Pay by card online', 'norm' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cash on delivery', 'norm' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Bank transfer for companies', 'norm' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'All card payments are processed securely by our payment partner.', 'norm' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
