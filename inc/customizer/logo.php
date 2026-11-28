<?php
/**
 * Site logo and branding (site title, tagline) in the header.
 *
 * Uses WordPress's own Site Logo (add_theme_support( 'custom-logo' ), set in
 * Customizer > Site Identity), with two additions core lacks:
 * - SVG logos are shown even without an SVG plugin that adds image metadata;
 * - the logo width can be set, and the site title can be shown next to the logo.
 *
 * @package Academica
 */

/**
 * Register Site Logo support.
 */
function academica_custom_logo_setup() {
	add_theme_support(
		'custom-logo',
		array(
			'width'                => 400,
			'height'               => 100,
			'flex-width'           => true,
			'flex-height'          => true,
			'unlink-homepage-logo' => false,
		)
	);
}
add_action( 'after_setup_theme', 'academica_custom_logo_setup' );

/**
 * Move a logo set with the old "Logo" section (an image URL) to the Site Logo.
 *
 * Runs once. A logo that was marked "Retina Ready" gets a width of half its
 * pixel width, so it keeps the size it had.
 */
function academica_migrate_legacy_logo() {
	$url = get_theme_mod( 'logo' );
	if ( ! $url ) {
		return;
	}

	if ( ! get_theme_mod( 'custom_logo' ) ) {
		$id = attachment_url_to_postid( $url );
		if ( ! $id ) {
			return; // Not in the media library: keep showing it from the old setting.
		}
		set_theme_mod( 'custom_logo', $id );

		if ( get_theme_mod( 'logo-retina-ready' ) && ! get_theme_mod( 'academica_logo_width' ) ) {
			$size = academica_logo_dimensions( $id );
			if ( $size['width'] ) {
				set_theme_mod( 'academica_logo_width', (int) round( $size['width'] / 2 ) );
			}
		}
	}

	remove_theme_mod( 'logo' );
	remove_theme_mod( 'logo-retina-ready' );
}
add_action( 'after_setup_theme', 'academica_migrate_legacy_logo', 30 );

/**
 * Whether a logo is set.
 *
 * @return bool
 */
function academica_has_logo() {
	return (bool) academica_logo_url();
}

/**
 * Attachment ID of the Site Logo (0 if none).
 *
 * @return int
 */
function academica_logo_id() {
	$id = (int) get_theme_mod( 'custom_logo' );

	if ( ! $id ) {
		return 0;
	}

	return ( wp_attachment_is( 'image', $id ) || 'image/svg+xml' === get_post_mime_type( $id ) ) ? $id : 0;
}

/**
 * URL of the logo image ('' if none).
 *
 * @return string
 */
function academica_logo_url() {
	$id = academica_logo_id();
	if ( $id ) {
		return (string) wp_get_attachment_url( $id );
	}

	// Old setting whose image isn't in the media library.
	return (string) get_theme_mod( 'logo' );
}

/**
 * Pixel size of a logo attachment. SVGs have no image metadata unless a plugin
 * adds it, so their size is read from the file's width/height or viewBox.
 *
 * @param int $id Attachment ID.
 * @return array { width: int, height: int } (0 when unknown).
 */
function academica_logo_dimensions( $id ) {
	$size = array(
		'width'  => 0,
		'height' => 0,
	);

	$meta = wp_get_attachment_metadata( $id );
	if ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
		$size['width']  = (int) $meta['width'];
		$size['height'] = (int) $meta['height'];
		return $size;
	}

	if ( 'image/svg+xml' !== get_post_mime_type( $id ) ) {
		return $size;
	}

	$file = get_attached_file( $id );
	if ( ! $file || ! is_readable( $file ) ) {
		return $size;
	}

	// Only the opening <svg> tag is needed.
	$head = (string) file_get_contents( $file, false, null, 0, 4096 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! preg_match( '/<svg\b[^>]*>/is', $head, $tag ) ) {
		return $size;
	}

	$attr = function ( $name ) use ( $tag ) {
		return preg_match( '/\s' . $name . '\s*=\s*["\']([^"\']+)["\']/i', $tag[0], $m ) ? trim( $m[1] ) : '';
	};

	$width  = $attr( 'width' );
	$height = $attr( 'height' );

	// Absolute sizes (px or unitless) win; otherwise use the viewBox.
	if ( preg_match( '/^[\d.]+(px)?$/', $width ) && preg_match( '/^[\d.]+(px)?$/', $height ) ) {
		$size['width']  = (int) round( (float) $width );
		$size['height'] = (int) round( (float) $height );
	} elseif ( preg_match( '/^\s*[-\d.]+[\s,]+[-\d.]+[\s,]+([\d.]+)[\s,]+([\d.]+)\s*$/', $attr( 'viewBox' ), $box ) ) {
		$size['width']  = (int) round( (float) $box[1] );
		$size['height'] = (int) round( (float) $box[2] );
	}

	return $size;
}

/**
 * The logo <img>.
 *
 * @return string
 */
