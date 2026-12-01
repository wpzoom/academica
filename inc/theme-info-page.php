<?php
/**
 * Theme dashboard: the "Academica" admin menu with the theme dashboard, the demo importer,
 * the recommended plugins and the Customizer.
 *
 * @package Academica
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Academica admin menu: a top-level "Academica" menu with the theme dashboard,
 * the demo importer, the recommended plugins and the Customizer.
 *
 * Registered before other admin_menu callbacks (priority 9) so the
 * Inspiro Starter Sites plugin can add its importer page to it.
 *
 * @return void
 */
function academica_theme_info_page() {
	// Graduation cap icon (SVG).
	$icon = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI+PHBhdGggZmlsbD0iYmxhY2siIGQ9Ik0xMiAzIDEgOC41IDEyIDE0bDktNC41VjE2aDJWOC41TDEyIDNabS03IDkuMnY0LjNjMCAxLjkgMy4xIDMuNSA3IDMuNXM3LTEuNiA3LTMuNXYtNC4zTDEyIDE1LjcgNSAxMi4yWiIvPjwvc3ZnPg==';

	add_menu_page( // phpcs:ignore WPThemeReview.PluginTerritory.NoAddAdminPages.add_menu_pages_add_menu_page
		esc_html__( 'Academica Theme Dashboard', 'academica' ),
		esc_html__( 'Academica', 'academica' ),
		'edit_theme_options',
		'academica',
		'academica_display_theme_page',
		$icon,
		59
	);

	add_submenu_page( // phpcs:ignore WPThemeReview.PluginTerritory.NoAddAdminPages.add_menu_pages_add_submenu_page
		'academica',
		esc_html__( 'Academica Theme Dashboard', 'academica' ),
		esc_html__( 'Theme Dashboard', 'academica' ),
		'edit_theme_options',
		'academica',
		'academica_display_theme_page'
	);

	// When Inspiro Starter Sites is active it adds this page itself (see academica_starter_sites_page_setup()).
	if ( ! academica_starter_sites_active() ) {
		add_submenu_page( // phpcs:ignore WPThemeReview.PluginTerritory.NoAddAdminPages.add_menu_pages_add_submenu_page
			'academica',
			esc_html__( 'Import Demo', 'academica' ),
			esc_html__( 'Import Demo', 'academica' ),
			'manage_options',
			'academica-demo',
			'academica_display_demo_page'
		);
	}

	add_submenu_page( // phpcs:ignore WPThemeReview.PluginTerritory.NoAddAdminPages.add_menu_pages_add_submenu_page
		'academica',
		esc_html__( 'Recommended Plugins', 'academica' ),
		esc_html__( 'Install Plugins', 'academica' ),
		'install_plugins',
		'academica-plugins',
		'academica_display_plugins_page'
	);

	add_submenu_page( // phpcs:ignore WPThemeReview.PluginTerritory.NoAddAdminPages.add_menu_pages_add_submenu_page
		'academica',
		esc_html__( 'Customize', 'academica' ),
		esc_html__( 'Customize', 'academica' ),
		'customize',
		'customize.php'
	);
}
add_action( 'admin_menu', 'academica_theme_info_page', 9 );

/**
 * Keep the Academica submenu in a fixed order: Dashboard, Import Demo, Recommended Plugins, Customize,
 * then anything plugins add.
 *
 * @return void
 */
function academica_sort_admin_submenu() {
	global $submenu;

	if ( empty( $submenu['academica'] ) ) {
		return;
	}

	$order = array(
		'academica'              => 0,
		'academica-demo'         => 1,
		'academica-plugins'      => 3,
		'customize.php'          => 4,
	);
	$items = array_values( $submenu['academica'] );

	usort(
		$items,
		function ( $a, $b ) use ( $order ) {
			$pa = isset( $order[ $a[2] ] ) ? $order[ $a[2] ] : 10;
			$pb = isset( $order[ $b[2] ] ) ? $order[ $b[2] ] : 10;
			return $pa - $pb;
		}
	);

	$submenu['academica'] = $items; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
}
add_action( 'admin_menu', 'academica_sort_admin_submenu', 1000 );

/**
 * The theme page used to live under Appearance (themes.php?page=academica). Send old links to the new place.
 *
 * @return void
 */
function academica_redirect_old_theme_page() {
	global $pagenow;

	if ( 'themes.php' === $pagenow && isset( $_GET['page'] ) && 'academica' === $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		wp_safe_redirect( admin_url( 'admin.php?page=academica' ) );
		exit;
	}
}
add_action( 'admin_page_access_denied', 'academica_redirect_old_theme_page' );

/**
 * Whether the Inspiro Starter Sites plugin (the demo importer) is active.
 *
 * @return bool
 */
function academica_starter_sites_active() {
	return defined( 'INSPIRO_STARTER_SITES_VERSION' );
}

/**
 * Put the Inspiro Starter Sites importer under the Academica menu, as "Import Demo".
 *
 * @param array $setup Page settings from the plugin.
 * @return array
 */
function academica_starter_sites_page_setup( $setup ) {
	return array_merge(
		(array) $setup,
		array(
			'parent_slug' => 'academica',
			'page_title'  => esc_html__( 'Import Demo', 'academica' ),
			'menu_title'  => esc_html__( 'Import Demo', 'academica' ),
			'capability'  => 'manage_options',
			'menu_slug'   => 'academica-demo',
		)
	);
}
add_filter( 'inspiro_starter_sites/plugin_page_setup', 'academica_starter_sites_page_setup', 20 );

/**
 * Show the importer inside the Academica page layout (header, tabs, footer).
 *
 * @return callable
 */
function academica_starter_sites_page_callback() {
	return 'academica_display_demo_page';
}
add_filter( 'inspiro_starter_sites/plugin_page_display_callback_function', 'academica_starter_sites_page_callback', 20 );

/**
 * Install and activate Inspiro Starter Sites from wordpress.org (Import Demo page button).
 *
 * @return void
 */
function academica_install_starter_sites() {
	check_ajax_referer( 'academica-install-starter-sites', 'security' );

	$result = academica_install_and_activate_plugin( 'inspiro-starter-sites' );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error( array( 'message' => wp_strip_all_tags( $result->get_error_message() ) ) );
	}

	wp_send_json_success( array( 'redirect' => admin_url( 'admin.php?page=academica-demo' ) ) );
}
add_action( 'wp_ajax_academica_install_starter_sites', 'academica_install_starter_sites' );

/**
 * Whether Academica Companion can be offered: installed already, or listed on WordPress.org
 * (checked once every 12 hours).
 *
 * @return bool
 */
