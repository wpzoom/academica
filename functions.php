<?php
/**
 * @package Academica
 */

if ( ! isset( $content_width ) )
	$content_width = 600; // pixels

/* Customizer */
require get_template_directory() . '/inc/customizer/bootstrap.php';
require get_template_directory() . '/inc/social-menu.php';
require get_template_directory() . '/inc/customizer/color-schemes.php';
require get_template_directory() . '/inc/customizer/footer.php';
require get_template_directory() . '/inc/back-to-top.php';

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

	// Block Editor Color Palette: follows the Customizer colours (and the chosen scheme).
	// Existing slugs are kept so colours already used in content keep working.
	$academica_accent = sanitize_hex_color( get_theme_mod( 'academica-accent-color', '#1b4f8f' ) );
	$academica_header = sanitize_hex_color( get_theme_mod( 'header-background-color', '#1b4f8f' ) );
	$academica_text   = sanitize_hex_color( get_theme_mod( 'academica-body-text-color', '#0b0c0c' ) );
	add_theme_support( 'editor-color-palette', array(
		array(
			'name'  => __( 'Accent', 'academica' ),
			'slug'  => 'primary-blue',
			'color' => $academica_accent ? $academica_accent : '#1b4f8f',
		),
		array(
			'name'  => __( 'Header', 'academica' ),
			'slug'  => 'header',
			'color' => $academica_header ? $academica_header : '#1b4f8f',
		),
		array(
			'name'  => __( 'Text', 'academica' ),
			'slug'  => 'dark-gray',
			'color' => $academica_text ? $academica_text : '#0b0c0c',
		),
		array(
			'name'  => __( 'Grey', 'academica' ),
			'slug'  => 'light-gray',
			'color' => '#505a5f',
		),
		array(
			'name'  => __( 'Light grey panel', 'academica' ),
			'slug'  => 'light-panel',
			'color' => '#f3f2f1',
		),
		array(
			'name'  => __( 'White', 'academica' ),
			'slug'  => 'white',
			'color' => '#ffffff',
		),
	) );

	// Block Editor Font Sizes
	add_theme_support( 'editor-font-sizes', array(
		array(
			'name' => __( 'Small', 'academica' ),
			'size' => 14,
			'slug' => 'small'
		),
		array(
			'name' => __( 'Regular', 'academica' ),
			'size' => 16,
			'slug' => 'regular'
		),
		array(
			'name' => __( 'Large', 'academica' ),
			'size' => 18,
			'slug' => 'large'
		),
		array(
			'name' => __( 'Extra Large', 'academica' ),
			'size' => 24,
			'slug' => 'extra-large'
		),
	) );

	// Custom Background
	add_theme_support( 'custom-background' );

	// Custom Menus
	add_image_size( 'academica-card', 720, 450, true );

	register_nav_menus( array(
		'primary' => __( 'Top Menu', 'academica' ),
		'footer'       => __( 'Footer Menu (copyright bar)', 'academica' ),
		'footer-links' => __( 'Footer Quick Links', 'academica' ),
		'social'       => __( 'Social Links Menu', 'academica' ),
	) );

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
 * Enqueues scripts and styles
 */
function academica_enqueue_scripts() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'academica-style', get_stylesheet_uri(), array(), $theme_version );

	wp_enqueue_style( 'academica-patterns', get_template_directory_uri() . '/css/patterns.css', array( 'academica-style' ), $theme_version );


	wp_enqueue_script( 'academica-navigation', get_template_directory_uri() . '/js/navigation.js', array(), $theme_version, true );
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
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => __( 'Sidebar: Right', 'academica' ),
		'id'            => 'sidebar-2',
		'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer', 'academica' ),
		'id'            => 'sidebar-3',
		'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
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
	$args['title_reply'] = __( 'Leave a comment', 'academica' );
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
	if ( has_excerpt() && ! is_attachment() ) {
		$output .= academica_continue_reading_link();
	}
	return $output;
}
add_filter( 'get_the_excerpt', 'academica_custom_excerpt_more' );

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
 * Blog style: "classic" (list with sidebars) or "modern" (card grid + centred articles).
 *
 * @return string
 */