function academica_get_logo_image() {
	$id  = academica_logo_id();
	$alt = get_bloginfo( 'name', 'display' );

	if ( $id ) {
		$custom_alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		$alt        = $custom_alt ? $custom_alt : $alt;
		$attrs      = array(
			'class'         => 'custom-logo',
			'alt'           => $alt,
			'decoding'      => 'async',
			'fetchpriority' => 'high',
			'loading'       => false,
		);

		// Raster images: let WordPress add width/height and srcset.
		if ( 'image/svg+xml' !== get_post_mime_type( $id ) && wp_attachment_is_image( $id ) ) {
			$img = wp_get_attachment_image( $id, 'full', false, $attrs );
			if ( $img ) {
				return $img;
			}
		}

		// SVG (or an image WordPress can't describe): build the tag ourselves.
		$size = academica_logo_dimensions( $id );
		$html = '<img src="' . esc_url( wp_get_attachment_url( $id ) ) . '" class="custom-logo" alt="' . esc_attr( $alt ) . '" decoding="async" fetchpriority="high"';
		if ( $size['width'] && $size['height'] ) {
			$html .= ' width="' . (int) $size['width'] . '" height="' . (int) $size['height'] . '"';
		}

		return $html . ' />';
	}

	$url = get_theme_mod( 'logo' );

	return $url ? '<img src="' . esc_url( $url ) . '" class="custom-logo" alt="' . esc_attr( $alt ) . '" />' : '';
}

/**
 * Header branding: logo and/or site title, then the tagline.
 * Also the render callback for the Customizer's selective refresh.
 */
