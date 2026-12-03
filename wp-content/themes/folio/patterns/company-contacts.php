<?php
/**
 * Title: Company: contacts
 * Slug: folio/company-contacts
 * Categories: folio-company
 * Keywords: contacts, address, phone
 * Description: Contact details in cards and opening hours.
 *
 * @package Folio
 */

?>
<!-- wp:group {"className":"folio-company","templateLock":"contentOnly"} -->
<div class="wp-block-group folio-company"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'We are happy to help with orders, delivery and anything else.', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"folio-card-plain","backgroundColor":"soft","layout":{"type":"constrained"}} -->
<div class="wp-block-group folio-card-plain has-soft-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Phone', 'folio' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '+380 00 000 00 00', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Mon-Fri, 9:00-18:00', 'folio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"folio-card-plain","backgroundColor":"soft","layout":{"type":"constrained"}} -->
<div class="wp-block-group folio-card-plain has-soft-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Email', 'folio' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'hello@example.com', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We reply within one working day.', 'folio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"folio-card-plain","backgroundColor":"soft","layout":{"type":"constrained"}} -->
<div class="wp-block-group folio-card-plain has-soft-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Address', 'folio' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '1 Example Street, Kyiv, Ukraine', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Showroom: Mon-Sat, 10:00-19:00', 'folio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Write to us', 'folio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tell us about your order or question and we will get back to you as soon as possible.', 'folio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'mailto:hello@example.com' ); ?>"><?php esc_html_e( 'Send an email', 'folio' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
