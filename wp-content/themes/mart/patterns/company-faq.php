<?php
/**
 * Title: Company: FAQ
 * Slug: mart/company-faq
 * Categories: mart-company
 * Keywords: faq, questions, help
 * Description: Frequently asked questions as expandable items. Managers can add or remove questions.
 *
 * @package Mart
 */

?>
<!-- wp:group {"className":"mart-company"} -->
<div class="wp-block-group mart-company"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Quick answers to common questions.', 'mart' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How long does delivery take?', 'mart' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Most orders arrive within 1-3 working days after dispatch.', 'mart' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can I change or cancel my order?', 'mart' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes, contact us before the order is dispatched and we will update it.', 'mart' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Which payment methods do you accept?', 'mart' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cards, cash on delivery and bank transfer for companies.', 'mart' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How do I return a product?', 'mart' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Follow the steps on the returns page; the refund arrives within 5 working days.', 'mart' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Is there a warranty?', 'mart' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. Warranty terms are listed on each product page.', 'mart' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->
