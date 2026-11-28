<?php
/**
 * Title: Quick links
 * Slug: academica/quick-links
 * Categories: academica, featured
 * Keywords: links, navigation, columns, services
 * Description: Four headed links with a short description each, for the most visited pages.
 * Viewport Width: 1400
 *
 * @package Academica
 */

$academica_links = array(
	array( __( 'Admissions', 'academica' ), '/admissions/', __( 'How to apply, key dates and visiting the school.', 'academica' ) ),
	array( __( 'About us', 'academica' ), '/about/', __( 'Our values, our staff and what makes the school special.', 'academica' ) ),
	array( __( 'News', 'academica' ), '/news/', __( 'The latest stories, achievements and announcements.', 'academica' ) ),
	array( __( 'Contact', 'academica' ), '/contact/', __( 'Office hours, phone numbers and how to find us.', 'academica' ) ),
);
?>
<!-- wp:columns {"align":"wide","className":"ask-quicklinks"} -->
<div class="wp-block-columns alignwide ask-quicklinks">
<?php foreach ( $academica_links as $academica_link ) : ?>
<!-- wp:column {"className":"ask-quicklink"} -->
<div class="wp-block-column ask-quicklink"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( $academica_link[1] ) ); ?>"><?php echo esc_html( $academica_link[0] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $academica_link[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
