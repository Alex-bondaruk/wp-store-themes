<?php
/**
 * Title: Company: delivery and payment
 * Slug: frame/company-delivery
 * Categories: frame-company
 * Keywords: delivery, payment, shipping
 * Description: Delivery methods table, payment methods and notes.
 *
 * @package Frame
 */

?>
<!-- wp:group {"className":"frame-company","templateLock":"contentOnly"} -->
<div class="wp-block-group frame-company"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Choose the delivery and payment method that suits you best.', 'frame' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Delivery', 'frame' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Method', 'frame' ); ?></th><th><?php esc_html_e( 'Time', 'frame' ); ?></th><th><?php esc_html_e( 'Price', 'frame' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Courier', 'frame' ); ?></td><td><?php esc_html_e( '1-2 days', 'frame' ); ?></td><td><?php esc_html_e( 'From 80 UAH', 'frame' ); ?></td></tr><tr><td><?php esc_html_e( 'Pickup point', 'frame' ); ?></td><td><?php esc_html_e( '1-3 days', 'frame' ); ?></td><td><?php esc_html_e( 'From 50 UAH', 'frame' ); ?></td></tr><tr><td><?php esc_html_e( 'Store pickup', 'frame' ); ?></td><td><?php esc_html_e( 'Same day', 'frame' ); ?></td><td><?php esc_html_e( 'Free', 'frame' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Orders over 2000 UAH ship free. Delivery times are estimates and may vary in remote areas.', 'frame' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Payment', 'frame' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Pay by card online', 'frame' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cash on delivery', 'frame' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Bank transfer for companies', 'frame' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'All card payments are processed securely by our payment partner.', 'frame' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
