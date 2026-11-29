<?php
/**
 * Sample implementation of the Custom Header feature
 * http://codex.wordpress.org/Custom_Headers
 *
 * You can add an optional custom header image to header.php like so ...

	<?php $header_image = get_header_image();
	if ( ! empty( $header_image ) ) { ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home">
			<img src="<?php header_image(); ?>" width="<?php echo get_custom_header()->width; ?>" height="<?php echo get_custom_header()->height; ?>" alt="" />
		</a>
	<?php } // if ( ! empty( $header_image ) ) ?>

 *
 * @package Academica
 * @since Academica 1.2.2-wpcom
 */

/**
 * Setup the WordPress core custom header feature.
 *
 * Use add_theme_support to register support for WordPress 3.4+
 * as well as provide backward compatibility for previous versions.
 * Use feature detection of wp_get_theme() which was introduced
 * in WordPress 3.4.
 *
 * @todo Rework this function to remove WordPress 3.4 support when WordPress 3.6 is released.
 *
 * @uses academica_header_style()
 * @uses academica_admin_header_style()
 * @uses academica_admin_header_image()
 *
 * @package Academica
 */
function academica_custom_header_setup() {
	$args = array(
		'default-image'          => '',
		'default-text-color'     => 'ffffff',
		'width'                  => 1600,
		'height'                 => 300,
		'flex-height'            => true,
		'wp-head-callback'       => 'academica_header_style',
		'admin-head-callback'    => 'academica_admin_header_style',
		'admin-preview-callback' => 'academica_admin_header_image',
	);

	/**
	 * Filters the custom header arguments (Appearance > Customize > Header Image).
	 *
	 * @since 2.1.0
	 *
	 * @param array $args add_theme_support( 'custom-header' ) arguments.
	 */
	$args = apply_filters( 'academica_custom_header_args', $args );

	add_theme_support( 'custom-header', $args );
}
add_action( 'after_setup_theme', 'academica_custom_header_setup' );

/**
 * Shiv for get_custom_header().
 *
 * get_custom_header() was introduced to WordPress
 * in version 3.4. To provide backward compatibility
 * with previous versions, we will define our own version
 * of this function.
 *
 * @todo Remove this function when WordPress 3.6 is released.
 * @return stdClass All properties represent attributes of the curent header image.
 *
 * @package Academica
 * @since Academica 1.2.2-wpcom
 */

if ( ! function_exists( 'get_custom_header' ) ) {
	function get_custom_header() {
		return (object) array(
			'url'           => get_header_image(),
			'thumbnail_url' => get_header_image(),
			'width'         => HEADER_IMAGE_WIDTH,
			'height'        => HEADER_IMAGE_HEIGHT,
		);
	}
}


if ( ! function_exists( 'academica_admin_header_style' ) ) :
/**
 * Styles the header image displayed on the Appearance > Header admin panel.
 *
 * @see academica_custom_header_setup().
 *
 * @since Academica 1.2.2-wpcom
 */
function academica_admin_header_style() {
?>
	<style type="text/css">
	.appearance_page_custom-header #headimg {
		border: none;
		max-width:960px;
	}
	#headimg h1,
	#desc {
		font-family: Georgia, serif;
		font-weight: normal;
		text-transform: uppercase;
	}
	#headimg h1 {
		font-size: 32px;
		line-height: 1.2;
		margin: 0;
	}
	#headimg h1 a {
		color: #0c5390;
		text-decoration: none;
	}
	#headimg h1 a:hover {
		color: #f99734 !important;
	}
	#desc {
		color: #0c5390;
		font-size: 21px;
		margin: 0;
	}
	#headimg img {
		border-bottom: solid 1px #f99734;
		border-top: solid 1px #f99734;
		margin-top: 30px;
		padding: 1px 0;
	}
	</style>
<?php
}
endif; // academica_admin_header_style

