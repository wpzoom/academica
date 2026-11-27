<?php
/**
 * @package Academica
 */

require_once get_template_directory() . '/inc/customizer/header.php';

/**
 * Load Customizer files.
 */
function academica_customizer_init() {
    require_once get_template_directory() . '/inc/customizer/logo.php';
}
add_action( 'after_setup_theme', 'academica_customizer_init' );

/**
 * Add sections and controls to the customizer.
 */
function academica_customizer_add_sections_and_options( $wp_customize ) {
    $wp_customize->add_section( 'academica_logo', array(
        'title'    => __( 'Logo', 'academica' ),
        'priority' => 20,
    ) );

    $wp_customize->add_setting( 'logo', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control(
        $wp_customize,
        'logo',
        array(
            'label'    => __( 'Logo', 'academica' ),
            'context'  => 'academica_logo',
            'section'  => 'academica_logo',
            'settings' => 'logo',
        )
    ) );

    $wp_customize->add_setting( 'logo-retina-ready', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'logo-retina-ready', array(
        'type'     => 'checkbox',
        'label'    => __( 'Retina Ready?', 'academica' ),
        'section'  => 'academica_logo',
        'settings' => 'logo-retina-ready',
    ) );

    $wp_customize->add_setting( 'logo-position', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'logo-position', array(
        'type'     => 'radio',
        'choices'  => array(
            __( 'Left', 'academica' ),
            __( 'Center', 'academica' ),
            __( 'Right', 'academica' ),
        ),
        'label'    => __( 'Logo Position', 'academica' ),
        'section'  => 'academica_logo',
        'settings' => 'logo-position',
    ) );

    $wp_customize->add_setting( 'header-background-color', array(
        'default'           => '#1b4f8f',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'header-background-color',
        array(
            'label' => __( 'Header Background Color', 'academica' ),
            'priority' => 0,
            'section' => 'colors',
            'settings' => 'header-background-color'
        )
    ) );

    // Footer Background Color (empty = same as the header)
    $wp_customize->add_setting( 'footer-background-color', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'footer-background-color',
        array(
            'label'       => __( 'Footer Background Color', 'academica' ),
            'description' => __( 'Leave empty to use the header background colour.', 'academica' ),
            'priority'    => 0,
            'section'     => 'colors',
            'settings'    => 'footer-background-color',
        )
    ) );

    // Add Accent Color Setting
    $wp_customize->add_setting( 'academica-accent-color', array(
        'default'           => '#1b4f8f',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'academica-accent-color',
        array(
            'label' => __( 'Accent Color', 'academica' ),
            'description' => __( 'Used for links, buttons, and highlights throughout the site.', 'academica' ),
            'priority' => 1,
            'section' => 'colors',
            'settings' => 'academica-accent-color'
        )
    ) );

    // Add Body Text Color Setting
    $wp_customize->add_setting( 'academica-body-text-color', array(
        'default'           => '#0b0c0c',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    // Live preview for core header settings (site title, tagline, header text colour/visibility).
    foreach ( array( 'blogname', 'blogdescription', 'header_textcolor' ) as $academica_core_setting ) {
        if ( $wp_customize->get_setting( $academica_core_setting ) ) {
            $wp_customize->get_setting( $academica_core_setting )->transport = 'postMessage';
        }
    }

    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'academica-body-text-color',
        array(
            'label' => __( 'Body Text Color', 'academica' ),
            'description' => __( 'Main text color for content and paragraphs.', 'academica' ),
            'priority' => 2,
            'section' => 'colors',
            'settings' => 'academica-body-text-color'
        )
    ) );

    // Add Typography Section
    $wp_customize->add_section( 'academica_typography', array(
        'title'    => __( 'Typography', 'academica' ),
        'priority' => 30,
    ) );

    // Add Font Stack Setting
    $wp_customize->add_setting( 'academica_font_stack', array(
        'default'           => 'system-ui',
        'sanitize_callback' => 'academica_sanitize_font_stack',
    ) );

    $wp_customize->add_control( 'academica_font_stack', array(
        'type'     => 'select',
        'label'    => __( 'Font Family', 'academica' ),
        'description' => __( 'Choose a font stack for your site. System fonts load faster and provide excellent readability.', 'academica' ),
        'section'  => 'academica_typography',
        'choices'  => array(
            'system-ui'     => __( 'System UI (Recommended)', 'academica' ),
            'humanist'      => __( 'Humanist (Friendly & Readable)', 'academica' ),
            'neo-grotesque' => __( 'Neo-Grotesque (Clean & Modern)', 'academica' ),
            'transitional'  => __( 'Transitional (Academic Serif)', 'academica' ),
            'geometric'     => __( 'Geometric (Contemporary)', 'academica' ),
            'classical'     => __( 'Classical (Elegant)', 'academica' ),
            'monospace'     => __( 'Monospace (Code & Technical)', 'academica' ),
            'industrial'    => __( 'Industrial (Bold & Strong)', 'academica' ),
            'rounded'       => __( 'Rounded (Friendly & Soft)', 'academica' ),
            'slab-serif'    => __( 'Slab Serif (Strong Serifs)', 'academica' ),
        ),
    ) );

    // Add Blog Options Section
    $wp_customize->add_section( 'academica_blog_options', array(
        'title'    => __( 'Blog Options', 'academica' ),
        'priority' => 25,
    ) );

    // Add Post Content Display Setting
    $wp_customize->add_setting( 'academica_post_content_display', array(
        'default'           => 'excerpt',
        'sanitize_callback' => 'academica_sanitize_content_display',
    ) );

    $wp_customize->add_control( 'academica_post_content_display', array(
        'type'     => 'radio',
        'label'    => __( 'Post Content Display on Archives', 'academica' ),
        'description' => __( 'Choose how to display post content on blog pages, archives, and search results.', 'academica' ),
        'section'  => 'academica_blog_options',
        'choices'  => array(
            'excerpt' => __( 'Show Excerpts (Recommended)', 'academica' ),
            'full'    => __( 'Show Full Content', 'academica' ),
        ),
    ) );

    $wp_customize->add_setting( 'academica_blog_style', array(
        'default'           => 'classic',
        'sanitize_callback' => 'academica_sanitize_blog_style',
    ) );

    $wp_customize->add_control( 'academica_blog_style', array(
        'type'        => 'radio',
        'label'       => __( 'Blog Style', 'academica' ),
        'description' => __( 'Modern shows the blog and category archives as a full-width grid of cards, and single posts as a centred article without sidebars.', 'academica' ),
        'section'     => 'academica_blog_options',
        'choices'     => array(
            'classic' => __( 'Classic: list with sidebars', 'academica' ),
            'modern'  => __( 'Modern: card grid and centred articles', 'academica' ),
        ),
    ) );
}
add_action( 'customize_register', 'academica_customizer_add_sections_and_options' );

