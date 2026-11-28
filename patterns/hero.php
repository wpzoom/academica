<?php
/**
 * Title: Hero with photo
 * Slug: academica/hero
 * Categories: academica, featured, banner
 * Keywords: hero, banner, intro, welcome, header
 * Description: A welcome message with a heading, short introduction, two links and a photo.
 * Viewport Width: 1400
 *
 * @package Academica
 */
?>
<!-- wp:columns {"align":"wide","className":"ask-hero ask-hero--split"} -->
<div class="wp-block-columns alignwide ask-hero ask-hero--split"><!-- wp:column {"width":"56%","className":"ask-hero__content"} -->
<div class="wp-block-column ask-hero__content" style="flex-basis:56%"><!-- wp:paragraph {"className":"ask-eyebrow"} -->
<p class="ask-eyebrow"><?php esc_html_e( 'Welcome to our college', 'academica' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"ask-hero__title"} -->
<h2 class="wp-block-heading ask-hero__title"><?php esc_html_e( 'Where curious minds find their path', 'academica' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ask-hero__lead"} -->
<p class="ask-hero__lead"><?php esc_html_e( 'A friendly, ambitious college with small classes, expert teaching and more than 60 programmes, from foundation courses to bachelor\'s degrees.', 'academica' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ask-hero__buttons"} -->
<div class="wp-block-buttons ask-hero__buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>"><?php esc_html_e( 'Apply now', 'academica' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Visit an open day', 'academica' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"44%","className":"ask-hero__media"} -->
<div class="wp-block-column ask-hero__media" style="flex-basis:44%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-campus.jpg' ); ?>" alt="<?php esc_attr_e( 'Campus buildings among autumn trees', 'academica' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
