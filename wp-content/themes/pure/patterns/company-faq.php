<?php
/**
 * Title: Company: FAQ
 * Slug: pure/company-faq
 * Categories: pure-company
 * Keywords: faq, questions, help
 * Description: Frequently asked questions as expandable items. Managers can add or remove questions.
 *
 * @package Pure
 */

?>
<!-- wp:group {"className":"pure-company"} -->
<div class="wp-block-group pure-company"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Quick answers to common questions.', 'pure' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How long does delivery take?', 'pure' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Most orders arrive within 1-3 working days after dispatch.', 'pure' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can I change or cancel my order?', 'pure' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes, contact us before the order is dispatched and we will update it.', 'pure' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Which payment methods do you accept?', 'pure' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cards, cash on delivery and bank transfer for companies.', 'pure' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How do I return a product?', 'pure' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Follow the steps on the returns page; the refund arrives within 5 working days.', 'pure' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Is there a warranty?', 'pure' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. Warranty terms are listed on each product page.', 'pure' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->