/**
 * Sanitize the blog style choice.
 *
 * @param string $value Value.
 * @return string
 */
function academica_sanitize_blog_style( $value ) {
    return in_array( $value, array( 'classic', 'modern' ), true ) ? $value : 'classic';
}

/**
 * Print customizer css.
 */
function acedemica_customizer_display_css() {
    $styles = array();

    // Colours: every colour in the theme reads these CSS variables, so this is
    // the only colour output (the Customizer live preview updates the same ones).
    $color_vars = academica_color_variables();
    if ( $color_vars ) {
        $styles[] = array(
            'selectors'    => ':root',
            'declarations' => $color_vars,
        );
    }


    // Typography - Font Stack
    $font_stack = get_theme_mod( 'academica_font_stack', 'system-ui' );
    if ( 'system-ui' != $font_stack ) {
        $font_families = academica_get_font_stacks();
        if ( isset( $font_families[ $font_stack ] ) ) {
            $styles[] = array(
                'selectors' => 'html, body',
                'declarations' => array(
                    'font-family' => $font_families[ $font_stack ]
                )
            );
        }
    }



    if ( empty( $styles ) ) return;
    ?>

    <style type="text/css">

        <?php
        foreach ( $styles as $rule ) {
            echo $rule['selectors'] . ' {';

            foreach ( $rule['declarations'] as $property => $value ) {
                echo "{$property}:{$value};\n";
            }

            echo '}';
        }
        ?>

    </style>

    <?php
}
add_action( 'wp_head', 'acedemica_customizer_display_css', 20 );

