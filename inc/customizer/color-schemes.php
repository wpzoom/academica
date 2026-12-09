<?php
/**
 * Colour scheme presets (Customize > Colors > Color Scheme).
 *
 * Choosing a scheme fills in the individual colour settings, which stay
 * editable. Every scheme passes WCAG AA: white on the header/footer colour,
 * the accent on white and on the light grey panel (#f3f2f1), and the text colour.
 *
 * @package Academica
 */

/**
 * Available colour schemes.
 *
 * @return array Slug => { label, header, footer, accent, text }.
 */
function academica_color_schemes() {
	$schemes = array(
		'academic-blue' => array(
			'label'  => __( 'Academic Blue', 'academica' ),
			'header' => '#1b4f8f',
			'footer' => '',
			'accent' => '#1b4f8f',
			'text'   => '#0b0c0c',
		),
		'heritage'      => array(
			'label'  => __( 'Heritage', 'academica' ),
			'header' => '#6b1229',
			'footer' => '',
			'accent' => '#076b02',
			'text'   => '#000000',
		),
		'oxford'        => array(
			'label'  => __( 'Oxford', 'academica' ),
			'header' => '#002147',
			'footer' => '',
			'accent' => '#1d4f91',
			'text'   => '#0b0c0c',
		),
		'burgundy'      => array(
			'label'  => __( 'Burgundy', 'academica' ),
			'header' => '#6b1229',
			'footer' => '',
			'accent' => '#8a1538',
			'text'   => '#0b0c0c',
		),
		'forest'        => array(
			'label'  => __( 'Forest', 'academica' ),
			'header' => '#1e4d2b',
			'footer' => '',
			'accent' => '#22672f',
			'text'   => '#0b0c0c',
		),
		'civic'         => array(
			'label'  => __( 'Civic', 'academica' ),
			'header' => '#26323b',
			'footer' => '',
			'accent' => '#1d5fa6',
			'text'   => '#0b0c0c',
		),
		'health'        => array(
			'label'  => __( 'Health', 'academica' ),
			'header' => '#005a64',
			'footer' => '',
			'accent' => '#006f7a',
			'text'   => '#0b0c0c',
		),
		'arts'          => array(
			'label'  => __( 'Arts', 'academica' ),
			'header' => '#4a2668',
			'footer' => '',
			'accent' => '#6a2c91',
			'text'   => '#0b0c0c',
		),
		'charcoal'      => array(
			'label'  => __( 'Charcoal', 'academica' ),
			'header' => '#1f2328',
			'footer' => '',
			'accent' => '#2f5d8a',
			'text'   => '#0b0c0c',
		),
		// Three brighter schemes. Each colour is the header and the accent: white on it is 5.2:1 or
		// more, and it is 4.6:1 or more on white and on #f3f2f1.
		'crimson'       => array(
			'label'  => __( 'Crimson', 'academica' ),
			'header' => '#c8102e',
			'footer' => '',
			'accent' => '#c8102e',
			'text'   => '#0b0c0c',
		),
		'meadow'        => array(
			'label'  => __( 'Meadow', 'academica' ),
			'header' => '#00703c',
			'footer' => '',
			'accent' => '#00703c',
			'text'   => '#0b0c0c',
		),
		'cobalt'        => array(
			'label'  => __( 'Cobalt', 'academica' ),
			'header' => '#1d70b8',
			'footer' => '',
			'accent' => '#1d70b8',
			'text'   => '#0b0c0c',
		),
	);

	/**
	 * Filters the colour schemes in Customize > Colors > Color Scheme.
	 *
	 * Each scheme needs a label and the four colours as hex values: header
	 * (header background), footer (footer background, '' to use the header
	 * colour), accent (links and buttons) and text (body text). Check that
	 * white on the header and footer, the accent on white and on #f3f2f1, and
	 * the text colour meet WCAG AA. A scheme that needs more than these four
	 * colours, such as a dark scheme, can print extra CSS when the
	 * `academica_color_scheme` theme mod is set to its slug.
	 *
	 * @since 3.0.0
	 *
	 * @param array $schemes Slug => array( 'label', 'header', 'footer', 'accent', 'text' ).
	 */
	return apply_filters( 'academica_color_schemes', $schemes );
}

/**
 * Sanitize the scheme choice.
 *
 * @param string $value Value.
 * @return string
 */
function academica_sanitize_color_scheme( $value ) {
	return ( 'custom' === $value || array_key_exists( $value, academica_color_schemes() ) ) ? $value : 'academic-blue';
}

/**
 * The scheme matching the current colours, or "custom".
 *
 * @return string
 */
function academica_detect_color_scheme() {
	$current = array(
		'header' => strtolower( (string) get_theme_mod( 'header-background-color', '#1b4f8f' ) ),
		'footer' => strtolower( (string) get_theme_mod( 'footer-background-color', '' ) ),
		'accent' => strtolower( (string) get_theme_mod( 'academica-accent-color', '#1b4f8f' ) ),
		'text'   => strtolower( (string) get_theme_mod( 'academica-body-text-color', '#0b0c0c' ) ),
	);
	foreach ( academica_color_schemes() as $slug => $scheme ) {
		$match = true;
		foreach ( $current as $key => $value ) {
			if ( strtolower( isset( $scheme[ $key ] ) ? (string) $scheme[ $key ] : '' ) !== $value ) {
				$match = false;
				break;
			}
		}
		if ( $match ) {
			return $slug;
		}
	}
	return 'custom';
}

/**
 * Register the Color Scheme control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function academica_color_scheme_customize_register( $wp_customize ) {
	$wp_customize->add_setting(
		'academica_color_scheme',
		array(
			'default'           => academica_detect_color_scheme(),
			'sanitize_callback' => 'academica_sanitize_color_scheme',
			'transport'         => 'postMessage',
		)
	);

	require_once get_template_directory() . '/inc/customizer/controls/class-academica-palette-control.php';
	$wp_customize->register_control_type( 'Academica_Customize_Palette_Control' );

	$wp_customize->add_control(
		new Academica_Customize_Palette_Control(
			$wp_customize,
			'academica_color_scheme',
			array(
				'label'       => __( 'Color Scheme', 'academica' ),
				'description' => __( 'Fills in the colours below. Every scheme meets WCAG AA contrast. You can still adjust each colour; the scheme then switches to Custom.', 'academica' ),
				'section'     => 'colors',
				'priority'    => -1,
			)
		)
	);
}
add_action( 'customize_register', 'academica_color_scheme_customize_register', 20 );

/**
 * Controls-pane script: applying a scheme fills in the colour settings.
 */
function academica_color_scheme_controls_js() {
	wp_enqueue_script(
		'academica-customize-controls',
		get_template_directory_uri() . '/js/customize-controls.js',
		array( 'customize-controls' ),
		wp_get_theme( get_template() )->get( 'Version' ) . '.' . filemtime( get_template_directory() . '/js/customize-controls.js' ),
		true
	);
	wp_localize_script( 'academica-customize-controls', 'academicaColorSchemes', academica_color_schemes() );
}
add_action( 'customize_controls_enqueue_scripts', 'academica_color_scheme_controls_js' );
