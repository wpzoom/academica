<?php
/**
 * Footer options: editable copyright text (Customize > Footer).
 *
 * @package Academica
 */

/**
 * Default copyright text.
 *
 * @return string
 */
function academica_footer_copyright_default() {
	/* translators: Keep the {copyright}, {current-year} and {site-title} tags. */
	return __( 'Copyright {copyright} {current-year} {site-title}', 'academica' );
}

/**
 * Sanitize the copyright text: allowed HTML, without the wrapping paragraph the editor adds.
 *
 * @param string $content Content.
 * @return string
 */
function academica_sanitize_footer_copyright( $content ) {
	$content = trim( wp_kses_post( (string) $content ) );
	$content = preg_replace( '#^<p[^>]*>(.*)</p>$#is', '$1', $content );
	return trim( $content );
}

/**
 * Copyright line HTML. Tags: {copyright}, {current-year}, {site-title}.
 *
 * @return string
 */
function academica_footer_copyright() {
	$text = get_theme_mod( 'academica_footer_copyright', '' );
	if ( '' === trim( wp_strip_all_tags( (string) $text ) ) ) {
		$text = academica_footer_copyright_default();
	}

	// Same tags as Inspiro; {year} and {site} are kept as aliases.
	$text = str_replace(
		array( '{copyright}', '{current-year}', '{site-title}', '{year}', '{site}' ),
		array( '&copy;', wp_date( 'Y' ), get_bloginfo( 'name' ), wp_date( 'Y' ), get_bloginfo( 'name' ) ),
		$text
	);

	/**
	 * Filters the copyright line in the footer bar, after the tags are replaced.
	 *
	 * @since 3.0.0
	 *
	 * @param string $text Copyright HTML. Passed through wp_kses_post() afterwards.
	 */
	return wp_kses_post( apply_filters( 'academica_footer_copyright', $text ) );
}

/**
 * Customizer: Footer section with the copyright text (live preview via partial refresh).
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function academica_footer_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'academica_footer',
		array(
			'title'    => __( 'Footer', 'academica' ),
			'priority' => 120,
		)
	);

	$wp_customize->add_setting(
		'academica_footer_copyright',
		array(
			'default'           => academica_footer_copyright_default(),
			'sanitize_callback' => 'academica_sanitize_footer_copyright',
			'transport'         => 'postMessage',
		)
	);

	require_once get_template_directory() . '/inc/customizer/controls/class-academica-copyright-editor-control.php';
	$wp_customize->register_control_type( 'Academica_Customize_Copyright_Editor_Control' );

	$wp_customize->add_control(
		new Academica_Customize_Copyright_Editor_Control(
			$wp_customize,
			'academica_footer_copyright',
			array(
				'label'   => __( 'Copyright Text', 'academica' ),
				'section' => 'academica_footer',
			)
		)
	);

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'academica_footer_copyright',
			array(
				'selector'            => '.site-footer__copy',
				'container_inclusive' => false,
				'render_callback'     => 'academica_footer_copyright',
			)
		);
	}
}
add_action( 'customize_register', 'academica_footer_customize_register' );
