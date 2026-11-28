<?php
/**
 * Recommended plugins: the list, a one-click installer and the "Recommended Plugins" page
 * under the Academica admin menu.
 *
 * @package Academica
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugins recommended for Academica, all from WordPress.org.
 *
 * Ratings (0-100) and active installs are shown on the cards; icons are the plugins'
 * own icons on WordPress.org.
 *
 * @return array
 */
function academica_recommended_plugins() {
	$plugins = array(
		array(
			'name'            => 'Inspiro Starter Sites',
			'slug'            => 'inspiro-starter-sites',
			'description'     => __( 'Imports the Academica Lite demo (the pages, posts, menus and widgets of a school website) so you can start from a finished site.', 'academica' ),
			'thumbnail'       => 'https://ps.w.org/inspiro-starter-sites/assets/icon-256x256.png?rev=3243832',
			'category'        => __( 'Demo Import', 'academica' ),
			'rating'          => 100,
			'active_installs' => 10000,
		),
		array(
			'name'            => 'WPZOOM Forms',
			'slug'            => 'wpzoom-forms',
			'description'     => __( 'Simple contact forms built with blocks, for your Contact or Admissions page.', 'academica' ),
			'thumbnail'       => 'https://ps.w.org/wpzoom-forms/assets/icon-256x256.png?rev=2938926',
			'category'        => __( 'Contact Form', 'academica' ),
			'rating'          => 100,
			'active_installs' => 10000,
		),
		array(
			'name'            => 'Social Icons & Share Buttons',
			'slug'            => 'social-icons-widget-by-wpzoom',
			'description'     => __( 'Icons linking to your school\'s social media in the header, footer or sidebar, plus share buttons for news posts.', 'academica' ),
			'thumbnail'       => 'https://ps.w.org/social-icons-widget-by-wpzoom/assets/icon-256x256.gif?rev=3706100',
			'category'        => __( 'Social Media', 'academica' ),
			'rating'          => 98,
			'active_installs' => 90000,
		),
		array(
			'name'            => 'Instagram Feeds',
			'slug'            => 'instagram-widget-by-wpzoom',
			'description'     => __( 'Show your school\'s latest Instagram photos and videos in the sidebar, footer or on any page.', 'academica' ),
			'thumbnail'       => 'https://ps.w.org/instagram-widget-by-wpzoom/assets/icon-256x256.gif?rev=3710657',
			'category'        => __( 'Social Media', 'academica' ),
			'rating'          => 86,
			'active_installs' => 50000,
			'optional'        => true,
		),
		array(
			'name'            => 'WPBruiser Security',
			'slug'            => 'goodbye-captcha',
			'description'     => __( 'Stops spam on your forms and comments without a CAPTCHA, and protects the login page. No outside service.', 'academica' ),
			'thumbnail'       => 'https://ps.w.org/goodbye-captcha/assets/icon.svg?rev=3751497',
			'category'        => __( 'Security & Anti-Spam', 'academica' ),
			'rating'          => 92,
			'active_installs' => 10000,
			'optional'        => true,
		),
		array(
			'name'            => 'Yamidoo',
			'slug'            => 'yamidoo',
			'description'     => __( 'An AI chat that answers parents\' and students\' questions from your own pages, and hands off to your staff when needed.', 'academica' ),
			'thumbnail'       => 'https://ps.w.org/yamidoo/assets/icon-256x256.png?rev=3688202',
			'category'        => __( 'AI Chat', 'academica' ),
			'rating'          => 0,
			'active_installs' => 0,
			'optional'        => true,
		),
	);

	// WPZOOM AI Connect needs the Abilities API (WordPress 6.9+), so it is only offered where it can run.
	if ( function_exists( 'wp_register_ability' ) ) {
		$plugins[] = array(
			'name'            => 'WPZOOM AI Connect',
			'slug'            => 'wpzoom-ai-connect',
			'description'     => __( 'Edit your site by chatting with Claude or ChatGPT: change pages, colors and layouts, or turn the demo into your own school website.', 'academica' ),
			'thumbnail'       => 'https://ps.w.org/wpzoom-ai-connect/assets/icon.svg?rev=3787541',
			'category'        => __( 'AI', 'academica' ),
			'rating'          => 0,
			'active_installs' => 0,
			'optional'        => true,
		);
	}

	return $plugins;
}

/**
 * Main file of an installed plugin (e.g. "wpzoom-forms/wpzoom-forms.php"), or '' when it is not installed.
 *
 * @param string $slug Plugin folder name.
 * @return string
 */
function academica_get_plugin_file( $slug ) {
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	foreach ( array_keys( get_plugins() ) as $file ) {
		if ( 0 === strpos( $file, $slug . '/' ) ) {
			return $file;
		}
	}

	return '';
}

/**
 * Whether a recommended plugin is active.
 *
 * @param string $slug Plugin folder name.
 * @return bool
 */
