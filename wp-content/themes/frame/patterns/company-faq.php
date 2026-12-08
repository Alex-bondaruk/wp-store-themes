<?php
/**
 * Title: Company: FAQ
 * Slug: frame/company-faq
 * Categories: frame-company
 * Keywords: faq, questions, help
 * Description: Frequently asked questions as expandable items. Managers can add or remove questions.
 *
 * @package Frame
 */

?>
<!-- wp:group {"className":"frame-company"} -->
<div class="wp-block-group frame-company"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Quick answers to common questions.', 'frame' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How long does delivery take?', 'frame' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Most orders arrive within 1-3 working days after dispatch.', 'frame' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can I change or cancel my order?', 'frame' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes, contact us before the order is dispatched and we will update it.', 'frame' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Which payment methods do you accept?', 'frame' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cards, cash on delivery and bank transfer for companies.', 'frame' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How do I return a product?', 'frame' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Follow the steps on the returns page; the refund arrives within 5 working days.', 'frame' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Is there a warranty?', 'frame' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. Warranty terms are listed on each product page.', 'frame' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->
