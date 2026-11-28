<?php
/**
 * Title: Call to action panel
 * Slug: academica/call-to-action
 * Categories: academica, call-to-action
 * Keywords: cta, admissions, apply, panel, button
 * Description: A grey panel with an accent bar, a heading, short text and two buttons.
 * Viewport Width: 1400
 *
 * @package Academica
 */
?>
<!-- wp:group {"className":"ask-cta-band","align":"wide"} -->
<div class="wp-block-group alignwide ask-cta-band"><!-- wp:heading {"className":"ask-cta-band__title"} -->
<h2 class="wp-block-heading ask-cta-band__title"><?php esc_html_e( 'Applications are open for September', 'academica' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ask-cta-band__text"} -->
<p class="ask-cta-band__text"><?php esc_html_e( 'Come and see the campus for yourself. Book a tour, meet our lecturers and find the programme that is right for you.', 'academica' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>"><?php esc_html_e( 'Start your application', 'academica' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Book a tour', 'academica' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