function academica_is_plugin_active( $slug ) {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	$file = academica_get_plugin_file( $slug );

	return $file && is_plugin_active( $file );
}

/**
 * Install (from WordPress.org) and activate a plugin.
 *
 * @param string $slug Plugin folder name on WordPress.org.
 * @return true|WP_Error
 */
function academica_install_and_activate_plugin( $slug ) {
	if ( ! current_user_can( 'install_plugins' ) || ! current_user_can( 'activate_plugins' ) ) {
		return new WP_Error( 'academica_no_permission', __( 'You do not have permission to install plugins.', 'academica' ) );
	}

	$file = academica_get_plugin_file( $slug );

	if ( ! $file ) {
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/misc.php';

		$api = plugins_api(
			'plugin_information',
			array(
				'slug'   => $slug,
				'fields' => array( 'sections' => false ),
			)
		);

		if ( is_wp_error( $api ) ) {
			return $api;
		}

		// Translations would be fetched after the install and print output into the AJAX response.
		remove_action( 'upgrader_process_complete', array( 'Language_Pack_Upgrader', 'async_upgrade' ), 20 );

		$upgrader = new Plugin_Upgrader( new WP_Ajax_Upgrader_Skin() );
		$result   = $upgrader->install( $api->download_link );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		if ( true !== $result ) {
			return new WP_Error( 'academica_install_failed', __( 'The plugin could not be installed. Please install it from Plugins > Add New.', 'academica' ) );
		}

		wp_clean_plugins_cache();
		$file = academica_get_plugin_file( $slug );

		if ( ! $file ) {
			return new WP_Error( 'academica_install_failed', __( 'The plugin was installed but could not be found. Please activate it from the Plugins page.', 'academica' ) );
		}
	}

	if ( is_plugin_active( $file ) ) {
		return true;
	}

	$activated = activate_plugin( $file );

	return is_wp_error( $activated ) ? $activated : true;
}

/**
 * AJAX: install and activate one recommended plugin.
 *
 * @return void
 */
function academica_ajax_install_plugin() {
	check_ajax_referer( 'academica-install-plugin', 'security' );

	$slug    = isset( $_POST['slug'] ) ? sanitize_key( wp_unslash( $_POST['slug'] ) ) : '';
	$allowed = wp_list_pluck( academica_recommended_plugins(), 'slug' );

	if ( ! in_array( $slug, $allowed, true ) ) {
		wp_send_json_error( array( 'message' => __( 'This plugin is not on the recommended list.', 'academica' ) ) );
	}

	$result = academica_install_and_activate_plugin( $slug );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error( array( 'message' => wp_strip_all_tags( $result->get_error_message() ) ) );
	}

	wp_send_json_success( array( 'slug' => $slug ) );
}
add_action( 'wp_ajax_academica_install_plugin', 'academica_ajax_install_plugin' );

/**
 * Number of active installs, shortened (e.g. "50K+").
 *
 * @param int $installs Active installs.
 * @return string
 */
function academica_format_active_installs( $installs ) {
	if ( $installs >= 1000000 ) {
		return number_format_i18n( $installs / 1000000 ) . 'M+';
	}
	if ( $installs >= 1000 ) {
		return number_format_i18n( $installs / 1000 ) . 'K+';
	}
	return number_format_i18n( $installs ) . '+';
}

/**
 * Cards for a list of plugins.
 *
 * @param array $plugins Plugins from academica_recommended_plugins().
 * @return void
 */
