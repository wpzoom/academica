<?php
/**
 * @package Academica
 */

if ( ! isset( $content_width ) )
	$content_width = 600; // pixels

/* Customizer */
require get_template_directory() . '/inc/customizer/bootstrap.php';
require get_template_directory() . '/inc/customizer/color-schemes.php';
require get_template_directory() . '/inc/customizer/footer.php';
require get_template_directory() . '/inc/customizer/widget-shortcuts.php';
require get_template_directory() . '/inc/back-to-top.php';
require get_template_directory() . '/inc/starter-content.php';

/**
 * WPZOOM AI Connect installer: one-click install of the recommended AI Connect plugin from the theme dashboard.
 */
require_once get_template_directory() . '/inc/class-wpzoom-ai-connect-installer.php';

/**
 * Theme Setup
 */
function academica_setup() {

	// This theme styles the visual editor to resemble the theme style.
	add_editor_style( array( 'css/editor-style.css', 'css/patterns.css' ) );

	// Block Editor Support
	add_theme_support( 'editor-styles' );

	// Block patterns: Academica ships its own (patterns/ folder), so hide the
	// generic core and Pattern Directory patterns that don't match the design.
	add_theme_support( 'academica-patterns' );
	remove_theme_support( 'core-block-patterns' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	// Colours, font sizes, fonts and spacing for the block editor live in theme.json.
	// The palette follows the Customizer colours: see academica_theme_json_palette().

	// Custom Background
	add_theme_support( 'custom-background' );

	// Custom Menus
	add_image_size( 'academica-card', 720, 450, true );

	$academica_menus = array(
		'primary' => __( 'Main Menu', 'academica' ),
		'footer'  => __( 'Footer Menu (copyright bar)', 'academica' ),
	);
	register_nav_menus( $academica_menus );

    /*
     * Switch default core markup for search form, comment form, and comments
     * to output valid HTML5.
     */
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

	// Featured Image
	add_theme_support( 'post-thumbnails' );
   	add_image_size( 'academica-featured-posts-widget', 75, 50, true );

	// Title Tag
	add_theme_support( 'title-tag' );

	// Feed Links
	add_theme_support( 'automatic-feed-links' );

	add_theme_support( 'infinite-scroll', array(
		'footer_widgets' => 'sidebar-3',
		'container'      => 'column-content',
		'wrapper'        => false,
		'footer'         => 'footer',
	) );

	load_theme_textdomain( 'academica', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'academica_setup' );

/**
 * Block editor palette from the Customizer colours (theme.json has the defaults).
 * Slugs stay the same, so colours already used in content keep working.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme JSON data.
 * @return WP_Theme_JSON_Data
 */
function academica_theme_json_palette( $theme_json ) {
	$accent = sanitize_hex_color( get_theme_mod( 'academica-accent-color', '#1b4f8f' ) );
	$header = sanitize_hex_color( get_theme_mod( 'header-background-color', '#1b4f8f' ) );
	$text   = sanitize_hex_color( get_theme_mod( 'academica-body-text-color', '#0b0c0c' ) );

	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => array(
				'color' => array(
					'palette' => array(
						array( 'name' => __( 'Accent', 'academica' ), 'slug' => 'primary-blue', 'color' => $accent ? $accent : '#1b4f8f' ),
						array( 'name' => __( 'Header', 'academica' ), 'slug' => 'header', 'color' => $header ? $header : '#1b4f8f' ),
						array( 'name' => __( 'Text', 'academica' ), 'slug' => 'dark-gray', 'color' => $text ? $text : '#0b0c0c' ),
						array( 'name' => __( 'Grey', 'academica' ), 'slug' => 'light-gray', 'color' => '#505a5f' ),
						array( 'name' => __( 'Light grey panel', 'academica' ), 'slug' => 'light-panel', 'color' => '#f3f2f1' ),
						array( 'name' => __( 'White', 'academica' ), 'slug' => 'white', 'color' => '#ffffff' ),
					),
				),
			),
		)
	);
}
add_filter( 'wp_theme_json_data_theme', 'academica_theme_json_palette' );

// Don't load patterns from the WordPress.org Pattern Directory.
add_filter( 'should_load_remote_block_patterns', '__return_false' );

/**
 * Pattern category for the theme's own patterns.
 */
function academica_register_pattern_category() {
	register_block_pattern_category(
		'academica',
		array(
			'label'       => __( 'Academica', 'academica' ),
			'description' => __( 'Sections designed for the Academica theme.', 'academica' ),
		)
	);
}
add_action( 'init', 'academica_register_pattern_category', 9 );

/**
 * Top menu when no menu is assigned (e.g. a new site): Home plus the top-level pages,
 * with the same markup classes the menu styles use.
 */
