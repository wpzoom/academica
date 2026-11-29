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
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Contact us', 'academica' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '1 College Road, Northfield, NF1 2AB', 'academica' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Phone:', 'academica' ); ?> <a href="tel:01234567890">01234 567 890</a><br><?php esc_html_e( 'Email:', 'academica' ); ?> <a href="mailto:info@example.org">info@example.org</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Opening hours', 'academica' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Monday to Friday, 8:30 am to 6:00 pm. Saturday, 9:00 am to 1:00 pm.', 'academica' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php
	/* translators: %s: admissions email address, linked. */
	printf( esc_html__( 'For admissions questions, call and choose option 1, or email %s.', 'academica' ), '<a href="mailto:admissions@example.org">admissions@example.org</a>' );
	?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
