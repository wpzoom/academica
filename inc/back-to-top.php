<?php
/**
 * Back-to-top button (Customize > Misc Options), same feature as Inspiro's.
 *
 * @package Academica
 */

/**
 * Whether the button is enabled.
 *
 * @return bool
 */
function academica_is_back_to_top_enabled() {
	return (bool) get_theme_mod( 'academica_back_to_top_enable', true );
}

/**
 * Print the button. Always printed in the Customizer preview (hidden when
 * disabled) so the on/off setting can preview live.
 */
function academica_back_to_top() {
	$enabled = academica_is_back_to_top_enabled();
	if ( ! $enabled && ! is_customize_preview() ) {
		return;
	}

	$style = '';
	$bg    = sanitize_hex_color( get_theme_mod( 'academica_back_to_top_bg', '' ) );
	$icon  = sanitize_hex_color( get_theme_mod( 'academica_back_to_top_icon', '' ) );
	if ( $bg ) {
		// The hover is a darker shade of the chosen colour, as the default one is of the accent.
		$style .= '--ask-btt-bg:' . $bg . ';--ask-btt-hover:color-mix(in srgb,' . $bg . ' 78%,#000);';
	}
	if ( $icon ) {
		$style .= '--ask-btt-icon:' . $icon . ';';
	}
	?>
	<a href="#top" id="academica-back-to-top" class="academica-back-to-top" <?php echo $style ? 'style="' . esc_attr( $style ) . '"' : ''; ?> <?php echo $enabled ? '' : 'hidden'; ?>>
		<svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 5 3.5 11.5l1.4 1.4L10 7.8l5.1 5.1 1.4-1.4z" fill="currentColor"/></svg>
		<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'academica' ); ?></span>
	</a>
	<?php
}
add_action( 'wp_footer', 'academica_back_to_top', 5 );

/**
 * Script for showing the button after scrolling.
 */
function academica_back_to_top_script() {
	if ( academica_is_back_to_top_enabled() || is_customize_preview() ) {
		wp_enqueue_script( 'academica-back-to-top', get_template_directory_uri() . '/js/back-to-top.js', array(), academica_asset_version( 'js/back-to-top.js' ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'academica_back_to_top_script' );

/**
 * Customizer: Misc Options section.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function academica_back_to_top_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'academica_misc',
		array(
			'title'       => __( 'Misc Options', 'academica' ),
			'description' => __( 'Small extras, such as a back-to-top button.', 'academica' ),
			'priority'    => 130,
		)
	);

	$wp_customize->add_setting(
		'academica_back_to_top_enable',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'academica_back_to_top_enable',
		array(
			'type'    => 'checkbox',
			'label'   => __( 'Enable Back-to-Top Button', 'academica' ),
			'section' => 'academica_misc',
		)
	);

	$wp_customize->add_setting(
		'academica_back_to_top_bg',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'academica_back_to_top_bg',
			array(
				'label'       => __( 'Back-to-Top Background', 'academica' ),
				'description' => __( 'Leave empty to use the accent colour.', 'academica' ),
				'section'     => 'academica_misc',
			)
		)
	);

	$wp_customize->add_setting(
		'academica_back_to_top_icon',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'academica_back_to_top_icon',
			array(
				'label'       => __( 'Back-to-Top Icon Color', 'academica' ),
				'description' => __( 'Leave empty for white.', 'academica' ),
				'section'     => 'academica_misc',
			)
		)
	);
}
add_action( 'customize_register', 'academica_back_to_top_customize_register' );