function academica_primary_menu_fallback() {
	$front = (int) get_option( 'page_on_front' );
	$pages = get_pages(
		array(
			'parent'      => 0,
			'sort_column' => 'menu_order,post_title',
			'exclude'     => $front ? array( $front ) : array(),
			'number'      => 7,
		)
	);

	echo '<ul id="primary-menu" class="nav navbar-nav primary-menu">';
	echo '<li class="menu-item' . ( is_front_page() ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '"' . ( is_front_page() ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'Home', 'academica' ) . '</a></li>';
	foreach ( $pages as $page ) {
		$current = is_page( $page->ID );
		echo '<li class="menu-item page_item' . ( $current ? ' current_page_item' : '' ) . '"><a href="' . esc_url( get_permalink( $page ) ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( get_the_title( $page ) ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Footer column 1 defaults as ordinary, editable blocks: the site name (linked to
 * the homepage, in the large brand style) and the tagline.
 *
 * @return string
 */
function academica_footer_name_block() {
	return '<!-- wp:paragraph {"className":"site-footer__name"} -->' . "\n"
		. '<p class="site-footer__name"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a></p>' . "\n"
		. '<!-- /wp:paragraph -->';
}

/**
 * Footer Social Icons block, with placeholder links (#) to replace with the site's profiles.
 *
 * @return string
 */
function academica_footer_social_block() {
	return '<!-- wp:social-links {"iconColor":"white","iconColorValue":"#ffffff","size":"has-large-icon-size","className":"is-style-logos-only"} -->' . "\n"
		. '<ul class="wp-block-social-links has-large-icon-size has-icon-color is-style-logos-only">'
		. '<!-- wp:social-link {"url":"#","service":"facebook"} /-->' . "\n\n"
		. '<!-- wp:social-link {"url":"#","service":"linkedin"} /-->' . "\n\n"
		. '<!-- wp:social-link {"url":"#","service":"instagram"} /-->' . "\n\n"
		. '<!-- wp:social-link {"url":"#","service":"youtube"} /-->'
		. '</ul>' . "\n" . '<!-- /wp:social-links -->';
}

/**
 * Footer column 3 default: contact details (placeholders to replace in Appearance > Widgets).
 *
 * @return string
 */
function academica_footer_contact_block() {
	$p = function ( $text ) {
		return '<!-- wp:paragraph -->' . "\n" . '<p>' . esc_html( $text ) . '</p>' . "\n" . '<!-- /wp:paragraph -->';
	};
	return '<!-- wp:heading -->' . "\n" . '<h2 class="wp-block-heading">' . esc_html__( 'Contact us', 'academica' ) . '</h2>' . "\n" . '<!-- /wp:heading -->' . "\n\n"
		. $p( __( '1 College Road, Northfield, NF1 2AB', 'academica' ) ) . "\n\n"
		. '<!-- wp:paragraph -->' . "\n" . '<p>' . esc_html__( 'Phone:', 'academica' ) . ' <a href="tel:01234567890">01234 567 890</a></p>' . "\n" . '<!-- /wp:paragraph -->' . "\n\n"
		. '<!-- wp:paragraph -->' . "\n" . '<p>' . esc_html__( 'Email:', 'academica' ) . ' <a href="mailto:info@example.org">info@example.org</a></p>' . "\n" . '<!-- /wp:paragraph -->';
}

/**
 * Footer column 4 default: opening hours (placeholders).
 *
 * @return string
 */
function academica_footer_hours_block() {
	$p = function ( $text ) {
		return '<!-- wp:paragraph -->' . "\n" . '<p>' . esc_html( $text ) . '</p>' . "\n" . '<!-- /wp:paragraph -->';
	};
	return '<!-- wp:heading -->' . "\n" . '<h2 class="wp-block-heading">' . esc_html__( 'Opening hours', 'academica' ) . '</h2>' . "\n" . '<!-- /wp:heading -->' . "\n\n"
		. $p( __( 'Monday to Friday', 'academica' ) ) . "\n\n"
		. $p( __( '8:30 am to 6:00 pm', 'academica' ) );
}

/**
 * Menu links to a section of a page (for example /about/#mission) are not the
 * current page: WordPress ignores the #fragment when it marks menu items as current.
 *
 * @param string $url Menu item URL.
 * @return bool
 */
function academica_is_section_link( $url ) {
	return false !== strpos( (string) $url, '#' ) && '#' !== substr( (string) $url, -1 );
}

/**
 * Removes the "current" classes from section links.
 *
 * @param string[] $classes Menu item classes.
 * @param WP_Post  $item    Menu item.
 * @return string[]
 */
function academica_section_link_classes( $classes, $item ) {
	if ( academica_is_section_link( $item->url ) ) {
		$classes = array_diff( $classes, array( 'current-menu-item', 'current_page_item' ) );
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'academica_section_link_classes', 10, 2 );

/**
 * Removes aria-current from section links, so screen readers announce only the real current page.
 *
 * @param array   $atts Link attributes.
 * @param WP_Post $item Menu item.
 * @return array
 */
function academica_section_link_atts( $atts, $item ) {
	if ( academica_is_section_link( $item->url ) ) {
		unset( $atts['aria-current'] );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'academica_section_link_atts', 10, 2 );

/**
 * Copyright bar menu when no Footer Menu is assigned: up to five top-level pages.
 */
function academica_footer_menu_fallback() {
	$front = (int) get_option( 'page_on_front' );
	$pages = get_pages(
		array(
			'parent'      => 0,
			'sort_column' => 'menu_order,post_title',
			'exclude'     => $front ? array( $front ) : array(),
			'number'      => 5,
		)
	);
	if ( ! $pages ) {
		return;
	}
	echo '<nav class="site-footer__menu" aria-label="' . esc_attr__( 'Legal and site information', 'academica' ) . '"><ul class="site-footer__menu-list">';
	foreach ( $pages as $page ) {
		echo '<li class="menu-item page_item"><a href="' . esc_url( get_permalink( $page ) ) . '"' . ( is_page( $page->ID ) ? ' aria-current="page"' : '' ) . '>' . esc_html( get_the_title( $page ) ) . '</a></li>';
	}
	echo '</ul></nav>';
}

/**
 * Footer tagline paragraph.
 *
 * @return string
 */
function academica_footer_tagline_block() {
	return '<!-- wp:paragraph {"className":"site-footer__tagline"} -->' . "\n"
		. '<p class="site-footer__tagline">' . esc_html( get_bloginfo( 'description' ) ) . '</p>' . "\n"
		. '<!-- /wp:paragraph -->';
}

/**
 * Defaults for new installs, and upgrades for sites updating from older versions.
 *
 * Once per site (stored in the academica_setup_version option):
 * - an older single "Footer" area with several widgets (each shown as its own column)
 *   is split over columns 3 and 4, so the footer keeps its look;
 * - sites that already had posts keep the Classic blog style; new installs get Modern.
 *
 * On every load (cheap: the options are autoloaded), so it also works after a
 * reset or import that runs the steps in an unusual order:
 * - WordPress's untouched default sidebar widgets (Search, Recent Posts, Recent
 *   Comments / Archives, Categories) are replaced: the left sidebar gets the page
 *   navigation and the right one is left empty for a wider content column. The
 *   defaults move to Inactive Widgets, nothing is deleted;
 * - a page navigation widget whose settings went missing is restored.
 */
function academica_setup_default_widgets() {
	// A reset or reinstall can keep this theme's "already done" options while WordPress
	// recreates its default widgets. Detect a new install (the first user's registration
	// time changes) and start the setup again. Checked in the admin only, to keep it cheap.
	if ( is_admin() || doing_action( 'after_switch_theme' ) ) {
		$first = get_users( array( 'number' => 1, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => array( 'user_registered' ) ) );
		$print = $first ? md5( $first[0]->user_registered ) : '';
		if ( $print && get_option( 'academica_setup_site' ) !== $print ) {
			foreach ( array( 'academica_setup_version', 'academica_widgets_version', 'academica_page_nav_added', 'academica_social_block_added', 'academica_site_blocks_swapped' ) as $flag ) {
				delete_option( $flag );
			}
			update_option( 'academica_setup_site', $print );
		}
	}

	$sidebars = get_option( 'sidebars_widgets', array() );
	if ( ! is_array( $sidebars ) ) {
		return;
	}
	$changed = false;
	$version = (int) get_option( 'academica_setup_version', get_option( 'academica_widgets_version', 0 ) );

	if ( $version < 2 ) {
		// Split the old footer area.
		if ( ! empty( $sidebars['sidebar-3'] ) && count( $sidebars['sidebar-3'] ) > 1 && empty( $sidebars['footer-4'] ) ) {
			$sidebars['footer-4']  = array_slice( $sidebars['sidebar-3'], 1 );
			$sidebars['sidebar-3'] = array_slice( $sidebars['sidebar-3'], 0, 1 );
			$changed               = true;
		}

		// Keep Classic for existing sites that never chose a blog style (Modern is the new default).
		$counts = wp_count_posts( 'post' );
		if ( null === get_theme_mod( 'academica_blog_style', null ) && isset( $counts->publish ) && $counts->publish > 1 ) {
			set_theme_mod( 'academica_blog_style', 'classic' );
		}

		update_option( 'academica_setup_version', 2 );
		delete_option( 'academica_widgets_version' );
		$version = 2;
	}

	if ( $version < 3 ) {
		// Footer columns 1 and 2 as real, editable widgets on new sites. Existing sites
		// keep the built-in site title / Quick links (shown while those columns are empty).
		$counts    = wp_count_posts( 'post' );
		$existing  = ( isset( $counts->publish ) && $counts->publish > 1 ) || ! empty( $sidebars['sidebar-3'] );
		if ( $existing ) {
			set_theme_mod( 'academica_footer_fallback', true );
		}
		update_option( 'academica_setup_version', 3 );
	}

	// The Site Title / Site Tagline blocks only work in block themes (the Widgets screen
	// can't edit them here): swap them for ordinary paragraphs with the same look.
	if ( ! get_option( 'academica_site_blocks_swapped' ) ) {
		$wb = get_option( 'widget_block', array() );
		if ( is_array( $wb ) ) {
			$swapped = false;
			foreach ( $wb as $k => $w ) {
				if ( ! is_int( $k ) || empty( $w['content'] ) ) {
					continue;
				}
				$c = trim( $w['content'] );
				if ( 0 === strpos( $c, '<!-- wp:site-title' ) && false === strpos( $c, '<!-- wp:', 5 ) ) {
					$wb[ $k ]['content'] = academica_footer_name_block();
					$swapped             = true;
				} elseif ( 0 === strpos( $c, '<!-- wp:site-tagline' ) && false === strpos( $c, '<!-- wp:', 5 ) ) {
					if ( get_bloginfo( 'description' ) ) {
						$wb[ $k ]['content'] = academica_footer_tagline_block();
					} else {
						// No tagline: drop the widget instead of leaving an empty paragraph.
						foreach ( $sidebars as $area => $ids ) {
							if ( is_array( $ids ) && in_array( 'block-' . $k, $ids, true ) ) {
								$sidebars[ $area ] = array_values( array_diff( $ids, array( 'block-' . $k ) ) );
								$changed           = true;
							}
						}
						unset( $wb[ $k ] );
					}
					$swapped = true;
				}
			}
			if ( $swapped ) {
				update_option( 'widget_block', $wb );
			}
		}
		update_option( 'academica_site_blocks_swapped', 1 );
	}

	// Block widgets survive resets and theme switches better than classic widgets.
	$blocks = get_option( 'widget_block', array() );
	$blocks = is_array( $blocks ) ? $blocks : array();
	$add_block = function ( $content ) use ( &$blocks ) {
		$num            = max( array_merge( array( 1 ), array_filter( array_keys( $blocks ), 'is_int' ) ) ) + 1;
		$blocks[ $num ] = array( 'content' => $content );
		$blocks['_multiwidget'] = 1;
		update_option( 'widget_block', $blocks );
		return 'block-' . $num;
	};

	// Are these exactly WordPress's default block widgets?
	$is_default = function ( $ids, $needles ) use ( &$blocks ) {
		if ( ! is_array( $ids ) || count( $ids ) !== count( $needles ) ) {
			return false;
		}
		foreach ( array_values( $ids ) as $i => $id ) {
			$n = (int) str_replace( 'block-', '', $id );
			if ( 0 !== strpos( $id, 'block-' ) || empty( $blocks[ $n ]['content'] ) || false === strpos( $blocks[ $n ]['content'], $needles[ $i ] ) ) {
				return false;
			}
		}
		return true;
	};

	// Left sidebar: page navigation (a "Pages" heading and the Page List block).
	$page_nav = '<!-- wp:group {"className":"academica-page-nav"} -->' . "\n"
		. '<div class="wp-block-group academica-page-nav"><!-- wp:heading {"className":"widget-title"} -->' . "\n"
		. '<h2 class="wp-block-heading widget-title">' . esc_html__( 'Pages', 'academica' ) . '</h2>' . "\n"
		. '<!-- /wp:heading -->' . "\n\n" . '<!-- wp:page-list /--></div>' . "\n" . '<!-- /wp:group -->';

	$left      = isset( $sidebars['sidebar-1'] ) ? (array) $sidebars['sidebar-1'] : array();
	$right     = isset( $sidebars['sidebar-2'] ) ? (array) $sidebars['sidebar-2'] : array();
	$inactive  = isset( $sidebars['wp_inactive_widgets'] ) ? (array) $sidebars['wp_inactive_widgets'] : array();
	$pages_opt = get_option( 'widget_pages', array() );
	$broken    = 1 === count( $left ) && preg_match( '/^pages-(\d+)$/', $left[0], $m ) && ! isset( $pages_opt[ (int) $m[1] ] );

	// A fresh WordPress install is recognised by its own default widgets (not by
	// options, which some reset tools keep), so this also works after every reset.
	$defaults_left  = $is_default( $left, array( 'wp:search', 'wp:latest-posts', 'wp:latest-comments' ) );
	$defaults_right = empty( $right ) || $is_default( $right, array( 'wp:archives', 'wp:categories' ) );
	$fresh          = $defaults_left && $defaults_right;
	// Empty left sidebar with WordPress's defaults parked in Inactive Widgets: an earlier setup that was lost.
	$lost_setup = empty( $left ) && empty( $right ) && $is_default( array_slice( $inactive, -5 ), array( 'wp:search', 'wp:latest-posts', 'wp:latest-comments', 'wp:archives', 'wp:categories' ) );

	if ( $fresh || $lost_setup || $broken ) {
		if ( $defaults_left ) {
			$sidebars['wp_inactive_widgets'] = array_merge( $inactive, $left, $right );
			$sidebars['sidebar-2']           = array();
		}
		$sidebars['sidebar-1'] = array( $add_block( $page_nav ) );
		$changed               = true;
	}

	// Footer of a fresh install: site name, tagline, Social Icons (placeholder links to
	// replace in Appearance > Widgets) and Quick links. Only when all four columns are empty.
	$footer_empty = empty( $sidebars['footer-brand'] ) && empty( $sidebars['footer-2'] ) && empty( $sidebars['sidebar-3'] ) && empty( $sidebars['footer-4'] );
	if ( ( $fresh || $lost_setup ) && $footer_empty ) {
		remove_theme_mod( 'academica_footer_fallback' );
		$social = academica_footer_social_block();
		$sidebars['footer-brand'] = array( $add_block( academica_footer_name_block() ) );
		if ( get_bloginfo( 'description' ) ) {
			$sidebars['footer-brand'][] = $add_block( academica_footer_tagline_block() );
		}
		$sidebars['footer-brand'][] = $add_block( $social );
		$sidebars['footer-2']       = array( $add_block( '<!-- wp:heading -->' . "\n" . '<h2 class="wp-block-heading">' . esc_html__( 'Quick links', 'academica' ) . '</h2>' . "\n" . '<!-- /wp:heading -->' . "\n\n" . '<!-- wp:page-list /-->' ) );
		$sidebars['sidebar-3']      = array( $add_block( academica_footer_contact_block() ) );
		$sidebars['footer-4']       = array( $add_block( academica_footer_hours_block() ) );
		$changed                    = true;
	}

	if ( $changed ) {
		update_option( 'sidebars_widgets', $sidebars );
	}
}
add_action( 'after_switch_theme', 'academica_setup_default_widgets', 20 );
add_action( 'init', 'academica_setup_default_widgets', 20 );

/**
 * Version string for a theme file: the theme version plus the file's
 * modification time, so browsers fetch the file again whenever it changes.
 *
 * @param string $file Path relative to the theme folder, or an absolute path.
 * @return string
 */
function academica_asset_version( $file ) {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	$path    = path_is_absolute( $file ) ? $file : get_template_directory() . '/' . ltrim( $file, '/' );

	return file_exists( $path ) ? $version . '.' . filemtime( $path ) : $version;
}

/**
 * Enqueues scripts and styles
 */
function academica_enqueue_scripts() {
	wp_enqueue_style( 'academica-style', get_stylesheet_uri(), array(), academica_asset_version( get_stylesheet_directory() . '/style.css' ) );

	wp_enqueue_style( 'academica-patterns', get_template_directory_uri() . '/css/patterns.css', array( 'academica-style' ), academica_asset_version( 'css/patterns.css' ) );


	wp_enqueue_script( 'academica-navigation', get_template_directory_uri() . '/js/navigation.js', array(), academica_asset_version( 'js/navigation.js' ), true );

	// Show and hide sub-pages in sidebar page lists; only the current branch starts open.
	if ( is_active_sidebar( 'sidebar-1' ) || is_active_sidebar( 'sidebar-2' ) ) {
		wp_enqueue_script( 'academica-section-nav', get_template_directory_uri() . '/js/section-nav.js', array(), academica_asset_version( 'js/section-nav.js' ), true );
		wp_localize_script(
			'academica-section-nav',
			'academicaSectionNav',
			array(
				/* translators: %s: page title. Label of the button that shows or hides the pages under it. */
				'label' => __( 'Pages under %s', 'academica' ),
			)
		);
	}
	wp_localize_script(
		'academica-navigation',
		'academicaNav',
		array(
			/* translators: %s: parent menu item label. */
			'expand' => __( 'Show submenu for %s', 'academica' ),
		)
	);


	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

add_action( 'wp_enqueue_scripts', 'academica_enqueue_scripts' );

/**
 * Add a "js" class to <html> as early as possible, so the mobile menu only
 * collapses when the navigation script can run.
 */
function academica_js_class() {
	echo "<script>document.documentElement.classList.add('js');</script>\n";
}
add_action( 'wp_head', 'academica_js_class', 0 );

/**
 * Initializes Widgetized Areas (Sidebars)
 */
function academica_widgets_init() {

	register_sidebar( array(
		'name'          => __( 'Sidebar: Left', 'academica' ),
		'id'            => 'sidebar-1',
		'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => __( 'Sidebar: Right', 'academica' ),
		'id'            => 'sidebar-2',
		'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer: Column 1', 'academica' ),
		'id'            => 'footer-brand',
		'description'   => __( 'First, wider footer column: for example Site Logo, Site Title, Site Tagline, Paragraph or Social Icons blocks.', 'academica' ),
		'before_widget' => '<div id="%1$s" class="widget site-footer__brand-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h2 class="site-footer__heading">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer: Column 2', 'academica' ),
		'id'            => 'footer-2',
		'description'   => __( 'For example a Heading with a Page List or Navigation block.', 'academica' ),
		'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer: Column 3', 'academica' ),
		'id'            => 'sidebar-3',
		'description'   => __( 'For example contact details or opening hours.', 'academica' ),
		'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer: Column 4', 'academica' ),
		'id'            => 'footer-4',
		'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	// Custom Theme Widget
	require_once get_template_directory() . '/inc/widgets.php';
    require_once get_template_directory() . '/inc/wpzoom-widgets.php';

}
add_action( 'widgets_init', 'academica_widgets_init' );


/*
 * Count number of widgets in a sidebar
 */
function academica_widgets_count_class( $index = 1 ) {
    global $wp_registered_sidebars, $wp_registered_widgets;

    if ( is_int($index) ) {
        $index = "sidebar-$index";
    } else {
        $index = sanitize_title($index);
        foreach ( (array) $wp_registered_sidebars as $key => $value ) {
            if ( sanitize_title($value['name']) == $index ) {
                $index = $key;
                break;
            }
        }
    }

    $sidebars_widgets = wp_get_sidebars_widgets();

    if ( empty( $wp_registered_sidebars[ $index ] ) || empty( $sidebars_widgets[ $index ] ) || ! is_array( $sidebars_widgets[ $index ] ) ) {
        return '';
    }

    $count = 0;

    foreach ( (array) $sidebars_widgets[ $index ] as $id ) {
        if ( ! isset( $wp_registered_widgets[ $id ] ) ) continue;

        $count++;
    }

    return ' widgets-' . $count;
}



/**
 * Get wp_page_menu() to show a home link.
 *
 * @param array $args
 * @return array
 */
function academica_page_menu_args( $args ) {
	$args['show_home'] = true;
	return $args;
}
add_filter( 'wp_page_menu_args', 'academica_page_menu_args' );

/**
 * Sets a custom comment form title
 *
 * @param array $args
 * @return array
 */
function academica_comment_form_defaults( $args ) {
	$args['title_reply']        = __( 'Leave a comment', 'academica' );
	// h2, not WordPress's default h3: it follows the page's h1 directly.
	$args['title_reply_before'] = '<h2 id="reply-title" class="comment-reply-title">';
	$args['title_reply_after']  = '</h2>';
	/* translators: %s: name of the person being replied to. */
	$args['title_reply_to'] = __( 'Reply to %s', 'academica' );
	return $args;
}
add_filter( 'comment_form_defaults', 'academica_comment_form_defaults' );

if ( ! function_exists( 'academica_continue_reading_link' ) ) :
/**
 * Returns a "Continue Reading" link for excerpts
*/
function academica_continue_reading_link() {
	return ' <a href="'. esc_url( get_permalink() ) . '">' . __( 'Continue reading <span class="meta-nav">&rarr;</span>', 'academica' ) . '</a>';
}
endif; // academica_continue_reading_link

/**
 * Adds a pretty "Continue Reading" link to custom post excerpts.
 */
function academica_custom_excerpt_more( $output ) {
	// The Post Excerpt block has its own "read more" setting, so leave its excerpt alone.
	if ( has_excerpt() && ! is_attachment() && ! academica_in_post_excerpt_block() ) {
		$output .= academica_continue_reading_link();
	}
	return $output;
}
add_filter( 'get_the_excerpt', 'academica_custom_excerpt_more' );

/**
 * Whether a Post Excerpt block is being rendered (or set that state).
 *
 * @since 3.1.0
 *
 * @param bool|null $set True or false to set the state, null to read it.
 * @return bool
 */
function academica_in_post_excerpt_block( $set = null ) {
	static $rendering = false;
	if ( null !== $set ) {
		$rendering = (bool) $set;
	}
	return $rendering;
}

/**
 * Mark the start of a Post Excerpt block.
 *
 * @since 3.1.0
 *
 * @param string|null $pre_render Pre-rendered content, passed through.
 * @param array       $block      Parsed block.
 * @return string|null
 */
function academica_post_excerpt_block_start( $pre_render, $block ) {
	if ( isset( $block['blockName'] ) && 'core/post-excerpt' === $block['blockName'] ) {
		academica_in_post_excerpt_block( true );
	}
	return $pre_render;
}
add_filter( 'pre_render_block', 'academica_post_excerpt_block_start', 10, 2 );

/**
 * Mark the end of a Post Excerpt block.
 *
 * @since 3.1.0
 *
 * @param string $content Block HTML, passed through.
 * @return string
 */
function academica_post_excerpt_block_end( $content ) {
	academica_in_post_excerpt_block( false );
	return $content;
}
add_filter( 'render_block_core/post-excerpt', 'academica_post_excerpt_block_end' );

/**
 * Adds layout classes to the <body> element
 *
 * @param array $classes
 * @return array
 */
function academica_body_class( $classes ) {
	return array_merge( $classes, academica_sidebar_classes() );
}
add_filter( 'body_class', 'academica_body_class' );

/**
 * Adjusts content width if there are less than two sidebars
 */
function academica_set_content_width() {
	global $content_width;

	$classes = academica_sidebar_classes();

	if ( in_array( 'column-double', $classes ) || is_page_template( 'template-sidebar-left.php' ) || is_page_template( 'template-sidebar-right.php' ) )
		$content_width = 880;

	elseif ( in_array( 'column-full', $classes ) || is_page_template( 'template-full-width.php' ) )
	$content_width = 1170;
}
add_action( 'template_redirect', 'academica_set_content_width' );

/**
 * Displays a horizontal rule before the comment form, when there are no
 * comments yet
 */
function academica_comment_form_before() {
	if ( ! have_comments() )
		echo '<hr />';
}
add_action( 'comment_form_before', 'academica_comment_form_before' );


/**
 * Blog styles offered in Customize > Blog Options.
 *
 * @since 3.1.0
 *
 * @return array Slug => label.
 */
function academica_blog_styles() {
	/**
	 * Filters the blog styles in Customize > Blog Options.
	 *
	 * The theme only lays out its own three: an added style shows the Classic
	 * list unless the plugin that adds it also handles the layout (for example
	 * with the `body_class` filter and its own styles). Don't remove "modern",
	 * which is the fallback.
	 *
	 * @since 3.1.0
	 *
	 * @param array $styles Slug => label. Default 'classic', 'compact', 'modern'.
	 */
	return (array) apply_filters(
		'academica_blog_styles',
		array(
			'classic' => __( 'Classic: list with sidebars', 'academica' ),
			'compact' => __( 'Compact list: small image on the left, with sidebars', 'academica' ),
			'modern'  => __( 'Modern: card grid and centred articles', 'academica' ),
		)
	);
}

/**
 * Blog style: "classic" (list with sidebars), "compact" or "modern" (card grid + centred articles).
 *
 * @return string
 */
function academica_blog_style() {
	/**
	 * Filters the blog style used for the current request, for example to use
	 * another style in one category. Must be a key of academica_blog_styles().
	 *
	 * @since 3.1.0
	 *
	 * @param string $style Blog style slug from the Customizer.
	 */
	$style = (string) apply_filters( 'academica_blog_style', get_theme_mod( 'academica_blog_style', 'modern' ) );
	return array_key_exists( $style, academica_blog_styles() ) ? $style : 'modern';
}

/**
 * Whether the current view shows posts as a full-width card grid.
 *
 * @return bool
 */
function academica_is_grid_view() {
	if ( 'modern' !== academica_blog_style() || is_search() ) {
		return false;
	}
	return is_home() || is_category() || is_tag() || is_author() || is_date();
}

/**
 * Whether the current view is a single post shown as a centred article.
 *
 * @return bool
 */
function academica_is_article_view() {
	return 'modern' === academica_blog_style() && is_singular( 'post' );
}

/**
 * Shorter excerpts in the Compact list blog style.
 *
 * @param int $length Number of words.
 * @return int
 */
function academica_compact_excerpt_length( $length ) {
	if ( ! is_admin() && 'compact' === academica_blog_style() && ( is_home() || is_archive() ) ) {
		return 25;
	}
	return $length;
}
add_filter( 'excerpt_length', 'academica_compact_excerpt_length', 20 );

/**
 * Whether a Modern single post shows the sidebars (Customizer > Blog Options).
 *
 * @return bool
 */
function academica_article_has_sidebars() {
	if ( ! academica_is_article_view() ) {
		return false;
	}
	// A layout chosen for this post wins over the Customizer setting.
	$layout = get_post_meta( get_queried_object_id(), '_academica_post_layout', true );
	if ( 'column-full' === $layout ) {
		return false;
	}
	if ( in_array( $layout, array( 'sidebars', 'column-right' ), true ) ) {
		return true;
	}
	return (bool) get_theme_mod( 'academica_article_sidebars', false );
}

/**
 * Extra body classes for the modern blog views.
 *
 * @param array $classes Body classes.
 * @return array
 */
function academica_blog_style_body_class( $classes ) {
	if ( academica_is_grid_view() ) {
		$classes[] = 'academica-grid-view';
	}
	// Compact list: blog, archives (not search, which has its own list).
	if ( 'compact' === academica_blog_style() && ( is_home() || is_archive() ) ) {
		$classes[] = 'academica-compact-list';
	}
	if ( academica_is_article_view() ) {
		$classes[] = 'academica-article-view';
		if ( academica_article_has_sidebars() ) {
			$classes[] = 'academica-article-sidebars';
		}
	}
	return $classes;
}
add_filter( 'body_class', 'academica_blog_style_body_class' );

/**
 * Returns an array with classes, based on the number of active sidebars and the
 * page that is being viewed
 *
 * @return array
 */
function academica_sidebar_classes() {
	$classes = array();
	$sidebar_left = $sidebar_right = '';

	// Modern blog style: centred articles without sidebars; the news grid shows the left sidebar when it has widgets.
	if ( academica_is_article_view() && ! academica_article_has_sidebars() ) {
		return array( 'column-full' );
	}
	if ( academica_is_grid_view() ) {
		return array( is_active_sidebar( 'sidebar-1' ) ? 'column-double' : 'column-full' );
	}

	$sidebar_left = 'sidebar-1';
	$sidebar_right = 'sidebar-2';

	if ( // Not an archive and no active sidebars

		// Single post view and post set to full-width
		( is_singular( 'post' ) && 'column-full' == get_post_meta( get_the_ID(), '_academica_post_layout', true ) ) )
		$classes[] = 'column-full';

	elseif (
		// Just one sidebar active
		! is_active_sidebar( $sidebar_left ) || ! is_active_sidebar( $sidebar_right )

		// Single post view and post set to only left sidebar
		|| ( is_singular( 'post' ) && 'column-right' == get_post_meta( get_the_ID(), '_academica_post_layout', true ) ) )
		$classes[] = 'column-double';

	if (

		// Single post view and post set to only left sidebar
		( is_singular( 'post' ) && 'column-right' == get_post_meta( get_the_ID(), '_academica_post_layout', true ) ) )
		$classes[] = 'column-right';

	return $classes;
}

if ( ! function_exists( 'academica_entry_meta' ) ) :
/**
 * Prints HTML with meta information for current post: categories, tags, permalink, author, and date.
*/
function academica_entry_meta() {
	// Translators: used between list items, there is a space after the comma.
	$categories_list = get_the_category_list( __( ', ', 'academica' ) );

	$date = sprintf( '<a href="%1$s" title="%2$s" rel="bookmark"><time class="entry-date" datetime="%3$s" pubdate>%4$s</time></a>',
		esc_url( get_permalink() ),
		esc_attr( get_the_time() ),
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() )
	);

	$author = sprintf( '<span class="author vcard"><a class="url fn n" href="%1$s" title="%2$s" rel="author">%3$s</a></span>',
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_attr( sprintf( __( 'View all posts by %s', 'academica' ), get_the_author() ) ),
		get_the_author()
	);

	// Translators: 1 is the author's name, 2 is category, and 3 is the date.
	if ( $categories_list ) {
		$utility_text = __( '<span class="by-author">By %1$s </span>in <span class="category">%2$s</span> on <span class="datetime">%3$s</span>', 'academica' );
	} else {
		$utility_text = __( '<span class="by-author">By %1$s </span>on <span class="datetime">%3$s</span>.', 'academica' );
	}

	printf(
		$utility_text,
		$author,
		$categories_list,
		$date
	);
}

endif;

if ( ! function_exists( 'academica_content_nav' ) ) :
/**
 * Numbered pagination for lists of posts (blog, archives, search):
 * ← Previous  1 2 … 5  Next →, with the current page marked for screen readers.
 */
function academica_content_nav() {
	global $wp_query;

	$total = (int) $wp_query->max_num_pages;
	if ( $total < 2 ) {
		return;
	}

	$current = max( 1, (int) get_query_var( 'paged' ) );
	$links   = paginate_links(
		array(
			'total'              => $total,
			'current'            => $current,
			'type'               => 'array',
			'mid_size'           => 1,
			'end_size'           => 1,
			'prev_next'          => false,
			'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'academica' ) . ' </span>',
		)
	);
	if ( ! $links ) {
		return;
	}
	?>
	<nav class="pagination" aria-label="<?php esc_attr_e( 'Pages', 'academica' ); ?>">
		<div class="pagination__prev">
			<?php if ( $current > 1 ) : ?>
				<a class="pagination__link" href="<?php echo esc_url( get_previous_posts_page_link() ); ?>" rel="prev">&larr;&nbsp;<?php esc_html_e( 'Previous', 'academica' ); ?><span class="screen-reader-text"> <?php esc_html_e( 'page', 'academica' ); ?></span></a>
			<?php endif; ?>
		</div>
		<ul class="pagination__list">
			<?php foreach ( $links as $link ) : ?>
				<li class="pagination__item"><?php echo $link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core paginate_links() output. ?></li>
			<?php endforeach; ?>
		</ul>
		<div class="pagination__next">
			<?php if ( $current < $total ) : ?>
				<a class="pagination__link" href="<?php echo esc_url( get_next_posts_page_link() ); ?>" rel="next"><?php esc_html_e( 'Next', 'academica' ); ?><span class="screen-reader-text"> <?php esc_html_e( 'page', 'academica' ); ?></span>&nbsp;&rarr;</a>
			<?php endif; ?>
		</div>
	</nav>
	<?php
}
endif;

if ( ! function_exists( 'academica_archive_header' ) ) :
/**
 * Archive heading: a small label ("Category", "Tag"...) above the title, and the description.
 */
function academica_archive_header() {
	$label = '';
	$title = '';

	if ( is_category() ) {
		$label = __( 'Category', 'academica' );
		$title = single_cat_title( '', false );
	} elseif ( is_tag() ) {
		$label = __( 'Tag', 'academica' );
		$title = single_tag_title( '', false );
	} elseif ( is_tax() ) {
		$tax   = get_taxonomy( get_queried_object()->taxonomy );
		$label = $tax ? $tax->labels->singular_name : '';
		$title = single_term_title( '', false );
	} elseif ( is_author() ) {
		$label = __( 'Author', 'academica' );
		$title = get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
	} elseif ( is_day() ) {
		$label = __( 'Archive', 'academica' );
		$title = get_the_date();
	} elseif ( is_month() ) {
		$label = __( 'Archive', 'academica' );
		$title = get_the_date( 'F Y' );
	} elseif ( is_year() ) {
		$label = __( 'Archive', 'academica' );
		$title = get_the_date( 'Y' );
	} elseif ( is_post_type_archive() ) {
		$title = post_type_archive_title( '', false );
	} else {
		$title = __( 'Archives', 'academica' );
	}

	echo '<div class="archive-header">';
	if ( $label ) {
		echo '<p class="archive-header__label">' . esc_html( $label ) . '</p>';
	}
	echo '<h1 class="title-header">' . esc_html( $title ) . '</h1>';
	$description = get_the_archive_description();
	if ( $description ) {
		echo '<div class="archive-header__description">' . wp_kses_post( $description ) . '</div>';
	}
	echo '</div>';
}
endif;

/**
 * Tag cloud: every tag the same readable size (styled as small chips in style.css).
 *
 * @param array $args Tag cloud arguments.
 * @return array
 */
function academica_tag_cloud_args( $args ) {
	$args['smallest'] = 16;
	$args['largest']  = 16;
	$args['unit']     = 'px';
	return $args;
}
add_filter( 'widget_tag_cloud_args', 'academica_tag_cloud_args' );

/**
 * Post layout choices, stored in the `_academica_post_layout` post meta.
 *
 * @return array Value => label.
 */
function academica_post_layout_choices() {
	/**
	 * Filters the Post Layout choices (block editor panel and Classic Editor box).
	 *
	 * The value is saved in the `_academica_post_layout` post meta. The theme
	 * lays out its own four values; an added value shows like "Default" unless
	 * the plugin that adds it also handles the layout.
	 *
	 * @since 3.1.0
	 *
	 * @param array $choices Value => label.
	 */
	return (array) apply_filters(
		'academica_post_layout_choices',
		array(
			''             => __( 'Default', 'academica' ),
			'sidebars'     => __( 'Both sidebars', 'academica' ),
			'column-right' => __( 'Left sidebar only', 'academica' ),
			'column-full'  => __( 'No sidebars', 'academica' ),
		)
	);
}

/**
 * Sanitizes a post layout value.
 *
 * @param string $value Layout value.
 * @return string
 */
function academica_sanitize_post_layout( $value ) {
	return array_key_exists( (string) $value, academica_post_layout_choices() ) ? (string) $value : '';
}

/**
 * Registers the post layout meta so the block editor can read and save it.
 */
function academica_register_post_layout_meta() {
	register_post_meta(
		'post',
		'_academica_post_layout',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'academica_sanitize_post_layout',
			'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
}
add_action( 'init', 'academica_register_post_layout_meta' );

/**
 * Describes what "Default" means right now, from the Customizer settings.
 *
 * @return string
 */
function academica_post_layout_default_text() {
	if ( 'modern' === academica_blog_style() && ! get_theme_mod( 'academica_article_sidebars', false ) ) {
		return __( 'Default follows Customize > Blog Options. Right now posts show no sidebars.', 'academica' );
	}
	return __( 'Default follows Customize > Blog Options. Right now posts show the sidebars that have widgets.', 'academica' );
}

/**
 * Adds the Post Layout panel to the block editor sidebar.
 */
function academica_post_layout_editor_panel() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'post' !== $screen->post_type ) {
		return;
	}
	$choices = array();
	foreach ( academica_post_layout_choices() as $value => $label ) {
		$choices[] = array( 'value' => $value, 'label' => $label );
	}
	wp_enqueue_script(
		'academica-post-layout',
		get_template_directory_uri() . '/js/editor-post-layout.js',
		array( 'wp-plugins', 'wp-editor', 'wp-components', 'wp-data', 'wp-element', 'wp-i18n' ),
		academica_asset_version( 'js/editor-post-layout.js' ),
		true
	);
	wp_add_inline_script(
		'academica-post-layout',
		'window.academicaPostLayout = ' . wp_json_encode(
			array(
				'title'   => __( 'Post Layout', 'academica' ),
				'choices' => $choices,
				'help'    => academica_post_layout_default_text(),
			)
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'academica_post_layout_editor_panel' );

/**
 * Adds the Post Layout box to the Classic Editor only; the block editor uses the sidebar panel.
 */
function academica_add_meta_box() {
	add_meta_box(
		'academica_post_layout',
		__( 'Post Layout', 'academica' ),
		'academica_meta_box_post_layout',
		'post',
		'side',
		'low',
		array( '__back_compat_meta_box' => true )
	);
}
add_action( 'add_meta_boxes', 'academica_add_meta_box' );

/**
 * Displays the post layout choices in the Classic Editor.
 *
 * @param WP_Post $post Current post.
 */
function academica_meta_box_post_layout( $post ) {
	$selected = get_post_meta( $post->ID, '_academica_post_layout', true );
	wp_nonce_field( 'academica_post_layout', 'academica_post_layout_nonce' );
	?>
	<fieldset>
		<legend class="screen-reader-text"><?php esc_html_e( 'Post Layout', 'academica' ); ?></legend>
		<?php foreach ( academica_post_layout_choices() as $value => $label ) : ?>
			<p><label><input type="radio" name="academica_post_layout" value="<?php echo esc_attr( $value ); ?>" <?php checked( $selected, $value ); ?> /> <?php echo esc_html( $label ); ?></label></p>
		<?php endforeach; ?>
		<p class="description"><?php echo esc_html( academica_post_layout_default_text() ); ?></p>
	</fieldset>
	<?php
}

/**
 * Saves the post layout from the Classic Editor.
 *
 * @param int $post_id Post ID.
 */
function academica_save_post( $post_id ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| ! isset( $_POST['academica_post_layout'], $_POST['academica_post_layout_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( $_POST['academica_post_layout_nonce'] ), 'academica_post_layout' )
		|| ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$layout = academica_sanitize_post_layout( sanitize_key( wp_unslash( $_POST['academica_post_layout'] ) ) );
	if ( $layout ) {
		update_post_meta( $post_id, '_academica_post_layout', $layout );
	} else {
		delete_post_meta( $post_id, '_academica_post_layout' );
	}
}
add_action( 'save_post', 'academica_save_post' );


if ( ! function_exists( 'academica_get_breadcrumbs' ) ) :
/**
 * Breadcrumb trail for the current view.
 *
 * @return array List of array( 'label' => string, 'url' => string|'' ); the last item is the current page.
 */
function academica_get_breadcrumbs() {
	if ( is_front_page() ) {
		return array();
	}

	$items = array(
		array(
			'label' => __( 'Home', 'academica' ),
			'url'   => home_url( '/' ),
		),
	);
	$add   = function ( $label, $url = '' ) use ( &$items ) {
		$items[] = array(
			'label' => wp_strip_all_tags( (string) $label ),
			'url'   => $url,
		);
	};

	// Link to the posts page (e.g. "News") for anything blog-related.
	$posts_page = (int) get_option( 'page_for_posts' );
	$add_news_menu_item = function () use ( $add, $posts_page ) {
		if ( $posts_page && 'page' === get_option( 'show_on_front' ) ) {
			$add( get_the_title( $posts_page ), get_permalink( $posts_page ) );
		}
	};

	if ( is_home() ) {
		$add( $posts_page ? get_the_title( $posts_page ) : __( 'Latest news', 'academica' ) );

	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( is_category() || is_tag() ) {
			$add_news_menu_item();
		} elseif ( $term && ! empty( $term->taxonomy ) ) {
			$tax = get_taxonomy( $term->taxonomy );
			$pto = $tax && ! empty( $tax->object_type[0] ) ? get_post_type_object( $tax->object_type[0] ) : null;
			if ( $pto && $pto->has_archive ) {
				$add( $pto->labels->name, get_post_type_archive_link( $pto->name ) );
			}
		}
		if ( $term && ! empty( $term->parent ) ) {
			foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, $term->taxonomy );
				if ( $ancestor && ! is_wp_error( $ancestor ) ) {
					$add( $ancestor->name, get_term_link( $ancestor ) );
				}
			}
		}
		$add( single_term_title( '', false ) );

	} elseif ( is_post_type_archive() ) {
		$add( post_type_archive_title( '', false ) );

	} elseif ( is_author() ) {
		$add_news_menu_item();
		$add( get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) ) );

	} elseif ( is_date() ) {
		$add_news_menu_item();
		if ( is_day() || is_month() ) {
			$add( get_the_date( 'Y' ), get_year_link( get_the_date( 'Y' ) ) );
		}
		if ( is_day() ) {
			$add( get_the_date( 'F' ), get_month_link( get_the_date( 'Y' ), get_the_date( 'm' ) ) );
		}
		$add( is_day() ? get_the_date() : ( is_month() ? get_the_date( 'F' ) : get_the_date( 'Y' ) ) );

	} elseif ( is_attachment() ) {
		$parent = (int) wp_get_post_parent_id( get_the_ID() );
		if ( $parent ) {
			$add( get_the_title( $parent ), get_permalink( $parent ) );
		}
		$add( get_the_title() );

	} elseif ( is_singular( 'post' ) ) {
		$add_news_menu_item();
		$cats = get_the_category();
		if ( $cats ) {
			$add( $cats[0]->name, get_category_link( $cats[0] ) );
		}
		$add( get_the_title() );

	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor_id ) {
			$add( get_the_title( $ancestor_id ), get_permalink( $ancestor_id ) );
		}
		$add( get_the_title() );

	} elseif ( is_singular() ) {
		// Custom post types (events, people...): link to their archive when they have one.
		$pto = get_post_type_object( get_post_type() );
		if ( $pto && $pto->has_archive ) {
			$add( $pto->labels->name, get_post_type_archive_link( $pto->name ) );
		}
		$add( get_the_title() );

	} elseif ( is_search() ) {
		$add( __( 'Search results', 'academica' ) );

	} elseif ( is_404() ) {
		$add( __( 'Page not found', 'academica' ) );
	}

	$paged = (int) get_query_var( 'paged' );
	if ( $paged > 1 && count( $items ) > 1 ) {
		/* translators: %d: page number. */
		$items[ count( $items ) - 1 ]['label'] .= ' ' . sprintf( __( '(page %d)', 'academica' ), $paged );
	}

	/**
	 * Filters the breadcrumb trail.
	 *
	 * @since 2.1.0
	 *
	 * @param array $items Items, each array( 'label' => string, 'url' => string ). The last one is the current page.
	 */
	return apply_filters( 'academica_breadcrumbs', $items );
}
endif;

if ( ! function_exists( 'academica_breadcrumbs' ) ) :
/**
 * Prints the breadcrumb trail as a list inside a labelled navigation landmark.
 */
function academica_breadcrumbs() {
	$items = academica_get_breadcrumbs();
	if ( count( $items ) < 2 ) {
		return;
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'academica' ) . '"><ol class="breadcrumbs__list">';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $item ) {
		echo '<li class="breadcrumbs__item">';
		if ( $i === $last || empty( $item['url'] ) ) {
			echo '<span' . ( $i === $last ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['label'] ) . '</span>';
		} else {
			echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}
endif;

/**
 * Outputs footer text
 */
function academica_the_footer_text( $date_fmt = 'Y', $echo = true ) {

	// Theme credit: brand names as link text (no keywords), pointing to the Theme URI and
	// Author URI from style.css, as WordPress.org requires. nofollow, like the other
	// WPZOOM themes: footer links spread across many sites shouldn't pass ranking signals.
	$text = sprintf(
		/* translators: 1: link to the Academica theme page, 2: link to WPZOOM. */
		__( '%1$s by %2$s', 'academica' ),
		'<a href="' . esc_url( 'https://www.wpzoom.com/themes/academica/?utm_source=academica-lite&utm_medium=theme&utm_campaign=academica-lite-footer' ) . '" rel="nofollow">' . esc_html__( 'Academica Theme', 'academica' ) . '</a>',
		'<a href="' . esc_url( 'https://www.wpzoom.com/' ) . '" rel="nofollow">WPZOOM</a>'
	);

	/**
	 * Filters the theme credit in the footer bar.
	 *
	 * @since 2.1.0
	 *
	 * @param string $text Credit HTML.
	 */
	$html = apply_filters( 'academica_the_footer_text', $text );

	if ( $echo ) {
		echo $html;
	}
	return $html;
}



/**
 * Admin styles: the review notice (all admin screens) and the Widgets screen fonts.
 *
 * @param string $hook Current admin page.
 */
if (!function_exists('academica_admin_scripts')) {
    function academica_admin_scripts($hook) {
        $theme_version = wp_get_theme( get_template() )->get( 'Version' );

        if ('widgets.php' === $hook) {
            wp_enqueue_style('academica-admin', get_template_directory_uri() . '/inc/admin/admin.css', array(), $theme_version);
        }


    }
}
add_action('admin_enqueue_scripts', 'academica_admin_scripts');


/**
 * Theme dashboard (Academica menu), recommended plugins and admin notices.
 */
if (is_admin()) {
    require_once get_template_directory() . '/inc/admin-notice.php';
    require_once get_template_directory() . '/inc/theme-info-page.php';
    require_once get_template_directory() . '/inc/recommended-plugins.php';

    if (current_user_can( 'manage_options' ) ) {
        require_once(get_template_directory() . '/inc/admin/academica-notices.php');
        require_once(get_template_directory() . '/inc/admin/notice-review.php');

    }

}

/**
 * Sanitize content display setting
 */
if (!function_exists('academica_sanitize_content_display')) {
    function academica_sanitize_content_display($input) {
        $valid_options = array('excerpt', 'full');
        return in_array($input, $valid_options) ? $input : 'excerpt';
    }
}

/**
 * Sanitize font stack setting
 */
if (!function_exists('academica_sanitize_font_stack')) {
    function academica_sanitize_font_stack($input) {
        return array_key_exists( $input, academica_get_font_stacks() ) ? $input : 'system-ui';
    }
}

/**
 * Get available font stacks (based on Modern Font Stacks)
 * @see https://github.com/system-fonts/modern-font-stacks
 */
if (!function_exists('academica_get_font_stacks')) {
    function academica_get_font_stacks() {
        return array(
            'system-ui'     => 'system-ui, sans-serif',
            // Bundled with the theme (assets/fonts, declared in theme.json); no outside requests.
            'inter'         => 'Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
            'atkinson'      => '"Atkinson Hyperlegible Next", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
            'transitional'  => 'Charter, "Bitstream Charter", "Sitka Text", Cambria, serif',
            'humanist'      => 'Seravek, "Gill Sans Nova", Ubuntu, Calibri, "DejaVu Sans", source-sans-pro, sans-serif',
            'geometric'     => 'Avenir, "Avenir Next LT Pro", Montserrat, Corbel, "URW Gothic", source-sans-pro, sans-serif',
            'classical'     => 'Optima, Candara, "Noto Sans", source-sans-pro, sans-serif',
            'neo-grotesque' => 'Inter, Roboto, "Helvetica Neue", "Arial Nova", Nimbus Sans, Arial, sans-serif',
            'monospace'     => '"SF Mono", Monaco, "Cascadia Code", "Roboto Mono", Consolas, "Courier New", monospace',
            'industrial'    => 'Bahnschrift, "DIN Alternate", "Franklin Gothic Medium", "Nimbus Sans Narrow", sans-serif-condensed, sans-serif',
            'rounded'       => 'ui-rounded, "Hiragino Maru Gothic ProN", Quicksand, Comfortaa, Manjari, "Arial Rounded MT", "Arial Rounded MT Bold", Calibri, source-sans-pro, sans-serif',
            'slab-serif'    => 'Rockwell, "Rockwell Nova", "Roboto Slab", "DejaVu Serif", "Sitka Small", serif',
        );
    }
}