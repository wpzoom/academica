<?php
/**
 * Title: Contact details and opening hours
 * Slug: academica/contact-details
 * Categories: academica, contact
 * Keywords: contact, address, phone, email, opening hours
 * Description: Two columns with the postal address, phone and email, and the opening hours.
 * Viewport Width: 1200
 *
 * @package Academica
 */
?>
<!-- wp:columns {"className":"ask-contact-details"} -->
<div class="wp-block-columns ask-contact-details"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Contact us', 'academica' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '12 School Lane, Northfield, NF1 2AB', 'academica' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Phone:', 'academica' ); ?> <a href="tel:01234567890">01234 567 890</a><br><?php esc_html_e( 'Email:', 'academica' ); ?> <a href="mailto:office@example.org">office@example.org</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Opening hours', 'academica' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Monday to Friday, 8:00 am to 4:30 pm during term time.', 'academica' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'To report an absence, call before 9:00 am and choose option 1.', 'academica' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