function academica_companion_available() {
	if ( function_exists( 'academica_get_plugin_file' ) && academica_get_plugin_file( 'academica-companion' ) ) {
		return true;
	}
	$listed = get_transient( 'academica_companion_on_wporg' );
	if ( false === $listed ) {
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		$api    = plugins_api( 'plugin_information', array( 'slug' => 'academica-companion', 'fields' => array( 'sections' => false ) ) );
		$listed = is_wp_error( $api ) ? 'no' : 'yes';
		set_transient( 'academica_companion_on_wporg', $listed, 12 * HOUR_IN_SECONDS );
	}
	return 'yes' === $listed;
}

/**
 * Install and activate Academica Companion from WordPress.org (Quick Start button).
 */
function academica_install_companion() {
	check_ajax_referer( 'academica-install-companion', 'security' );

	$result = academica_install_and_activate_plugin( 'academica-companion' );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error( array( 'message' => wp_strip_all_tags( $result->get_error_message() ) ) );
	}

	wp_send_json_success( array( 'redirect' => admin_url( 'admin.php?page=academica' ) . '#academica-setup' ) );
}
add_action( 'wp_ajax_academica_install_companion', 'academica_install_companion' );

/**
 * Quick Start: Academica Companion's one-click site builder, or a button that installs it.
 *
 * @return void
 */
function academica_dashboard_setup_section() {
	if ( function_exists( 'academica_school_kit_setup_panel' ) ) {
		academica_school_kit_setup_panel();
		return;
	}
	if ( ! current_user_can( 'install_plugins' ) || ! current_user_can( 'activate_plugins' ) || ! academica_companion_available() ) {
		return;
	}
	$installed = function_exists( 'academica_get_plugin_file' ) && academica_get_plugin_file( 'academica-companion' );
	?>
	<div id="academica-setup" class="theme-info-wrap academica-companion-offer">
		<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Build your site in one click', 'academica' ); ?></h3>
		<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'The free Academica Companion plugin adds an events calendar, a people directory and an alert banner, and builds a ready-to-edit site for you: a home page, About, Admissions, Academics, People, News and Contact pages, and the main menu.', 'academica' ); ?></p>
		<p class="section_footer">
			<button type="button" class="button button-primary academica-install-plugin" data-action="academica_install_companion" data-failed="<?php esc_attr_e( 'Something went wrong. Please install Academica Companion from Plugins > Add New.', 'academica' ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'academica-install-companion' ) ); ?>" data-installing="<?php echo $installed ? esc_attr__( 'Activating Academica Companion...', 'academica' ) : esc_attr__( 'Installing Academica Companion...', 'academica' ); ?>">
				<?php echo $installed ? esc_html__( 'Activate Academica Companion', 'academica' ) : esc_html__( 'Install & activate Academica Companion', 'academica' ); ?>
			</button>
		</p>
		<p class="academica-install-plugin-error" role="alert" hidden></p>
	</div>
	<?php
}

/**
 * Slug of the Academica admin page being viewed ('academica', 'academica-demo', 'academica-plugins'
 * or a plugin page added through the academica_admin_page_slugs filter), or '' on any other admin page.
 *
 * Compares the page hook with the hooks WordPress builds for these pages, so it keeps working
 * when the "Academica" menu title is translated.
 *
 * @param string $hook Current admin page hook.
 * @return string
 */
function academica_current_admin_page( $hook ) {
	if ( 'toplevel_page_academica' === $hook ) {
		return 'academica';
	}

	/**
	 * Filters the submenu pages under the Academica menu that use the theme
	 * dashboard's layout. The theme loads its admin styles and scripts on
	 * them. A plugin page in this list prints academica_admin_page_header()
	 * and academica_admin_page_footer() around its content.
	 *
	 * @since 3.1.0
	 *
	 * @param string[] $slugs Submenu page slugs. Default 'academica-demo', 'academica-plugins'.
	 */
	$slugs = (array) apply_filters( 'academica_admin_page_slugs', array( 'academica-demo', 'academica-plugins' ) );

	foreach ( $slugs as $slug ) {
		if ( get_plugin_page_hookname( $slug, 'academica' ) === $hook ) {
			return $slug;
		}
	}

	return '';
}

/**
 * Styles and scripts of the Academica admin pages.
 *
 * @param string $hook Current admin page hook.
 * @return void
 */
