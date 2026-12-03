<?php
/**
 * Title: Company: delivery and payment
 * Slug: mart/company-delivery
 * Categories: mart-company
 * Keywords: delivery, payment, shipping
 * Description: Delivery methods table, payment methods and notes.
 *
 * @package Mart
 */

?>
<!-- wp:group {"className":"mart-company","templateLock":"contentOnly"} -->
<div class="wp-block-group mart-company"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Choose the delivery and payment method that suits you best.', 'mart' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Delivery', 'mart' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Method', 'mart' ); ?></th><th><?php esc_html_e( 'Time', 'mart' ); ?></th><th><?php esc_html_e( 'Price', 'mart' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Courier', 'mart' ); ?></td><td><?php esc_html_e( '1-2 days', 'mart' ); ?></td><td><?php esc_html_e( 'From 80 UAH', 'mart' ); ?></td></tr><tr><td><?php esc_html_e( 'Pickup point', 'mart' ); ?></td><td><?php esc_html_e( '1-3 days', 'mart' ); ?></td><td><?php esc_html_e( 'From 50 UAH', 'mart' ); ?></td></tr><tr><td><?php esc_html_e( 'Store pickup', 'mart' ); ?></td><td><?php esc_html_e( 'Same day', 'mart' ); ?></td><td><?php esc_html_e( 'Free', 'mart' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Orders over 2000 UAH ship free. Delivery times are estimates and may vary in remote areas.', 'mart' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Payment', 'mart' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Pay by card online', 'mart' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cash on delivery', 'mart' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Bank transfer for companies', 'mart' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'All card payments are processed securely by our payment partner.', 'mart' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