function academica_site_branding() {
	$has_logo   = academica_has_logo();
	$show_title = ! $has_logo || get_theme_mod( 'academica_logo_show_title', false );
	$title_tag  = ( is_front_page() && is_home() ) ? 'h1' : 'div';
	$home       = esc_url( home_url( '/' ) );
	$classes    = array( academica_get_logo_position(), $has_logo ? 'has-logo' : 'no-logo' );

	if ( $has_logo && $show_title ) {
		$classes[] = 'has-logo-and-title';
	}
	?>
	<div id="logo" class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
		<?php if ( $has_logo ) : ?>
			<div class="site-logo">
				<a href="<?php echo $home; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>" class="custom-logo-link" rel="home"<?php echo $show_title ? ' aria-hidden="true" tabindex="-1"' : ''; ?>>
					<?php echo academica_get_logo_image(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in academica_get_logo_image(). ?>
				</a>
			</div>
		<?php endif; ?>

		<?php if ( $show_title ) : ?>
			<<?php echo $title_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed value. ?> id="site-title">
				<a href="<?php echo $home; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
			</<?php echo $title_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php endif; ?>

		<p id="site-description"><?php bloginfo( 'description' ); ?></p>
	</div><!-- end #logo -->
	<?php
}

/**
 * Logo width CSS (max-width, so the logo still shrinks on small screens).
 */
function academica_logo_width_css() {
	$width = absint( get_theme_mod( 'academica_logo_width' ) );
	if ( $width ) {
		wp_add_inline_style( 'academica-style', '#logo .custom-logo{width:' . $width . 'px;}' );
	}
}
add_action( 'wp_enqueue_scripts', 'academica_logo_width_css', 20 );

/**
 * Logo position class.
 *
 * @return string
 */
function academica_get_logo_position() {
	$position = (int) get_theme_mod( 'logo-position' );

	if ( 1 === $position ) {
		return 'logo-center';
	}
	if ( 2 === $position ) {
		return 'logo-right';
	}

	return 'logo-left';
}

/**
 * Echo the logo position class (kept for child themes).
 */
function academica_logo_position() {
	echo esc_attr( academica_get_logo_position() );
}

/**
 * Logo (echo the image). Kept for child themes.
 */
function academica_logo() {
	echo academica_get_logo_image(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Number field with a slider, for the Customizer.
 */
function academica_register_range_control() {
	if ( class_exists( 'Academica_Range_Control' ) || ! class_exists( 'WP_Customize_Control' ) ) {
		return;
	}

	/**
	 * Range control: a number field and a slider that move together.
	 */
	class Academica_Range_Control extends WP_Customize_Control {
		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'academica-range';

		/**
		 * Control markup.
		 */
		public function render_content() {
			$min   = isset( $this->input_attrs['min'] ) ? (int) $this->input_attrs['min'] : 0;
			$max   = isset( $this->input_attrs['max'] ) ? (int) $this->input_attrs['max'] : 100;
			$step  = isset( $this->input_attrs['step'] ) ? (int) $this->input_attrs['step'] : 1;
			$value = (int) $this->value();
			$id    = '_customize-input-' . $this->id;
			?>
			<label class="customize-control-title" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $this->label ); ?></label>
			<?php if ( $this->description ) : ?>
				<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
			<?php endif; ?>
			<div class="academica-range">
				<input type="number" id="<?php echo esc_attr( $id ); ?>" class="academica-range__number" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" step="<?php echo esc_attr( $step ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php $this->link(); ?> />
				<input type="range" class="academica-range__slider" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" step="<?php echo esc_attr( $step ); ?>" value="<?php echo esc_attr( $value ); ?>" aria-label="<?php echo esc_attr( $this->label ); ?>" />
			</div>
			<?php
		}
	}
}
add_action( 'customize_register', 'academica_register_range_control', 1 );

/**
 * Slider script and styles for the Customizer controls.
 */
function academica_range_control_assets() {
	wp_add_inline_style(
		'customize-controls',
		'.academica-range{display:flex;align-items:center;gap:12px}.academica-range__number{width:72px!important;flex:none}.academica-range__slider{flex:1;min-width:0;accent-color:#2271b1}'
	);

	wp_add_inline_script(
		'customize-controls',
		"wp.customize.bind( 'ready', function () {\n" .
		"\t// Logo options show only when a logo is set. Done here (not with a PHP active_callback)\n" .
		"\t// so they appear as soon as a logo is picked, without reloading the Customizer.\n" .
		"\twp.customize( 'custom_logo', function ( logo ) {\n" .
		"\t\t[ 'academica_logo_width', 'academica_logo_show_title' ].forEach( function ( id ) {\n" .
		"\t\t\twp.customize.control( id, function ( control ) {\n" .
		"\t\t\t\tcontrol.active.validate = function () { return !! logo.get(); };\n" .
		"\t\t\t\tcontrol.active.set( true );\n" .
		"\t\t\t\tlogo.bind( function () { control.active.set( true ); } );\n" .
		"\t\t\t} );\n" .
		"\t\t} );\n" .
		"\t} );\n" .
		"\twp.customize.control.each( function ( control ) {\n" .
		"\t\tif ( 'academica-range' !== control.params.type ) { return; }\n" .
		"\t\tvar slider = control.container.find( '.academica-range__slider' );\n" .
		"\t\tslider.on( 'input change', function () { control.setting.set( parseInt( this.value, 10 ) || 0 ); } );\n" .
		"\t\tcontrol.setting.bind( function ( value ) { slider.val( parseInt( value, 10 ) || 0 ); } );\n" .
		"\t} );\n" .
		"} );"
	);
}
add_action( 'customize_controls_enqueue_scripts', 'academica_range_control_assets' );

/**
 * Customizer: logo options in Site Identity, next to the Site Logo, title and tagline.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function academica_logo_customize_register( $wp_customize ) {
	$wp_customize->add_setting(
		'academica_logo_width',
		array(
			'default'           => '',
			'sanitize_callback' => 'academica_sanitize_logo_width',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new Academica_Range_Control(
			$wp_customize,
			'academica_logo_width',
			array(
				'label'       => __( 'Logo width (px)', 'academica' ),
				'description' => __( '0 uses the image\'s own size. For a sharp logo on high-resolution screens, use about half the image width.', 'academica' ),
				'section'     => 'title_tagline',
				'priority'    => 9,
				'input_attrs' => array(
					'min'  => 0,
					'max'  => 600,
					'step' => 1,
				),
			)
		)
	);

	$wp_customize->add_setting(
		'academica_logo_show_title',
		array(
			'default'           => false,
			'sanitize_callback' => 'wp_validate_boolean',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'academica_logo_show_title',
		array(
			'type'     => 'checkbox',
			'label'    => __( 'Show the site title next to the logo', 'academica' ),
			'section'  => 'title_tagline',
			'priority' => 9,
		)
	);

	$wp_customize->add_setting(
		'logo-position',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'logo-position',
		array(
			'type'     => 'radio',
			'choices'  => array(
				__( 'Left', 'academica' ),
				__( 'Center', 'academica' ),
				__( 'Right', 'academica' ),
			),
			'label'    => __( 'Logo and title position', 'academica' ),
			'section'  => 'title_tagline',
			'priority' => 9,
		)
	);

	// Core refreshes ".custom-logo-link" with get_custom_logo(), which doesn't
	// match this markup (and can't render SVGs), so refresh the whole branding block.
	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->remove_partial( 'custom_logo' );
		$wp_customize->selective_refresh->add_partial(
			'academica_site_branding',
			array(
				'selector'            => '#logo',
				'settings'            => array( 'custom_logo', 'academica_logo_show_title', 'logo-position' ),
				'render_callback'     => 'academica_site_branding',
				'container_inclusive' => true,
			)
		);
	}
}
add_action( 'customize_register', 'academica_logo_customize_register', 20 );

/**
 * Sanitize the logo width: whole pixels or empty.
 *
 * @param mixed $value Value.
 * @return int|string
 */
function academica_sanitize_logo_width( $value ) {
	$value = absint( $value );

	return $value ? min( $value, 600 ) : '';
}