function academica_admin_page_scripts( $hook ) {
	$page = academica_current_admin_page( $hook );

	if ( ! $page ) {
		return;
	}

	$css = get_template_directory() . '/assets/admin/css/admin.css';
	$js  = get_template_directory() . '/assets/admin/js/admin.js';
	$ver = wp_get_theme( get_template() )->get( 'Version' );

	wp_enqueue_style( 'academica-admin', get_template_directory_uri() . '/assets/admin/css/admin.css', array(), file_exists( $css ) ? filemtime( $css ) : $ver );

	$deps = array( 'jquery' );
	if ( 'academica' === $page ) {
		$deps[] = 'jquery-ui-tabs';
	}

	wp_enqueue_script( 'academica-admin', get_template_directory_uri() . '/assets/admin/js/admin.js', $deps, file_exists( $js ) ? filemtime( $js ) : $ver, true );
	wp_localize_script(
		'academica-admin',
		'academicaAdmin',
		array(
			'ajaxUrl'            => admin_url( 'admin-ajax.php' ),
			'starterSitesNonce'  => wp_create_nonce( 'academica-install-starter-sites' ),
			'starterSitesFailed' => __( 'Something went wrong. Please install Inspiro Starter Sites from Plugins > Add New.', 'academica' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'academica_admin_page_scripts' );

/**
 * Header of the Academica admin pages: title, version and tabs.
 *
 * @param string $current Current page: 'dashboard', 'demo', 'plugins' or a plugin's own value.
 * @return void
 */
function academica_admin_page_header( $current = 'dashboard' ) {
	// On the dashboard the Quick Start / Free vs. PRO tabs switch in place; elsewhere they link back to it.
	$academica_base = 'dashboard' === $current ? '' : admin_url( 'admin.php?page=academica' );

	/**
	 * Filters the label beside the theme name at the top of the admin pages.
	 * Academica PRO changes it to "PRO".
	 *
	 * @since 3.1.0
	 *
	 * @param string $edition Label. Default "Lite".
	 */
	$academica_edition = (string) apply_filters( 'academica_admin_page_edition', __( 'Lite', 'academica' ) );
	?>
				<div class="wpz-onboard_header">
					<div class="wpz-onboard_title-wrapper">
						<h1 class="wpz-onboard_title"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 3 1 8.5 12 14l9-4.5V16h2V8.5L12 3Zm-7 9.2v4.3c0 1.9 3.1 3.5 7 3.5s7-1.6 7-3.5v-4.3L12 15.7 5 12.2Z" fill="#1b4f8f"/></svg> <?php esc_html_e( 'Academica', 'academica' ); ?> <span><?php echo esc_html( $academica_edition ); ?></span></h1>
						<h2 class="wpz-onboard_framework-version">v <?php echo esc_html( wp_get_theme( get_template() )->get( 'Version' ) ); ?></h2>
					</div>

					<ul class="wpz-onboard_tabs">
                        <li class="wpz-onboard_tab wpz-onboard_tab-quick-start"><a href="<?php echo esc_url( $academica_base ); ?>#quick-start" title="<?php esc_attr_e( 'Quick Start', 'academica' ); ?>"><svg width="18" height="18" viewBox="0 0 13 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.166992 14.5V0.333332H7.66699L8.00033 2H12.667V10.3333H6.83366L6.50033 8.66667H1.83366V14.5H0.166992ZM8.20866 8.66667H11.0003V3.66667H6.62533L6.29199 2H1.83366V7H7.87533L8.20866 8.66667Z" fill="#000"></path></svg> <?php esc_html_e( 'Quick Start', 'academica' ); ?></a></li>

						<?php if ( academica_show_pro_upsells() ) : ?>
                        <li class="wpz-onboard_tab wpz-onboard_tab-theme-child"><a href="<?php echo esc_url( $academica_base ); ?>#vs-pro" title="<?php esc_attr_e( 'Free vs. PRO', 'academica' ); ?>"><svg fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" d="M15 5.75C11.5482 5.75 8.75 8.54822 8.75 12C8.75 15.4518 11.5482 18.25 15 18.25C15.9599 18.25 16.8674 18.0341 17.6782 17.6489C18.0523 17.4712 18.4997 17.6304 18.6774 18.0045C18.8552 18.3787 18.696 18.8261 18.3218 19.0038C17.3141 19.4825 16.1873 19.75 15 19.75C10.7198 19.75 7.25 16.2802 7.25 12C7.25 7.71979 10.7198 4.25 15 4.25C19.2802 4.25 22.75 7.71979 22.75 12C22.75 12.7682 22.638 13.5115 22.429 14.2139C22.3108 14.6109 21.8932 14.837 21.4962 14.7188C21.0992 14.6007 20.8731 14.1831 20.9913 13.7861C21.1594 13.221 21.25 12.6218 21.25 12C21.25 8.54822 18.4518 5.75 15 5.75Z" fill="black" fill-rule="evenodd"/><path clip-rule="evenodd" d="M5.25 5C5.25 4.58579 5.58579 4.25 6 4.25H15C15.4142 4.25 15.75 4.58579 15.75 5C15.75 5.41421 15.4142 5.75 15 5.75H6C5.58579 5.75 5.25 5.41421 5.25 5Z" fill="black" fill-rule="evenodd"/><path clip-rule="evenodd" d="M4.75 8.5C4.75 8.08579 5.08579 7.75 5.5 7.75H8.5C8.91421 7.75 9.25 8.08579 9.25 8.5C9.25 8.91421 8.91421 9.25 8.5 9.25H5.5C5.08579 9.25 4.75 8.91421 4.75 8.5Z" fill="black" fill-rule="evenodd"/><path clip-rule="evenodd" d="M1.25 8.5C1.25 8.08579 1.58579 7.75 2 7.75H3.5C3.91421 7.75 4.25 8.08579 4.25 8.5C4.25 8.91421 3.91421 9.25 3.5 9.25H2C1.58579 9.25 1.25 8.91421 1.25 8.5Z" fill="black" fill-rule="evenodd"/><path clip-rule="evenodd" d="M3.25 12.5C3.25 12.0858 3.58579 11.75 4 11.75H8C8.41421 11.75 8.75 12.0858 8.75 12.5C8.75 12.9142 8.41421 13.25 8 13.25H4C3.58579 13.25 3.25 12.9142 3.25 12.5Z" fill="black" fill-rule="evenodd"/><path clip-rule="evenodd" d="M12.376 8.58397C12.5151 8.37533 12.7492 8.25 13 8.25H17C17.2508 8.25 17.4849 8.37533 17.624 8.58397L19.624 11.584C19.792 11.8359 19.792 12.1641 19.624 12.416L17.624 15.416C17.4849 15.6247 17.2508 15.75 17 15.75H13C12.7492 15.75 12.5151 15.6247 12.376 15.416L10.376 12.416C10.208 12.1641 10.208 11.8359 10.376 11.584L12.376 8.58397ZM13.4014 9.75L11.9014 12L13.4014 14.25H16.5986L18.0986 12L16.5986 9.75H13.4014Z" fill="black" fill-rule="evenodd"/></svg> <?php esc_html_e( 'Free vs. PRO', 'academica' ); ?></a></li>
<?php // phpcs:ignore Generic.WhiteSpace.ScopeIndent.Incorrect -- at the line start, so the markup is unchanged.
	endif;

	/**
	 * Fires after the Quick Start tab of the Academica admin pages, before the
	 * other tabs, so a plugin can put the tab for its own page second.
	 *
	 * Print an <li class="wpz-onboard_tab"> with a link, as for
	 * academica_admin_page_tabs.
	 *
	 * @since 3.1.0
	 *
	 * @param string $current Page being viewed.
	 */
	do_action( 'academica_admin_page_tabs_primary', $current ); // phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentBeforeEnd -- closes on this line, so the markup is unchanged. ?>

                        <li class="wpz-onboard_tab wpz-onboard_tab-demo<?php echo 'demo' === $current ? ' ui-tabs-active ui-state-active' : ''; ?>"><a href="<?php echo esc_url( admin_url( 'admin.php?page=academica-demo' ) ); ?>" title="<?php esc_attr_e( 'Import Demo', 'academica' ); ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 3v12m0 0-4.5-4.5M12 15l4.5-4.5M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" stroke="#000" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php esc_html_e( 'Import Demo', 'academica' ); ?></a></li>
                        <li class="wpz-onboard_tab wpz-onboard_tab-plugins<?php echo 'plugins' === $current ? ' ui-tabs-active ui-state-active' : ''; ?>"><a href="<?php echo esc_url( admin_url( 'admin.php?page=academica-plugins' ) ); ?>" title="<?php esc_attr_e( 'Recommended Plugins', 'academica' ); ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M9 2v5M15 2v5M6 7h12v4a6 6 0 0 1-12 0V7Zm6 10v5" stroke="#000" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php esc_html_e( 'Recommended Plugins', 'academica' ); ?></a></li>
<?php // phpcs:ignore Generic.WhiteSpace.ScopeIndent.Incorrect -- at the line start, so the markup is unchanged.
	/**
	 * Fires after the tabs of the Academica admin pages, so a plugin can add a
	 * tab for its own page.
	 *
	 * Print an <li class="wpz-onboard_tab"> with a link. Add the classes
	 * "ui-tabs-active ui-state-active" when $current is your page.
	 *
	 * @since 3.1.0
	 *
	 * @param string $current Page being viewed, as passed to academica_admin_page_header():
	 *                        'dashboard', 'demo', 'plugins' or a value a plugin passes.
	 */
	do_action( 'academica_admin_page_tabs', $current ); // phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentBeforeEnd -- closes on this line, so the markup is unchanged. ?>

					</ul>
				</div>

	<?php
}

/**
 * Footer of the Academica admin pages.
 *
 * @return void
 */
function academica_admin_page_footer() {
	?>
			<div class="wpz-onboard_footer">
				<h3 class="wpz-onboard_footer-logo"><a href="<?php echo esc_url( 'https://www.wpzoom.com/?utm_source=wpadmin&utm_medium=academica-lite&utm_campaign=theme-page' ); ?>" title="<?php esc_attr_e( 'WPZOOM', 'academica' ); ?>"><?php esc_html_e( 'WPZOOM', 'academica' ); ?></a></h3>

				<ul class="wpz-onboard_footer-links">
					<li class="wpz-onboard_footer-links-themes"><a href="<?php echo esc_url( 'https://www.wpzoom.com/themes/?utm_source=wpadmin&utm_medium=academica-lite&utm_campaign=theme-page' ); ?>" target="_blank" title="<?php esc_attr_e( 'Themes', 'academica' ); ?>"><?php esc_html_e( 'Premium Themes', 'academica' ); ?></a></li>
					<li class="wpz-onboard_footer-links-plugins"><a href="<?php echo esc_url( 'https://www.wpzoom.com/plugins/?utm_source=wpadmin&utm_medium=academica-lite&utm_campaign=theme-page' ); ?>" target="_blank" title="<?php esc_attr_e( 'Plugins', 'academica' ); ?>"><?php esc_html_e( 'Plugins', 'academica' ); ?></a></li>
					<li class="wpz-onboard_footer-links-blog"><a href="<?php echo esc_url( 'https://www.wpzoom.com/blog/?utm_source=wpadmin&utm_medium=academica-lite&utm_campaign=theme-page' ); ?>" target="_blank" title="<?php esc_attr_e( 'Blog', 'academica' ); ?>"><?php esc_html_e( 'Our Blog', 'academica' ); ?></a></li>
					<li class="wpz-onboard_footer-links-support"><a href="<?php echo esc_url( 'https://www.wpzoom.com/support/?utm_source=wpadmin&utm_medium=academica-lite&utm_campaign=theme-page' ); ?>" target="_blank" title="<?php esc_attr_e( 'Support', 'academica' ); ?>"><?php esc_html_e( 'Support', 'academica' ); ?></a></li>
				</ul>
			</div>
	<?php
}

/**
 * Import Demo page: the Inspiro Starter Sites importer, or a button that installs it.
 *
 * @return void
 */
function academica_display_demo_page() {
	?>
	<div class="wpz-onboard_wrapper academica-demo-page">
		<div class="academica-admin-tabs"><?php // Not "#tabs": the demo importer's script turns #tabs into jQuery UI tabs, which blocks these links. ?>

			<?php academica_admin_page_header( 'demo' ); ?>

			<div class="wpz-onboard_content-wrapper">
				<div class="wpz-onboard_content">
					<div class="wpz-onboard_content-main academica-demo-main">

						<?php if ( academica_starter_sites_active() ) : ?>

							<div class="theme-info-wrap academica-demo-importer">
								<?php do_action( 'inspiro_starter_sites_admin_page' ); ?>
							</div>

						<?php else : ?>

							<div class="theme-info-wrap welcome-section">
								<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Import the Academica demo', 'academica' ); ?></h3>
								<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'Importing the demo is the fastest way to set up your site: the pages, posts, menus and widgets of a school website, like on the Academica Lite demo, ready for you to replace with your own content. The import is done by the free Inspiro Starter Sites plugin.', 'academica' ); ?></p>

								<?php if ( current_user_can( 'install_plugins' ) ) : ?>
									<p class="section_footer">
										<button type="button" class="button button-primary" id="academica-install-starter-sites" data-installing="<?php esc_attr_e( 'Installing Inspiro Starter Sites...', 'academica' ); ?>">
											<?php esc_html_e( 'Install Inspiro Starter Sites', 'academica' ); ?>
										</button>
										<a href="<?php echo esc_url( 'https://demo.wpzoom.com/academica/' ); ?>" target="_blank" rel="noopener" class="button button-secondary"><?php esc_html_e( 'View the demo &rarr;', 'academica' ); ?></a>
									</p>
									<p class="academica-install-starter-sites-error" role="alert" hidden></p>
								<?php else : ?>
									<p><?php esc_html_e( 'Ask a site administrator to install the Inspiro Starter Sites plugin.', 'academica' ); ?></p>
								<?php endif; ?>
							</div>

						<?php endif; ?>

					</div>
				</div>
			</div>

		</div>

		<?php academica_admin_page_footer(); ?>
	</div>
	<?php
}

/**
 * Whether the admin pages show what Academica PRO adds and links to buy it:
 * the "Free vs. PRO" tab, the PRO section and button on Quick Start, and the
 * Academica PRO box at the side.
 *
 * @since 3.1.0
 *
 * @return bool
 */
function academica_show_pro_upsells() {
	/**
	 * Filters whether the admin pages show the Academica PRO sections and links.
	 * Academica PRO returns false, since the site already has it.
	 *
	 * @since 3.1.0
	 *
	 * @param bool $show Whether to show them. Default true.
	 */
	return (bool) apply_filters( 'academica_show_pro_upsells', true );
}

/**
 * Theme dashboard page.
 *
 * @return void
 */
function academica_display_theme_page() {
	$academica_pro_url = 'https://www.wpzoom.com/themes/academica/?utm_source=wpadmin&utm_medium=academica-lite&utm_campaign=theme-page';
	$academica_check   = '<span class="dashicons dashicons-saved" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Yes', 'academica' ) . '</span>';
	$academica_cross   = '<span class="dashicons dashicons-no-alt" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'No', 'academica' ) . '</span>';
	?>

	<div class="wpz-onboard_wrapper">
		<div id="tabs">

				<?php academica_admin_page_header( 'dashboard' ); ?>

				<div class="wpz-onboard_content-wrapper">
					<div class="wpz-onboard_content">

						<div class="wpz-onboard_content-main">
							<div id="quick-start" class="wpz-onboard_content-main-tab">

								<div class="theme-info-wrap welcome-section">

									<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Welcome to Academica!', 'academica' ); ?></h3>
									<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'Thank you for choosing Academica, a free theme for schools, colleges, universities and government or public-sector websites. Its clear, accessible design is inspired by GOV.UK and uses system fonts only, so your pages load fast and no fonts are loaded from third-party servers. Below you can find quick links to set up and customize your site.', 'academica' ); ?></p>

									<p class="section_footer">
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=academica-demo' ) ); ?>" class="button button-primary">
											<?php esc_html_e( 'Import Demo &rarr;', 'academica' ); ?>
										</a>

										<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" target="_blank" class="button button-secondary">
											<?php esc_html_e( 'Customize Academica &rarr;', 'academica' ); ?>
										</a>

										<?php if ( academica_show_pro_upsells() ) : ?>
										<a href="<?php echo esc_url( $academica_pro_url ); ?>" target="_blank" class="button button-secondary">
											<?php esc_html_e( 'Get the PRO version &rarr;', 'academica' ); ?>
										</a>
										<?php endif; ?>
									</p>

								</div>

								<?php academica_dashboard_setup_section(); ?>

								<div class="theme-info-wrap">

									<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Customize & Configure', 'academica' ); ?></h3>

									<div class="wpz-grid-wrap">

										<div class="section">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" stroke="#000" stroke-width="1.6"/><circle cx="9" cy="10" r="2" stroke="#000" stroke-width="1.6"/><path d="m3 17 5-4 4 3 3-2 6 4" stroke="#000" stroke-width="1.6" stroke-linejoin="round"/></svg> <?php esc_html_e( 'Logo & Site Identity', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Upload your school or organisation logo, and set the site title, tagline and site icon. They appear in the header of every page.', 'academica' ); ?>
											</p>
											<p class="section_footer">
												<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=title_tagline' ) ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Logo &rarr;', 'academica' ); ?></a>
												<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=title_tagline' ) ); ?>" target="_blank" class="button button-secondary"><?php esc_html_e( 'Site Identity', 'academica' ); ?></a>
											</p>
										</div>

										<div class="section">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="#000" stroke-width="1.6"/><path d="M12 3a9 9 0 0 0 0 18V3Z" fill="#000"/></svg> <?php esc_html_e( 'Colour Schemes & Fonts', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Pick one of the colour schemes (every one passes WCAG AA contrast) or set your own colours, then choose a system font stack for your text.', 'academica' ); ?>
											</p>
											<p class="section_footer">
												<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=colors' ) ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Colour Schemes &rarr;', 'academica' ); ?></a>
												<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=academica_typography' ) ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Typography &rarr;', 'academica' ); ?></a>
											</p>
										</div>

										<div class="section">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5" stroke="#000" stroke-width="1.6"/><rect x="13" y="3" width="8" height="8" rx="1.5" stroke="#000" stroke-width="1.6"/><rect x="3" y="13" width="18" height="8" rx="1.5" stroke="#000" stroke-width="1.6"/></svg> <?php esc_html_e( 'Block Patterns', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Build pages quickly with ready-made sections for school sites: a hero, key figures, quick links, latest news, contact details, text and image, and a call to action. Find them in the Patterns tab of the block inserter.', 'academica' ); ?>
											</p>
											<p class="section_footer">
												<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=page' ) ); ?>" class="button button-primary"><?php esc_html_e( 'Add a New Page &rarr;', 'academica' ); ?></a>
											</p>
										</div>

										<div class="section">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 20V9l8-5 8 5v11M9 20v-6h6v6M2 20h20" stroke="#000" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php esc_html_e( 'Starter Content', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'On a new site, the Customizer shows Academica with starter content: Home, About, Admissions, News and Contact pages, menus and footer widgets. Publish it to get a head start, then edit the text.', 'academica' ); ?>
											</p>
											<p class="section_footer">
												<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Open the Customizer &rarr;', 'academica' ); ?></a>
											</p>
										</div>

										<div class="section">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h10" stroke="#000" stroke-width="1.8" stroke-linecap="round"/></svg> <?php esc_html_e( 'Menus & Widgets', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Add your Main Menu and the footer menu. Fill the left and right sidebars and the four footer columns with widgets: for example a Social Icons block for your social profiles.', 'academica' ); ?>
											</p>
											<p class="section_footer">
												<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" class="button button-primary"><?php esc_html_e( 'Menus &rarr;', 'academica' ); ?></a>
												<a href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>" class="button button-primary"><?php esc_html_e( 'Widgets &rarr;', 'academica' ); ?></a>
											</p>
										</div>

										<div class="section">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M9 2v5M15 2v5M6 7h12v4a6 6 0 0 1-12 0V7Zm6 10v5" stroke="#000" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php esc_html_e( 'Recommended Plugins', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'The demo importer and contact forms: install the free plugins Academica works best with, in one click.', 'academica' ); ?>
											</p>
											<p class="section_footer">
												<a href="<?php echo esc_url( admin_url( 'admin.php?page=academica-plugins' ) ); ?>" class="button button-primary"><?php esc_html_e( 'Recommended Plugins &rarr;', 'academica' ); ?></a>
											</p>
										</div>

									</div><!-- /.wpz-grid-wrap -->

								</div><!-- /.theme-info-wrap -->

								<?php if ( academica_show_pro_upsells() ) : ?>
								<div class="theme-info-wrap">

                                        <h3 class="wpz-onboard_content-main-title"><svg fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" d="M15 5.75C11.5482 5.75 8.75 8.54822 8.75 12C8.75 15.4518 11.5482 18.25 15 18.25C15.9599 18.25 16.8674 18.0341 17.6782 17.6489C18.0523 17.4712 18.4997 17.6304 18.6774 18.0045C18.8552 18.3787 18.696 18.8261 18.3218 19.0038C17.3141 19.4825 16.1873 19.75 15 19.75C10.7198 19.75 7.25 16.2802 7.25 12C7.25 7.71979 10.7198 4.25 15 4.25C19.2802 4.25 22.75 7.71979 22.75 12C22.75 12.7682 22.638 13.5115 22.429 14.2139C22.3108 14.6109 21.8932 14.837 21.4962 14.7188C21.0992 14.6007 20.8731 14.1831 20.9913 13.7861C21.1594 13.221 21.25 12.6218 21.25 12C21.25 8.54822 18.4518 5.75 15 5.75Z" fill="black" fill-rule="evenodd"/><path clip-rule="evenodd" d="M5.25 5C5.25 4.58579 5.58579 4.25 6 4.25H15C15.4142 4.25 15.75 4.58579 15.75 5C15.75 5.41421 15.4142 5.75 15 5.75H6C5.58579 5.75 5.25 5.41421 5.25 5Z" fill="black" fill-rule="evenodd"/><path clip-rule="evenodd" d="M4.75 8.5C4.75 8.08579 5.08579 7.75 5.5 7.75H8.5C8.91421 7.75 9.25 8.08579 9.25 8.5C9.25 8.91421 8.91421 9.25 8.5 9.25H5.5C5.08579 9.25 4.75 8.91421 4.75 8.5Z" fill="black" fill-rule="evenodd"/><path clip-rule="evenodd" d="M1.25 8.5C1.25 8.08579 1.58579 7.75 2 7.75H3.5C3.91421 7.75 4.25 8.08579 4.25 8.5C4.25 8.91421 3.91421 9.25 3.5 9.25H2C1.58579 9.25 1.25 8.91421 1.25 8.5Z" fill="black" fill-rule="evenodd"/><path clip-rule="evenodd" d="M3.25 12.5C3.25 12.0858 3.58579 11.75 4 11.75H8C8.41421 11.75 8.75 12.0858 8.75 12.5C8.75 12.9142 8.41421 13.25 8 13.25H4C3.58579 13.25 3.25 12.9142 3.25 12.5Z" fill="black" fill-rule="evenodd"/><path clip-rule="evenodd" d="M12.376 8.58397C12.5151 8.37533 12.7492 8.25 13 8.25H17C17.2508 8.25 17.4849 8.37533 17.624 8.58397L19.624 11.584C19.792 11.8359 19.792 12.1641 19.624 12.416L17.624 15.416C17.4849 15.6247 17.2508 15.75 17 15.75H13C12.7492 15.75 12.5151 15.6247 12.376 15.416L10.376 12.416C10.208 12.1641 10.208 11.8359 10.376 11.584L12.376 8.58397ZM13.4014 9.75L11.9014 12L13.4014 14.25H16.5986L18.0986 12L16.5986 9.75H13.4014Z" fill="black" fill-rule="evenodd"/></svg>  <?php esc_html_e( 'Premium Features', 'academica' ); ?></h3>

									<div class="wpz-grid-wrap">

										<div class="section premium-feature">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" stroke="#000" stroke-width="1.6"/><path d="M3 9h18M8 13h8M8 16h5" stroke="#000" stroke-width="1.6" stroke-linecap="round"/></svg> <?php esc_html_e( '3 Premium Demos', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Academica PRO comes with three demos you can import: the classic widgetized demo, a demo built with blocks and an Elementor demo.', 'academica' ); ?>
											</p>
										</div>

										<div class="section premium-feature">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="2" stroke="#000" stroke-width="1.6"/><path d="M8 12h8M6 9.5 4.5 12 6 14.5M18 9.5l1.5 2.5-1.5 2.5" stroke="#000" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php esc_html_e( 'Homepage Slideshow', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Feature your news, events or key pages in a slideshow, with four homepage templates that place it at the top, in the middle or full width.', 'academica' ); ?>
											</p>
										</div>

										<div class="section premium-feature">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" stroke="#000" stroke-width="1.6"/><path d="M3 10h18M8 3v4M16 3v4" stroke="#000" stroke-width="1.6" stroke-linecap="round"/></svg> <?php esc_html_e( 'Events Calendar Integration', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Academica PRO includes templates styled for The Events Calendar plugin, so term dates, open days and school events match the rest of your site.', 'academica' ); ?>
											</p>
										</div>

										<div class="section premium-feature">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 4h16v16H4z" stroke="#000" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 4v16M9 9h11M9 15h11" stroke="#000" stroke-width="1.6"/></svg> <?php esc_html_e( 'Elementor Integration', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Design pages visually with Elementor: Academica PRO has an Elementor demo and a Page Builder template, and works with the WPZOOM Elementor Addons.', 'academica' ); ?>
											</p>
										</div>

										<div class="section premium-feature">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 5h16v11H9l-5 4V5Z" stroke="#000" stroke-width="1.6" stroke-linejoin="round"/></svg> <?php esc_html_e( 'Testimonials & Custom Widgets', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Share what students and parents say with the Testimonials section and widget, and use the Featured Category, Recent Posts, Image Box and Custom Menu widgets in 11 widget areas.', 'academica' ); ?>
											</p>
										</div>

										<div class="section premium-feature">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 7h10M4 17h6M18 7h2M14 17h6" stroke="#000" stroke-width="1.6" stroke-linecap="round"/><circle cx="16" cy="7" r="2" stroke="#000" stroke-width="1.6"/><circle cx="12" cy="17" r="2" stroke="#000" stroke-width="1.6"/></svg> <?php esc_html_e( 'Theme Options & Typography', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'A Theme Options panel, more than 50 colour settings and typography controls for each part of the site, with a choice of Google Fonts.', 'academica' ); ?>
											</p>
										</div>

										<div class="section premium-feature">
											<h4><svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3 4h2l2.4 11h11L21 8H7" stroke="#000" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="19" r="1.5" fill="#000"/><circle cx="17" cy="19" r="1.5" fill="#000"/></svg> <?php esc_html_e( 'WooCommerce Support', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Sell uniforms, books or event tickets: Academica PRO supports WooCommerce, with product gallery zoom, lightbox and slider.', 'academica' ); ?>
											</p>
										</div>

									</div><!-- /.wpz-grid-wrap -->

									<a href="<?php echo esc_url( $academica_pro_url ); ?>" target="_blank" class="button button-large button-primary get-pro-button">
										<?php esc_html_e( 'Get Academica PRO &rarr;', 'academica' ); ?>
									</a>

								</div><!-- /.theme-info-wrap -->
								<?php endif; ?>

							</div>

							<?php if ( academica_show_pro_upsells() ) : ?>
							<div id="vs-pro" class="wpz-onboard_content-main-tab">

								<div class="theme-info-wrap">
									<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Academica Lite vs. Academica PRO', 'academica' ); ?></h3>
									<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'Below is a comparison chart of the free and the premium versions.', 'academica' ); ?></p>

									<div class="theme-comparison">
										<table>
											<thead class="theme-comparison-header">
												<tr>
													<th class="table-feature-title"><h3><?php esc_html_e( 'Feature', 'academica' ); ?></h3></th>
													<th><h3><?php esc_html_e( 'Academica Lite', 'academica' ); ?></h3></th>
													<th><h3><?php esc_html_e( 'Academica PRO', 'academica' ); ?></h3></th>
												</tr>
											</thead>
											<tbody>
												<tr>
													<td><h3><?php esc_html_e( 'Responsive Layout', 'academica' ); ?></h3></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'Live Customizer', 'academica' ); ?></h3></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
												</tr>
												<tr>
													<td><h3><strong><?php esc_html_e( 'One-Click Demo Import', 'academica' ); ?></strong></h3></td>
													<td><?php esc_html_e( '1 demo', 'academica' ); ?></td>
													<td><?php esc_html_e( '3 demos (Widgetized, Blocks, Elementor)', 'academica' ); ?></td>
												</tr>
												<tr>
													<td><h3><strong><?php esc_html_e( 'Homepage Slideshow', 'academica' ); ?></strong></h3></td>
													<td><?php echo $academica_cross; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'Homepage Templates', 'academica' ); ?></h3></td>
													<td><?php echo $academica_cross; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
													<td>4</td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'Widget Areas', 'academica' ); ?></h3></td>
													<td><?php esc_html_e( '6 (2 sidebars, 4 footer columns)', 'academica' ); ?></td>
													<td>11</td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'Testimonials', 'academica' ); ?></h3></td>
													<td><?php echo $academica_cross; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'Featured Category, Recent Posts, Image Box & Custom Menu Widgets', 'academica' ); ?></h3></td>
													<td><?php echo $academica_cross; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
												</tr>
												<tr>
													<td><h3><strong><?php esc_html_e( 'Elementor Integration', 'academica' ); ?></strong></h3></td>
													<td><?php echo $academica_cross; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'The Events Calendar Integration', 'academica' ); ?></h3></td>
													<td><?php echo $academica_cross; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'WooCommerce Support', 'academica' ); ?></h3></td>
													<td><?php echo $academica_cross; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'Theme Options Panel', 'academica' ); ?></h3></td>
													<td><?php echo $academica_cross; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
													<td><?php echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'Colour Options', 'academica' ); ?></h3></td>
													<td><?php esc_html_e( 'Colour schemes and main colours', 'academica' ); ?></td>
													<td><?php esc_html_e( '50+ colour settings', 'academica' ); ?></td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'Typography Options', 'academica' ); ?></h3></td>
													<td><?php esc_html_e( 'System font stacks', 'academica' ); ?></td>
													<td><?php esc_html_e( 'Per element, with Google Fonts', 'academica' ); ?></td>
												</tr>
												<tr>
													<td><h3><?php esc_html_e( 'Support', 'academica' ); ?></h3></td>
													<td><?php esc_html_e( 'Support Forum', 'academica' ); ?></td>
													<td><?php esc_html_e( 'Fast Email Support', 'academica' ); ?></td>
												</tr>
												<tr>
													<td></td>
													<td></td>
													<td>
														<a href="<?php echo esc_url( $academica_pro_url ); ?>" target="_blank" class="button button-primary">
															<?php esc_html_e( 'Get Academica PRO Today!', 'academica' ); ?>
														</a>
													</td>
												</tr>
											</tbody>
										</table>
									</div>

								</div>
							</div>
							<?php endif; ?>

						</div>

						<div class="wpz-onboard_content-side">

							<?php if ( academica_show_pro_upsells() ) : ?>
                            <div class="wpz-onboard_content-side-section discover-premium">
                                <h3 class="wpz-onboard_content-side-section-title icon-docs">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <mask id="mask0_3409_3568" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
                                    <rect width="24" height="24" fill="#222"/>
                                    </mask>
                                    <g mask="url(#mask0_3409_3568)">
                                    <path d="M19 9L17.75 6.25L15 5L17.75 3.75L19 1L20.25 3.75L23 5L20.25 6.25L19 9ZM19 23L17.75 20.25L15 19L17.75 17.75L19 15L20.25 17.75L23 19L20.25 20.25L19 23ZM9 20L6.5 14.5L1 12L6.5 9.5L9 4L11.5 9.5L17 12L11.5 14.5L9 20ZM9 15.15L10 13L12.15 12L10 11L9 8.85L8 11L5.85 12L8 13L9 15.15Z" fill="#1b4f8f"/>
                                    </g>
                                    </svg> <?php esc_html_e( 'Academica PRO', 'academica' ); ?></h3>
								<a class="discover-premium__shot" href="<?php echo esc_url( $academica_pro_url ); ?>" target="_blank">
									<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/admin/images/academica-pro.jpg' ); ?>" srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/admin/images/academica-pro.jpg' ); ?> 700w, <?php echo esc_url( get_template_directory_uri() . '/assets/admin/images/academica-pro@2x.jpg' ); ?> 1400w" sizes="(max-width: 782px) 100vw, 360px" width="700" height="500" loading="lazy" alt="<?php esc_attr_e( 'Academica PRO demo homepage', 'academica' ); ?>" />
								</a>
								<p class="wpz-onboard_content-side-section-content"><?php esc_html_e( 'Upgrade to Academica PRO for 3 premium demos, a homepage slideshow, Events Calendar and Elementor integration, and many more options.', 'academica' ); ?></p>

								<div class="wpz-onboard_content-side-section-button">
									<a href="<?php echo esc_url( $academica_pro_url ); ?>" title="<?php esc_attr_e( 'Academica PRO', 'academica' ); ?>" target="_blank" class="button"><?php esc_html_e( 'Discover the PRO Version &rarr;', 'academica' ); ?></a>
								</div>

							</div>
							<?php endif; ?>

                            <div class="wpz-onboard_content-side-section">
                                <h3 class="wpz-onboard_content-side-section-title icon-docs">
                                    <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.96074 2H19.9019C20.9965 2 21.8921 2.9 21.8921 4V16C21.8921 17.1 20.9965 18 19.9019 18H7.96074C6.86614 18 5.97055 17.1 5.97055 16V4C5.97055 2.9 6.86614 2 7.96074 2ZM1.99017 6H3.98036V20H17.9117V22H3.98036C2.88576 22 1.99017 21.1 1.99017 20V6ZM19.9019 16H7.96075V4H19.9019V16ZM17.9117 9H9.95093V11H17.9117V9ZM9.95093 12H13.9313V14H9.95093V12ZM17.9117 6H9.95093V8H17.9117V6Z"></path>
                                    </svg> <?php esc_html_e( 'Need help?', 'academica' ); ?></h3>
								<p class="wpz-onboard_content-side-section-content"><?php esc_html_e( 'Documentation is the place where you’ll find the information needed to set up the theme quickly, and other details about theme-specific features. You can also ask questions in the Support Forum on WordPress.org.', 'academica' ); ?></p>
								<div class="wpz-onboard_content-side-section-button">
									<a href="<?php echo esc_url( 'https://www.wpzoom.com/documentation/academica/?utm_source=wpadmin&utm_medium=academica-lite&utm_campaign=theme-page' ); ?>" title="<?php esc_attr_e( 'Read documentation', 'academica' ); ?>" target="_blank" class="button"><?php esc_html_e( 'Documentation', 'academica' ); ?></a> <a href="<?php echo esc_url( 'https://wordpress.org/support/theme/academica/' ); ?>" title="<?php esc_attr_e( 'Open Support Desk', 'academica' ); ?>" target="_blank" class="button"><?php esc_html_e( 'Support Forums', 'academica' ); ?></a>
								</div>
							</div>

                            <div class="wpz-onboard_content-side-section">
                                <h3 class="wpz-onboard_content-side-section-title icon-follow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M20.8971 9H14.618L15.5633 4.43L15.5932 4.11C15.5932 3.7 15.424 3.32 15.1553 3.05L14.1005 2L7.55281 8.59C7.18462 8.95 6.9657 9.45 6.9657 10V20C6.9657 21.1 7.86129 22 8.95589 22H17.9118C18.7377 22 19.4442 21.5 19.7427 20.78L22.7479 13.73C22.8375 13.5 22.8872 13.26 22.8872 13V11C22.8872 9.9 21.9917 9 20.8971 9ZM20.897 13L17.9117 20H8.95587V10L13.2746 5.66003L12.17 11H20.897V13ZM4.9755 10H0.995117V22H4.9755V10Z"></path>
                                    </svg> <?php esc_html_e( 'Follow WPZOOM', 'academica' ); ?>
                                </h3>
                                <p class="wpz-onboard_content-side-section-content"><?php esc_html_e( 'Follow us on social media for news and updates on all your theme needs.', 'academica' ); ?></p>
                                <div class="wpz-onboard_content-side-section-button academica-social-icons">
                                    <a href="https://x.com/wpzoom" target="_blank" rel="noopener" title="<?php echo esc_attr( 'X' ); ?>" aria-label="<?php echo esc_attr( 'X' ); ?>" class="button button-smaller button-rounded"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M17.69 3.06 12.69 8.77 8.37 3.06H2.11l7.48 9.78-7.09 8.1h3.04l5.47-6.25 4.78 6.25h6.1l-7.79-10.3 6.62-7.58h-3.03Zm-1.07 16.06L5.65 4.78h1.81l10.84 14.34h-1.68Z"/></svg></a>
                                    <a href="https://www.facebook.com/wpzoom" target="_blank" rel="noopener" title="<?php echo esc_attr( 'Facebook' ); ?>" aria-label="<?php echo esc_attr( 'Facebook' ); ?>" class="button button-smaller button-rounded"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95Z"/></svg></a>
                                    <a href="https://www.instagram.com/wpzoom" target="_blank" rel="noopener" title="<?php echo esc_attr( 'Instagram' ); ?>" aria-label="<?php echo esc_attr( 'Instagram' ); ?>" class="button button-smaller button-rounded"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2Zm-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6Zm9.65 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/></svg></a>
                                    <a href="https://www.youtube.com/@wpzoom" target="_blank" rel="noopener" title="<?php echo esc_attr( 'YouTube' ); ?>" aria-label="<?php echo esc_attr( 'YouTube' ); ?>" class="button button-smaller button-rounded"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.6 31.6 0 0 0 0 12c0 2 .2 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1c.3-1.9.5-3.8.5-5.8s-.2-3.9-.5-5.8ZM9.6 15.6V8.4l6.3 3.6-6.3 3.6Z"/></svg></a>
                                    <a href="https://www.pinterest.com/wpzoom/" target="_blank" rel="noopener" title="<?php echo esc_attr( 'Pinterest' ); ?>" aria-label="<?php echo esc_attr( 'Pinterest' ); ?>" class="button button-smaller button-rounded"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 2C6.48 2 2 6.48 2 12c0 4.24 2.64 7.86 6.36 9.32-.09-.79-.17-2.01.03-2.87l1.17-4.97s-.3-.6-.3-1.48c0-1.39.81-2.43 1.81-2.43.86 0 1.27.64 1.27 1.41 0 .86-.55 2.15-.83 3.34-.24 1 .5 1.81 1.48 1.81 1.78 0 3.14-1.87 3.14-4.57 0-2.39-1.72-4.06-4.17-4.06-2.84 0-4.51 2.13-4.51 4.34 0 .86.33 1.78.74 2.28.08.1.09.19.07.29l-.28 1.13c-.04.18-.14.22-.33.13-1.25-.58-2.03-2.4-2.03-3.87 0-3.15 2.29-6.05 6.6-6.05 3.46 0 6.16 2.47 6.16 5.77 0 3.45-2.17 6.22-5.19 6.22-1.01 0-1.97-.53-2.29-1.15l-.62 2.37c-.23.87-.84 1.96-1.25 2.62.94.29 1.94.45 2.98.45 5.52 0 10-4.48 10-10S17.52 2 12 2Z"/></svg></a>
                                </div>
								<p class="wpz-onboard_content-side-section-content academica-fb-groups-intro"><?php esc_html_e( 'Join our Facebook group to ask questions and share your site:', 'academica' ); ?></p>
								<div class="wpz-onboard_content-side-section-button academica-fb-groups">
									<a href="<?php echo esc_url( 'https://www.facebook.com/groups/wpzoom' ); ?>" target="_blank" rel="noopener" class="button button-secondary"><?php esc_html_e( 'WPZOOM Community', 'academica' ); ?></a>
								</div>
							</div>
						</div>
					</div>

				</div>

		</div> <!-- /#tabs -->

		<?php academica_admin_page_footer(); ?>
	</div>

	<?php
}