function academica_plugin_cards( $plugins ) {
	foreach ( $plugins as $plugin ) {
		$slug      = $plugin['slug'];
		$active    = academica_is_plugin_active( $slug );
		$installed = (bool) academica_get_plugin_file( $slug );

		if ( $active ) {
			$label = __( 'Active', 'academica' );
		} elseif ( $installed ) {
			$label = __( 'Activate', 'academica' );
		} else {
			$label = __( 'Install & Activate', 'academica' );
		}
		?>
		<div class="section academica-plugin-item plugin-item-<?php echo esc_attr( $slug ); ?><?php echo $active ? ' plugin-item--active' : ''; ?>" data-slug="<?php echo esc_attr( $slug ); ?>">
			<div class="plugin-item-icon"><img width="80" height="80" src="<?php echo esc_url( $plugin['thumbnail'] ); ?>" alt="" loading="lazy" /></div>
			<div class="plugin-item-info">
				<h4><?php echo esc_html( $plugin['name'] ); ?></h4>
				<div class="plugin-badges">
					<span class="plugin-badge category"><?php echo esc_html( $plugin['category'] ); ?></span>
					<?php if ( empty( $plugin['optional'] ) ) : ?>
						<span class="plugin-badge recommended"><?php esc_html_e( 'Recommended', 'academica' ); ?></span>
					<?php endif; ?>
				</div>
				<a href="<?php echo esc_url( 'https://wordpress.org/plugins/' . $slug . '/' ); ?>" target="_blank" rel="noopener" class="plugin-view-details"><?php esc_html_e( 'View on wordpress.org', 'academica' ); ?></a>
				<?php if ( $plugin['rating'] > 0 || $plugin['active_installs'] > 0 ) : ?>
					<div class="plugin-stats">
						<?php if ( $plugin['rating'] > 0 ) : ?>
							<?php /* translators: %s: rating out of 5 */ ?>
							<span class="plugin-rating" title="<?php echo esc_attr( sprintf( __( '%s out of 5 stars', 'academica' ), number_format_i18n( $plugin['rating'] / 20, 1 ) ) ); ?>">
								<span class="dashicons dashicons-star-filled" aria-hidden="true"></span>
								<?php echo esc_html( number_format_i18n( $plugin['rating'] / 20, 1 ) ); ?>
							</span>
						<?php endif; ?>
						<?php if ( $plugin['active_installs'] > 0 ) : ?>
							<span class="plugin-installs" title="<?php esc_attr_e( 'Active installations', 'academica' ); ?>">
								<span class="dashicons dashicons-download" aria-hidden="true"></span>
								<?php echo esc_html( academica_format_active_installs( $plugin['active_installs'] ) ); ?>
							</span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<p class="about"><?php echo esc_html( $plugin['description'] ); ?></p>
				<p class="section_footer">
					<button type="button" class="button button-secondary js-academica-install-plugin"<?php disabled( $active ); ?>><?php echo esc_html( $label ); ?></button>
				</p>
				<p class="plugin-item-error" role="alert" hidden></p>
			</div>
		</div>
		<?php
	}
}

/**
 * Load the install script on the Recommended Plugins page.
 *
 * @param string $hook Current admin page.
 * @return void
 */
function academica_recommended_plugins_scripts( $hook ) {
	if ( 'academica-plugins' !== academica_current_admin_page( $hook ) ) {
		return;
	}

	$file = get_template_directory() . '/assets/admin/js/recommended-plugins.js';

	wp_enqueue_script( 'academica-recommended-plugins', get_template_directory_uri() . '/assets/admin/js/recommended-plugins.js', array( 'jquery' ), file_exists( $file ) ? filemtime( $file ) : wp_get_theme( get_template() )->get( 'Version' ), true );
	wp_localize_script(
		'academica-recommended-plugins',
		'academicaRecommendedPlugins',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'academica-install-plugin' ),
			'installing' => __( 'Installing...', 'academica' ),
			'active'     => __( 'Active', 'academica' ),
			'failed'     => __( 'Something went wrong. Please install the plugin from Plugins > Add New.', 'academica' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'academica_recommended_plugins_scripts' );

/**
 * The Recommended Plugins page.
 *
 * @return void
 */
function academica_display_plugins_page() {
	$all         = academica_recommended_plugins();
	$recommended = array_values( array_filter( $all, function ( $p ) { return empty( $p['optional'] ); } ) );
	$optional    = array_values( array_filter( $all, function ( $p ) { return ! empty( $p['optional'] ); } ) );
	$missing     = array_filter( $recommended, function ( $p ) { return ! academica_is_plugin_active( $p['slug'] ); } );
	?>
	<div class="wpz-onboard_wrapper academica-plugins-page">
		<div class="academica-admin-tabs">

			<?php academica_admin_page_header( 'plugins' ); ?>

			<div class="wpz-onboard_content-wrapper">
				<div class="wpz-onboard_content">
					<div class="wpz-onboard_content-main">

						<div class="theme-info-wrap">
							<div class="academica-plugins-header">
								<div>
									<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Recommended Plugins', 'academica' ); ?></h3>
									<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'Free plugins that add the demo importer, contact forms and social icons to Academica. Install the ones you need with one click.', 'academica' ); ?></p>
								</div>
								<?php if ( current_user_can( 'install_plugins' ) ) : ?>
									<button type="button" class="button button-primary js-academica-install-all"<?php disabled( empty( $missing ) ); ?>><?php esc_html_e( 'Install & Activate All', 'academica' ); ?></button>
								<?php endif; ?>
							</div>

							<div class="wpz-grid-wrap three academica-plugins-grid academica-plugins-recommended">
								<?php academica_plugin_cards( $recommended ); ?>
							</div>

							<?php if ( $optional ) : ?>
								<h3 class="wpz-onboard_content-main-title academica-plugins-optional-title"><?php esc_html_e( 'More from WPZOOM', 'academica' ); ?></h3>
								<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'More free plugins from the makers of Academica: Instagram feeds, spam protection and AI tools. Install only the ones you want.', 'academica' ); ?></p>
								<div class="wpz-grid-wrap three academica-plugins-grid">
									<?php academica_plugin_cards( $optional ); ?>
								</div>
							<?php endif; ?>
						</div>

					</div>
				</div>
			</div>

		</div>

		<?php academica_admin_page_footer(); ?>
	</div>
	<?php
}
