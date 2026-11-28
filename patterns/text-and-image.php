<?php
/**
 * Title: Text and image
 * Slug: academica/text-and-image
 * Categories: academica, text
 * Keywords: about, intro, image, columns
 * Description: A heading and two paragraphs next to a photo; stacks on small screens.
 * Viewport Width: 1200
 *
 * @package Academica
 */
?>
<!-- wp:columns {"verticalAlignment":"center","className":"ask-text-image"} -->
<div class="wp-block-columns are-vertically-aligned-center ask-text-image"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Our mission', 'academica' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We combine high expectations with genuine support, so every student leaves us with the skills, confidence and connections for what comes next.', 'academica' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'More about us', 'academica' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-campus.jpg' ); ?>" alt="<?php esc_attr_e( 'Campus buildings among autumn trees', 'academica' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