if ( ! function_exists( 'academica_admin_header_image' ) ) :
/**
 * Custom header image markup displayed on the Appearance > Header admin panel.
 *
 * @see academica_custom_header_setup().
 *
 * @since Academica 1.2.2-wpcom
 */
function academica_admin_header_image() { ?>
	<div id="headimg">
		<?php
		if ( 'blank' == get_header_textcolor() || '' == get_header_textcolor() )
			$style = ' style="display:none;"';
		else
			$style = ' style="color:#' . get_header_textcolor() . ';"';
		?>
		<h1><a id="name"<?php echo $style; ?> onclick="return false;" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
		<div id="desc"<?php echo $style; ?>><?php bloginfo( 'description' ); ?></div>
		<?php $header_image = get_header_image();
		if ( ! empty( $header_image ) ) : ?>
			<img src="<?php echo esc_url( $header_image ); ?>" alt="" />
		<?php endif; ?>
	</div>
<?php }
endif; // academica_admin_header_image

if ( ! function_exists( 'academica_header_style' ) ) :
/**
 * Styles the header image and text displayed on the blog.
 *
 * @see academica_custom_header_setup().
 *
 * @since Academica 1.2.2-wpcom
 */
function academica_header_style() {
	// Header text colour and visibility are handled by the CSS variables in
	// inc/customizer/bootstrap.php and the "academica-hide-header-text" body class.
}
endif; // academica_header_style
/**
 * Whether the header shows the search form (Customize > Header).
 *
 * @return bool
 */
function academica_show_header_search() {
	return (bool) get_theme_mod( 'academica_header_search', true );
}

/**
 * Header variants in use, such as "sticky" or "over-hero".
 *
 * The theme adds none itself. Each variant becomes an `academica-header-{variant}`
 * body class, so a plugin's styles and scripts have one place to check.
 *
 * @since 3.1.0
 *
 * @return string[] Variant slugs.
 */
function academica_header_variants() {
	/**
	 * Filters the header variants in use.
	 *
	 * Example: return array( 'sticky' ) to add the `academica-header-sticky` body class.
	 *
	 * @since 3.1.0
	 *
	 * @param string[] $variants Variant slugs. Default empty.
	 */
	$variants = (array) apply_filters( 'academica_header_variants', array() );
	return array_values( array_filter( array_map( 'sanitize_html_class', $variants ) ) );
}

/**
 * Adds a body class for each header variant.
 *
 * @since 3.1.0
 *
 * @param array $classes Body classes.
 * @return array
 */
function academica_header_variant_body_class( $classes ) {
	foreach ( academica_header_variants() as $variant ) {
		$classes[] = 'academica-header-' . $variant;
	}
	return $classes;
}
add_filter( 'body_class', 'academica_header_variant_body_class' );

/**
 * Classes for the site <header> element.
 *
 * @since 3.1.0
 *
 * @return string Space-separated classes.
 */
function academica_header_classes() {
	/**
	 * Filters the classes on the site <header> element.
	 *
	 * @since 3.1.0
	 *
	 * @param string[] $classes Header classes. Default 'clearfix'.
	 */
	$classes = (array) apply_filters( 'academica_header_classes', array( 'clearfix' ) );
	return implode( ' ', array_unique( array_filter( array_map( 'sanitize_html_class', $classes ) ) ) );
}

/**
 * Customizer: Header section with the search form option (live preview).
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function academica_header_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'academica_header',
		array(
			'title'    => __( 'Header', 'academica' ),
			'priority' => 115,
		)
	);

	$wp_customize->add_setting(
		'academica_header_search',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'academica_header_search',
		array(
			'type'        => 'checkbox',
			'label'       => __( 'Show the search form', 'academica' ),
			'description' => __( 'The search box on the right of the main menu.', 'academica' ),
			'section'     => 'academica_header',
		)
	);
}
add_action( 'customize_register', 'academica_header_customize_register' );
