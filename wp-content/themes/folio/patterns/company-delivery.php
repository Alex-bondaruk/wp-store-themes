<?php
/**
 * Title: Company: delivery and payment
 * Slug: folio/company-delivery
 * Categories: folio-company
 * Keywords: delivery, payment, shipping
 * Description: Delivery methods table, payment methods and notes.
 *
 * @package Folio
 */

?>
<!-- wp:group {"className":"folio-company","templateLock":"contentOnly"} -->
<div class="wp-block-group folio-company"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Choose the delivery and payment method that suits you best.', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Delivery', 'folio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Method', 'folio' ); ?></th><th><?php esc_html_e( 'Time', 'folio' ); ?></th><th><?php esc_html_e( 'Price', 'folio' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Courier', 'folio' ); ?></td><td><?php esc_html_e( '1-2 days', 'folio' ); ?></td><td><?php esc_html_e( 'From 80 UAH', 'folio' ); ?></td></tr><tr><td><?php esc_html_e( 'Pickup point', 'folio' ); ?></td><td><?php esc_html_e( '1-3 days', 'folio' ); ?></td><td><?php esc_html_e( 'From 50 UAH', 'folio' ); ?></td></tr><tr><td><?php esc_html_e( 'Store pickup', 'folio' ); ?></td><td><?php esc_html_e( 'Same day', 'folio' ); ?></td><td><?php esc_html_e( 'Free', 'folio' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Orders over 2000 UAH ship free. Delivery times are estimates and may vary in remote areas.', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Payment', 'folio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Pay by card online', 'folio' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cash on delivery', 'folio' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Bank transfer for companies', 'folio' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'All card payments are processed securely by our payment partner.', 'folio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