/**
 * Darken a hex colour by mixing it with black.
 *
 * @param string $hex    Hex colour.
 * @param float  $amount 0-1.
 * @return string
 */
function academica_darken_hex( $hex, $amount ) {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$out = '#';
	foreach ( str_split( $hex, 2 ) as $part ) {
		$out .= str_pad( dechex( (int) round( hexdec( $part ) * ( 1 - $amount ) ) ), 2, '0', STR_PAD_LEFT );
	}
	return $out;
}

/**
 * Pass the Customizer colours to the block editor as CSS variables,
 * so editor styles (css/editor-style.css, css/patterns.css) match the site.
 *
 * @param array $settings Block editor settings.
 * @return array
 */
function academica_editor_color_variables( $settings ) {
	$css = '';
	foreach ( academica_color_variables( true ) as $name => $value ) {
		$css .= $name . ':' . $value . ';';
	}
	$settings['styles'][] = array( 'css' => ':root{' . $css . '}' );
	return $settings;
}
add_filter( 'block_editor_settings_all', 'academica_editor_color_variables' );

/**
 * Colour CSS variables from the Customizer settings.
 *
 * @param bool $all Return all variables, not only the ones that differ from the defaults.
 * @return array Variable name => value.
 */
function academica_color_variables( $all = false ) {
	$accent = sanitize_hex_color( get_theme_mod( 'academica-accent-color', '#1b4f8f' ) );
	$header = sanitize_hex_color( get_theme_mod( 'header-background-color', '#1b4f8f' ) );
	$footer = sanitize_hex_color( get_theme_mod( 'footer-background-color', '' ) );
	$accent = $accent ? $accent : '#1b4f8f';
	$header = $header ? $header : '#1b4f8f';

	$vars = array();
	if ( $all || '#1b4f8f' !== strtolower( $accent ) ) {
		$vars['--ask-accent']      = $accent;
		$vars['--ask-accent-dark'] = academica_darken_hex( $accent, 0.25 );
	}
	if ( $all || '#1b4f8f' !== strtolower( $header ) ) {
		$vars['--ask-header'] = $header;
	}
	if ( $footer ) {
		$vars['--ask-footer'] = $footer;
	}

	$text = sanitize_hex_color( get_theme_mod( 'academica-body-text-color', '#0b0c0c' ) );
	if ( $text && ( $all || '#0b0c0c' !== strtolower( $text ) ) ) {
		$vars['--ask-text'] = $text;
	}

	$header_text = get_header_textcolor();
	if ( $header_text && 'blank' !== $header_text && 'ffffff' !== strtolower( $header_text ) ) {
		$vars['--ask-header-text'] = '#' . ltrim( $header_text, '#' );
	}
	return $vars;
}

/**
 * Live preview for the colour settings (no page reload).
 */
function academica_customize_preview_js() {
	wp_enqueue_script(
		'academica-customize-preview',
		get_template_directory_uri() . '/js/customize-preview.js',
		array( 'customize-preview' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'customize_preview_init', 'academica_customize_preview_js' );

/**
 * Body class when the site title and tagline are hidden (Customizer > Site Identity).
 *
 * @param array $classes Body classes.
 * @return array
 */
function academica_header_text_body_class( $classes ) {
	if ( 'blank' === get_header_textcolor() ) {
		$classes[] = 'academica-hide-header-text';
	}
	return $classes;
}
add_filter( 'body_class', 'academica_header_text_body_class' );

