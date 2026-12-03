<?php
/**
 * Title: Company: delivery and payment
 * Slug: volt/company-delivery
 * Categories: volt-company
 * Keywords: delivery, payment, shipping
 * Description: Delivery methods table, payment methods and notes.
 *
 * @package Volt
 */

?>
<!-- wp:group {"className":"volt-company","templateLock":"contentOnly"} -->
<div class="wp-block-group volt-company"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Choose the delivery and payment method that suits you best.', 'volt' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Delivery', 'volt' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Method', 'volt' ); ?></th><th><?php esc_html_e( 'Time', 'volt' ); ?></th><th><?php esc_html_e( 'Price', 'volt' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Courier', 'volt' ); ?></td><td><?php esc_html_e( '1-2 days', 'volt' ); ?></td><td><?php esc_html_e( 'From 80 UAH', 'volt' ); ?></td></tr><tr><td><?php esc_html_e( 'Pickup point', 'volt' ); ?></td><td><?php esc_html_e( '1-3 days', 'volt' ); ?></td><td><?php esc_html_e( 'From 50 UAH', 'volt' ); ?></td></tr><tr><td><?php esc_html_e( 'Store pickup', 'volt' ); ?></td><td><?php esc_html_e( 'Same day', 'volt' ); ?></td><td><?php esc_html_e( 'Free', 'volt' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Orders over 2000 UAH ship free. Delivery times are estimates and may vary in remote areas.', 'volt' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Payment', 'volt' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Pay by card online', 'volt' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cash on delivery', 'volt' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Bank transfer for companies', 'volt' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'All card payments are processed securely by our payment partner.', 'volt' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