function academica_blog_style() {
	$style = get_theme_mod( 'academica_blog_style', 'classic' );
	return in_array( $style, array( 'classic', 'modern' ), true ) ? $style : 'classic';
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
 * Extra body classes for the modern blog views.
 *
 * @param array $classes Body classes.
 * @return array
 */
function academica_blog_style_body_class( $classes ) {
	if ( academica_is_grid_view() ) {
		$classes[] = 'academica-grid-view';
	}
	if ( academica_is_article_view() ) {
		$classes[] = 'academica-article-view';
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

	// Modern blog style: full-width news grid and centred articles, no sidebars.
	if ( academica_is_grid_view() || academica_is_article_view() ) {
		return array( 'column-full' );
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
 * Displays navigation to next/previous pages when applicable.
*/
function academica_content_nav() {
	global $wp_query;

	if ( $wp_query->max_num_pages > 1 ) : ?>

<div class="navigation clearfix">
	<h3 class="assistive-text">
		<?php _e( 'Post navigation', 'academica' ); ?>
	</h3>
	<span class="nav-previous"><?php next_posts_link( __( '<span class="meta-nav">&larr;</span> Older posts', 'academica' ) ); ?>
	</span> <span class="nav-next"><?php previous_posts_link( __( 'Newer posts <span class="meta-nav">&rarr;</span>', 'academica' ) ); ?>
	</span>
</div>
<!-- end .navigation -->
<?php endif;
}
endif;

/**
 * Adds the post layout meta box
 */
function academica_add_meta_box() {
	add_meta_box( 'academica_post_layout', __( 'Post Layout', 'academica' ), 'academica_meta_box_post_layout', 'post', 'side', 'low' );
}
add_action( 'add_meta_boxes', 'academica_add_meta_box' );

/**
 * Displays the post layout dropdown field
 */
function academica_meta_box_post_layout() {
	global $post;

	$selected = get_post_meta( $post->ID, '_academica_post_layout', true );
	wp_nonce_field( 'academica_post_layout', 'academica_post_layout_nonce' ); ?>

<p>
	<label for="academica_post_layout"><?php _e( 'Choose layout for this post:', 'academica' ); ?>
	</label><br /> <select name="academica_post_layout"
		id="academica_post_layout">
		<option value="">
			<?php _e( 'Default', 'academica' ); ?>
		</option>
		<option value="column-right"
		<?php selected( $selected, 'column-right' ); ?>>
			<?php _e( 'Only Left Sidebar', 'academica' ); ?>
		</option>
		<option value="column-full"
		<?php selected( $selected, 'column-full' ); ?>>
			<?php _e( 'Full Width (no sidebars)', 'academica' ); ?>
		</option>
	</select>
</p>
<?php
}

/**
 * Updates or deletes post meta with the post layout selection
 *
 * @param int $post_id
 * @return int
 */
function academica_save_post( $post_id ){
	if ( ( ! defined( 'DOING_AUTOSAVE' ) || ! DOING_AUTOSAVE )
		&& current_user_can( 'edit_post', $post_id )
		&& isset( $_POST['academica_post_layout'] )
		&& check_admin_referer( 'academica_post_layout', 'academica_post_layout_nonce' ) ) {

		if ( in_array( $_POST['academica_post_layout'], array( 'column-right', 'column-full' ) ) )
			update_post_meta( $post_id, '_academica_post_layout', $_POST['academica_post_layout'] );
		else
			delete_post_meta( $post_id, '_academica_post_layout' );
	}
	return $post_id;
}
add_action( 'save_post', 'academica_save_post' );


if ( ! function_exists( 'academica_breadcrumbs' ) ) :
/**
 * Displays a breadcrumb navigation
*/
function academica_breadcrumbs() {

	if ( !is_home() && !is_front_page() ) {

		$sep = ' &raquo; ';
		$before = '<span class="current">';
		$after = '</span>';

		echo '<a href="' . esc_url( home_url() ) . '">' . __( 'Home', 'academica' ) . '</a>' . $sep;

		if ( is_category() ) {
			global $wp_query;

			$cat = get_category( $wp_query->get_queried_object()->term_id );

			if ( $cat->parent ) {
				$cat_parents = get_category_parents( get_category( $cat->parent ), true, $sep );

				if ( ! is_wp_error( $cat_parents ) && 0 < $cat->parent ) {
					echo $cat_parents;
				}
			}

			echo $before . single_cat_title() . $after;

		} elseif ( is_day() ) {
			echo '<a href="' . get_year_link( get_the_time( 'Y' ) ) . '">' . get_the_time( 'Y' ) . '</a>' . $sep;
			echo '<a href="' . get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) ) . '">' . get_the_time( 'F' ) . '</a>' . $sep;
			echo $before . get_the_time( 'd' ) . $after;

		} elseif ( is_month() ) {
			echo '<a href="' . get_year_link( get_the_time('Y' ) ) . '">' . get_the_time( 'Y' ) . '</a>' . $sep;
			echo $before . get_the_time( 'F' ) . $after;

		} elseif ( is_year() ) {
			echo $before . get_the_time( 'Y' ) . $after;

		} elseif ( is_single() ) {
			if ( is_attachment() ) {
				global $post;
				echo '<a href="' . get_permalink( $post->post_parent ) . '">' . get_the_title( $post->post_parent ) . '</a>' . $sep . $before . get_the_title() . $after;
			} else {
				$cat = get_the_category();
				$cat = $cat[0];
				$cat_parents = get_category_parents( $cat, true, $sep );

				if ( ! is_wp_error( $cat_parents ) )
					echo $cat_parents . $before . get_the_title() . $after;
			}

		} elseif ( is_page() ) {
			global $post;
			if ( $post->post_parent ) {
				$parent_id  = $post->post_parent;
				$parent_links = array();
				while ( $parent_id ) {
					$page = get_page( $parent_id );
					$parent_links[] = '<a href="' . get_permalink( $page->ID ) . '">' . get_the_title( $page->ID ) . '</a>';
					$parent_id  = $page->post_parent;
				}
				echo implode( $sep, array_reverse( $parent_links ) ) . $sep;
			}
			echo $before . get_the_title() . $after;

		} elseif ( is_search() ) {
			echo $before . sprintf( __( 'Search results for &#39;%s&#39;', 'academica' ), get_search_query() ) . $after;

		} elseif ( is_tag() ) {
			echo $before . sprintf( __( 'Posts tagged &#39;%s&#39;', 'academica' ), single_tag_title( '', false ) ) . $after;

		} elseif ( is_author() ) {
			global $author;
			echo $before . sprintf( __( 'Articles posted by %s', 'academica' ), get_userdata( $author )->display_name ) . $after;

		} elseif ( is_404() ) {
			echo $before . __( 'Error 404', 'academica' ) . $after;
		}

		if ( get_query_var( 'paged' ) ) {
			echo ' (' . sprintf( __( 'Page %s', 'academica' ), get_query_var( 'paged' ) ) . ')';
		}
	}
}
endif;

/**
 * Outputs footer text
 */
function academica_the_footer_text( $date_fmt = 'Y', $echo = true ) {

	$text = sprintf(
		/* translators: %s: WPZOOM URL. */
		__( 'Academica WordPress Theme by <a href="%s" rel="nofollow">WPZOOM</a>', 'academica' ),
		'https://www.wpzoom.com'
	);

	$html = apply_filters( 'academica_the_footer_text', $text ) ;
	$html = apply_filters( 'academica_the_footer_text', $html, $text );

	if ( $echo ) {
		echo $html;
	}
	return $html;
}



/**
 * Include the TGM_Plugin_Activation class.
 */
require_once get_template_directory() . '/inc/class-tgm-plugin-activation.php';

add_action( 'tgmpa_register', 'academica_register_required_plugins' );
/**
 * Register the required plugins for this theme.
 *
 * The variable passed to tgmpa_register_plugins() should be an array of plugin
 * arrays.
 *
 * This function is hooked into tgmpa_init, which is fired within the
 * TGM_Plugin_Activation class constructor.
 */
function academica_register_required_plugins() {
    /*
     * Array of plugin arrays. Required keys are name and slug.
     * If the source is NOT from the .org repo, then source is also required.
     */
    $plugins = array(

        // This is an example of how to include a plugin from the WordPress Plugin Repository.
        array(
            'name'      => 'Social Icons Widget by WPZOOM',
            'slug'      => 'social-icons-widget-by-wpzoom',
            'required'  => false,
        ),

    );

    /*
     * Array of configuration settings. Amend each line as needed.
     *
     * TGMPA will start providing localized text strings soon. If you already have translations of our standard
     * strings available, please help us make TGMPA even better by giving us access to these translations or by
     * sending in a pull-request with .po file(s) with the translations.
     *
     * Only uncomment the strings in the config array if you want to customize the strings.
     */
    $config = array(
        'id'           => 'academica',                 // Unique ID for hashing notices for multiple instances of TGMPA.
        'default_path' => '',                      // Default absolute path to bundled plugins.
        'menu'         => 'tgmpa-install-plugins', // Menu slug.
        'has_notices'  => true,                    // Show admin notices or not.
        'dismissable'  => true,                    // If false, a user cannot dismiss the nag message.
        'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
        'is_automatic' => false,                   // Automatically activate plugins after installation or not.
        'message'      => '',                      // Message to output right before the plugins table.

    );

    tgmpa( $plugins, $config );
}




/*
 * Fetch Theme Data & Options for About Page
 */

$academica_data = wp_get_theme('academica');
$academica_version = $academica_data['Version'];
$academica_options = get_option('academica_options');

if (!function_exists('academica_admin_scripts')) {
    function academica_admin_scripts($hook) {
        $theme_version = wp_get_theme()->get( 'Version' );

        if ('appearance_page_academica' === $hook || 'widgets.php' === $hook) {
            wp_enqueue_style('academica-admin', get_template_directory_uri() . '/inc/admin/admin.css', array(), $theme_version);
        }

        // Styles
        wp_enqueue_style(
            'academica-admin-review-notice',
            get_template_directory_uri() . '/inc/admin/admin-review-notice.css',
            array(),
            $theme_version
        );

    }
}
add_action('admin_enqueue_scripts', 'academica_admin_scripts');


if (is_admin()) {
    require_once('inc/admin/admin.php');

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
        $valid_options = array('system-ui', 'transitional', 'humanist', 'geometric', 'classical', 'neo-grotesque', 'monospace', 'industrial', 'rounded', 'slab-serif');
        return in_array($input, $valid_options) ? $input : 'system-ui';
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