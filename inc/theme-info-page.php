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
	// The Academica "A" (SVG), in one colour so WordPress can tint it to the admin colour scheme.
	$icon = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNTYgMjU2Ij48cGF0aCBmaWxsPSJibGFjayIgZD0iTTUxIDE4NkwxMDcuMDU0IDM4SDE0OC40ODVMMjA0Ljc2IDE4NkgxNjMuNTUxTDE1NS4xMzIgMTYwLjc0M0gxMDAuNDA3TDkyLjIwOTYgMTg2SDUxWk0xMTAuMzc3IDEzMC4zODlIMTQ1LjE2MkwxMjcuNjU5IDc4LjEwMThMMTEwLjM3NyAxMzAuMzg5WiIvPjxyZWN0IGZpbGw9ImJsYWNrIiB4PSI1MSIgeT0iMjAwIiB3aWR0aD0iMTU0IiBoZWlnaHQ9IjE4Ii8+PC9zdmc+';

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
	return '' !== academica_companion_wporg_version();
}

/**
 * The version of Academica Companion on WordPress.org (checked once every 12 hours), or '' when
 * it isn't listed or can't be reached.
 *
 * @return string
 */
function academica_companion_wporg_version() {
	$version = get_transient( 'academica_companion_wporg_version' );
	if ( false === $version ) {
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		$api     = plugins_api( 'plugin_information', array( 'slug' => 'academica-companion', 'fields' => array( 'sections' => false ) ) );
		$version = is_wp_error( $api ) || empty( $api->version ) ? '' : (string) $api->version;
		set_transient( 'academica_companion_wporg_version', $version, 12 * HOUR_IN_SECONDS );
	}
	return (string) $version;
}

/**
 * Whether Academica Companion can import demos on this site: version 1.1 or later is
 * installed, or is on WordPress.org to install or update to.
 *
 * @return bool
 */
function academica_companion_imports_demos() {
	$file = function_exists( 'academica_get_plugin_file' ) ? academica_get_plugin_file( 'academica-companion' ) : '';
	if ( $file ) {
		if ( ! function_exists( 'get_plugin_data' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		$data = get_plugin_data( WP_PLUGIN_DIR . '/' . $file, false, false );
		if ( ! empty( $data['Version'] ) && version_compare( $data['Version'], '1.1', '>=' ) ) {
			return true;
		}
	}
	return version_compare( academica_companion_wporg_version(), '1.1', '>=' );
}

/**
 * Install and activate Academica Companion from WordPress.org (buttons on Quick Start and
 * the Import Demo page). Afterwards the button's page opens again: Import Demo then leads to
 * Companion's demo importer.
 */
function academica_install_companion() {
	check_ajax_referer( 'academica-install-companion', 'security' );

	$result = academica_install_and_activate_plugin( 'academica-companion' );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error( array( 'message' => wp_strip_all_tags( $result->get_error_message() ) ) );
	}

	$to = isset( $_POST['to'] ) ? sanitize_key( wp_unslash( $_POST['to'] ) ) : '';
	wp_send_json_success( array( 'redirect' => 'demo' === $to ? admin_url( 'admin.php?page=academica-demo' ) : admin_url( 'admin.php?page=academica' ) . '#academica-setup' ) );
}
add_action( 'wp_ajax_academica_install_companion', 'academica_install_companion' );

/**
 * Quick Start: the welcome box, with what to do about a demo and a preview of it.
 *
 * With Academica Companion 1.1+ it links to Companion's Import Demo screen, or says which demo
 * is imported. Without Companion it offers to install it (when that can be done here), and
 * otherwise links to the Import Demo page.
 *
 * @return void
 */
function academica_dashboard_welcome() {
	$customize = '<a href="' . esc_url( admin_url( 'customize.php' ) ) . '" target="_blank" class="button %s">' . esc_html__( 'Customize Academica &rarr;', 'academica' ) . '</a>';
	$preview   = get_template_directory_uri() . '/screenshot.png';
	$text      = '';
	$actions   = '';
	$demo_url  = admin_url( 'admin.php?page=academica-demo' );

	if ( function_exists( 'academica_companion_demos' ) && function_exists( 'academica_companion_demo_imported' ) ) {
		$demos    = academica_companion_demos();
		$imported = academica_companion_demo_imported();
		$demo_url = function_exists( 'academica_companion_demos_url' ) ? academica_companion_demos_url() : $demo_url;
		if ( $imported && isset( $demos[ $imported ] ) ) {
			/* translators: %s: demo name. */
			$text    = sprintf( esc_html__( 'The %s demo is imported. Replace its text and images with your own, or remove it on the Import Demo screen.', 'academica' ), '<strong>' . esc_html( $demos[ $imported ]['name'] ) . '</strong>' );
			$actions = sprintf( $customize, 'button-primary' ) . '<a href="' . esc_url( $demo_url ) . '" class="button button-secondary">' . esc_html__( 'Open Import Demo', 'academica' ) . '</a>';
			if ( ! empty( $demos[ $imported ]['preview'] ) ) {
				$preview = $demos[ $imported ]['preview'];
			}
		} else {
			$text    = esc_html__( 'Start from a demo: import a complete site with its pages, news, menus and widgets, then replace the text and images with your own. You can remove it again.', 'academica' );
			$actions = '<a href="' . esc_url( $demo_url ) . '" class="button button-primary">' . esc_html__( 'Import a demo &rarr;', 'academica' ) . '</a>' . sprintf( $customize, 'button-secondary' );
			if ( ! empty( $demos['college']['preview'] ) ) {
				$preview = $demos['college']['preview'];
			}
		}
	} elseif ( ! academica_is_plugin_active( 'academica-companion' ) && current_user_can( 'install_plugins' ) && current_user_can( 'activate_plugins' ) && academica_companion_available() ) {
		$installed = (bool) academica_get_plugin_file( 'academica-companion' );
		$text      = esc_html__( 'Start from a demo: the free Academica Companion plugin imports a complete site for you to edit, and adds an events calendar, a people directory and an alert banner.', 'academica' );
		$actions   = '<button type="button" class="button button-primary academica-install-plugin" data-action="academica_install_companion" data-to="demo"'
			. ' data-failed="' . esc_attr__( 'Something went wrong. Please install Academica Companion from Plugins > Add New.', 'academica' ) . '"'
			. ' data-nonce="' . esc_attr( wp_create_nonce( 'academica-install-companion' ) ) . '"'
			. ' data-installing="' . ( $installed ? esc_attr__( 'Activating Academica Companion...', 'academica' ) : esc_attr__( 'Installing Academica Companion...', 'academica' ) ) . '">'
			. ( $installed ? esc_html__( 'Activate Academica Companion', 'academica' ) : esc_html__( 'Install & activate Academica Companion', 'academica' ) )
			. '</button>' . sprintf( $customize, 'button-secondary' );
	} else {
		$text    = esc_html__( 'Start from a demo: import a complete site with its pages, news, menus and widgets, then replace the text and images with your own.', 'academica' );
		$actions = '<a href="' . esc_url( $demo_url ) . '" class="button button-primary">' . esc_html__( 'Import Demo &rarr;', 'academica' ) . '</a>' . sprintf( $customize, 'button-secondary' );
	}
	?>
	<div id="academica-setup" class="theme-info-wrap welcome-section academica-welcome">
		<div class="academica-welcome__text">
			<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Welcome to Academica!', 'academica' ); ?></h3>
			<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'A free theme for schools, colleges, universities and public-sector websites. Its clear, accessible design is inspired by GOV.UK and uses system fonts only, so your pages load fast and no fonts are loaded from third-party servers.', 'academica' ); ?></p>
			<p class="academica-welcome__demo"><?php echo $text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></p>
			<p class="section_footer"><?php echo $actions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></p>
			<p class="academica-install-plugin-error" role="alert" hidden></p>
		</div>
		<a class="academica-welcome__preview" href="<?php echo esc_url( $demo_url ); ?>">
			<img src="<?php echo esc_url( $preview ); ?>" width="640" height="480" alt="" />
			<span class="screen-reader-text"><?php esc_html_e( 'Import Demo', 'academica' ); ?></span>
		</a>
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
						<h1 class="wpz-onboard_title"><svg class="academica-logo" width="32" height="32" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="256" height="256" fill="#FFDD00"/><path d="M51 186L107.054 38H148.485L204.76 186H163.551L155.132 160.743H100.407L92.2096 186H51ZM110.377 130.389H145.162L127.659 78.1018L110.377 130.389Z" fill="#0B0C0C"/><rect x="51" y="200" width="154" height="18" fill="#0B0C0C"/></svg> <?php esc_html_e( 'Academica', 'academica' ); ?> <span><?php echo esc_html( $academica_edition ); ?></span></h1>
						<h2 class="wpz-onboard_framework-version">v <?php echo esc_html( wp_get_theme( get_template() )->get( 'Version' ) ); ?></h2>
					</div>

					<ul class="wpz-onboard_tabs">
                        <li class="wpz-onboard_tab wpz-onboard_tab-quick-start"><a href="<?php echo esc_url( $academica_base ); ?>#quick-start" title="<?php esc_attr_e( 'Quick Start', 'academica' ); ?>"><svg class="academica-tab-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M13 2.5 4.5 13.5h6.5l-1 8 8.5-11h-6.5l1-8Z"/></svg> <?php esc_html_e( 'Quick Start', 'academica' ); ?></a></li>

						<?php if ( academica_show_pro_upsells() ) : ?>
                        <li class="wpz-onboard_tab wpz-onboard_tab-theme-child"><a href="<?php echo esc_url( $academica_base ); ?>#vs-pro" title="<?php esc_attr_e( 'Free vs. PRO', 'academica' ); ?>"><svg class="academica-tab-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 3 2.6 5.5 6 .8-4.4 4.2 1.1 6L12 16.6l-5.3 2.9 1.1-6-4.4-4.2 6-.8L12 3Z"/></svg> <?php esc_html_e( 'Free vs. PRO', 'academica' ); ?></a></li>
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

                        <li class="wpz-onboard_tab wpz-onboard_tab-demo<?php echo 'demo' === $current ? ' ui-tabs-active ui-state-active' : ''; ?>"><a href="<?php echo esc_url( admin_url( 'admin.php?page=academica-demo' ) ); ?>" title="<?php esc_attr_e( 'Import Demo', 'academica' ); ?>"><svg class="academica-tab-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3.5" width="18" height="13.5" rx="2"/><path d="M12 6.5v6.5m0 0-2.75-2.75M12 13l2.75-2.75M8 21h8M12 17v4"/></svg> <?php esc_html_e( 'Import Demo', 'academica' ); ?></a></li>
                        <li class="wpz-onboard_tab wpz-onboard_tab-plugins<?php echo 'plugins' === $current ? ' ui-tabs-active ui-state-active' : ''; ?>"><a href="<?php echo esc_url( admin_url( 'admin.php?page=academica-plugins' ) ); ?>" title="<?php esc_attr_e( 'Recommended Plugins', 'academica' ); ?>"><svg class="academica-tab-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 2.5v4.5M15 2.5v4.5"/><path d="M6 7h12v3.5a6 6 0 0 1-12 0V7Z"/><path d="M12 16.5v5"/></svg> <?php esc_html_e( 'Recommended Plugins', 'academica' ); ?></a></li>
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

						<?php elseif ( defined( 'ACADEMICA_COMPANION_VERSION' ) && academica_companion_imports_demos() ) : ?>

							<?php // Academica Companion 1.1 and later show their own importer at this address; this is an older version with a newer one available. ?>
							<div class="theme-info-wrap welcome-section">
								<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Import a demo', 'academica' ); ?></h3>
								<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'Your version of Academica Companion can\'t import demos yet. Update it to the latest version, then come back to this page.', 'academica' ); ?></p>
								<?php if ( current_user_can( 'update_plugins' ) ) : ?>
									<p class="section_footer">
										<a href="<?php echo esc_url( admin_url( 'update-core.php' ) ); ?>" class="button button-primary"><?php esc_html_e( 'Go to Updates', 'academica' ); ?></a>
									</p>
								<?php endif; ?>
							</div>

						<?php elseif ( ! defined( 'ACADEMICA_COMPANION_VERSION' ) && academica_companion_imports_demos() ) : ?>

							<?php $academica_companion_installed = (bool) academica_get_plugin_file( 'academica-companion' ); ?>
							<div class="theme-info-wrap welcome-section">
								<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Import a demo', 'academica' ); ?></h3>
								<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'Start from a complete demo site, with its pages, news, menus and widgets, then replace the text and images with your own. The import is done by the free Academica Companion plugin, which also adds an events calendar, a people directory and an alert banner.', 'academica' ); ?></p>

								<?php if ( current_user_can( 'install_plugins' ) && current_user_can( 'activate_plugins' ) ) : ?>
									<p class="section_footer">
										<button type="button" class="button button-primary academica-install-plugin" data-action="academica_install_companion" data-to="demo" data-failed="<?php esc_attr_e( 'Something went wrong. Please install Academica Companion from Plugins > Add New.', 'academica' ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'academica-install-companion' ) ); ?>" data-installing="<?php echo $academica_companion_installed ? esc_attr__( 'Activating Academica Companion...', 'academica' ) : esc_attr__( 'Installing Academica Companion...', 'academica' ); ?>">
											<?php echo $academica_companion_installed ? esc_html__( 'Activate Academica Companion', 'academica' ) : esc_html__( 'Install & activate Academica Companion', 'academica' ); ?>
										</button>
										<a href="<?php echo esc_url( 'https://demo.wpzoom.com/academica/' ); ?>" target="_blank" rel="noopener" class="button button-secondary"><?php esc_html_e( 'View the demo &rarr;', 'academica' ); ?></a>
									</p>
									<p class="academica-install-plugin-error" role="alert" hidden></p>
								<?php else : ?>
									<p><?php esc_html_e( 'Ask a site administrator to install the Academica Companion plugin.', 'academica' ); ?></p>
								<?php endif; ?>
							</div>

						<?php else : ?>

							<?php // Until Academica Companion 1.1 is on WordPress.org: Inspiro Starter Sites imports the demo. ?>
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
 * Quick Start: what the new Academica PRO adds, as cards like the ones on its own Features screen,
 * each marked as coming in PRO.
 *
 * @return void
 */
function academica_pro_teaser_list() {
	$icons = array(
		'demos'     => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M3 8h18"/><path d="M8 21h8M12 17v4"/>',
		'slideshow' => '<rect x="5" y="4.5" width="14" height="11" rx="2"/><path d="M2 7.5v5M22 7.5v5"/><path d="M9 19.5h.01M12 19.5h.01M15 19.5h.01"/>',
		'courses'   => '<path d="m2.5 9 9.5-4.5L21.5 9 12 13.5 2.5 9Z"/><path d="M6.5 11v4.5c0 1.4 2.5 2.5 5.5 2.5s5.5-1.1 5.5-2.5V11"/><path d="M21.5 9v5.5"/>',
		'documents' => '<path d="M7 3h7l5 5v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v5h5"/><path d="M9 13h6M9 17h6"/>',
		'notices'   => '<path d="M4 10v4a1 1 0 0 0 1 1h2l8 4V5L7 9H5a1 1 0 0 0-1 1Z"/><path d="M18 9.5a3.5 3.5 0 0 1 0 5"/><path d="M8 15.5v3a1.5 1.5 0 0 0 3 0v-1.6"/>',
		'members'   => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.8a3.5 3.5 0 0 1 0 6.4"/><path d="M18.5 14.6c1.9.9 3 2.8 3 5.4"/>',
		'header'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/><rect x="6.5" y="12" width="8" height="5" rx="1"/>',
		'design'    => '<path d="M12 3.5s6 6.2 6 10.5a6 6 0 0 1-12 0c0-4.3 6-10.5 6-10.5Z"/><path d="M9 14.5a3 3 0 0 0 3 3"/>',
		'search'    => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
	);
	$cards = array(
		'demos'     => array( __( '9 more demos', 'academica' ), __( 'Universities, colleges, primary and secondary schools, adult learning, a council and an education authority.', 'academica' ) ),
		'slideshow' => array( __( 'Hero slideshow', 'academica' ), __( 'A slideshow at the top of the front page and a Slideshow block, with pause and keyboard controls.', 'academica' ) ),
		'courses'   => array( __( 'Courses', 'academica' ), __( 'Course pages with levels and departments, and a filterable course list.', 'academica' ) ),
		'documents' => array( __( 'Documents and policies', 'academica' ), __( 'A library of policies, forms and reading lists, with review dates and search.', 'academica' ) ),
		'notices'   => array( __( 'Noticeboard', 'academica' ), __( 'Short dated notices for a class, year or course, which drop off after their end date.', 'academica' ) ),
		'members'   => array( __( 'Members', 'academica' ), __( 'Student, Parent and Staff roles, private pages and a My area page.', 'academica' ) ),
		'header'    => array( __( 'Header add-ons', 'academica' ), __( 'A top bar, a sticky header and mega menus.', 'academica' ) ),
		'design'    => array( __( 'Design options', 'academica' ), __( 'A light header and footer, larger text, rounded corners and a high visibility focus style.', 'academica' ) ),
		'search'    => array( __( 'Better search', 'academica' ), __( 'Results from pages, news, courses, events, people and documents, with a filter by type.', 'academica' ) ),
	);

	echo '<ul class="academica-pro-cards" role="list">';
	foreach ( $cards as $key => $card ) {
		echo '<li class="academica-pro-card">';
		echo '<svg class="academica-pro-card__icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $key ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG shapes.
		echo '<h4 class="academica-pro-card__title">' . esc_html( $card[0] ) . '</h4>';
		echo '<p class="academica-pro-card__text">' . esc_html( $card[1] ) . '</p>';
		echo '<span class="academica-pro-card__status"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/></svg>' . esc_html__( 'In Academica PRO', 'academica' ) . '</span>';
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * The Academica PRO upgrade page on wpzoom.com, tagged with where on the dashboard the link sits.
 *
 * @param string $content Where the link is ('quick-start', 'vs-pro' or 'sidebar').
 * @return string
 */
function academica_pro_upgrade_url( $content ) {
	return add_query_arg(
		array(
			'utm_source'   => 'wpadmin',
			'utm_medium'   => 'academica-lite',
			'utm_campaign' => 'theme-page',
			'utm_content'  => sanitize_key( $content ),
		),
		'https://www.wpzoom.com/themes/academica/upgrade/'
	);
}

/**
 * The WPZOOM newsletter form: the user's email, filled in and editable. A plain HTML form that
 * posts to wpzoom.com in a new tab, so nothing is sent until the user clicks the button, and
 * wpzoom.com asks them to confirm by email.
 *
 * @param string $context Where it is shown, for the field's id.
 * @return void
 */
function academica_newsletter_form( $context ) {
	$id   = 'academica-newsletter-' . sanitize_key( $context );
	$user = wp_get_current_user();
	?>
	<form class="academica-newsletter" action="<?php echo esc_url( 'https://www.wpzoom.com/wp-json/wpzoom/v1/subscribe/product' ); ?>" method="post" target="_blank">
		<label class="screen-reader-text" for="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Your email address', 'academica' ); ?></label>
		<span class="academica-newsletter__row">
			<input type="email" id="<?php echo esc_attr( $id ); ?>" name="email" value="<?php echo esc_attr( $user->user_email ); ?>" autocomplete="email" required />
			<input type="hidden" name="form" value="product-academica-newsletter" />
			<input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="academica-newsletter__trap" />
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Subscribe', 'academica' ); ?></button>
		</span>
		<span class="academica-newsletter__note"><?php esc_html_e( 'Opens wpzoom.com in a new tab to confirm. Unsubscribe at any time.', 'academica' ); ?></span>
	</form>
	<?php
}

/**
 * Theme dashboard page.
 *
 * @return void
 */
function academica_display_theme_page() {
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

								<?php academica_dashboard_welcome(); ?>

								<?php
								/**
								 * Fires on the Quick Start tab of the theme dashboard, after the welcome box and before
								 * Customize & Configure. Academica PRO shows its feature switches here.
								 *
								 * @since 3.1.1
								 */
								do_action( 'academica_admin_quick_start' );
								?>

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

										<?php
										// WPZOOM AI Connect: install and activate it in one click, or open it. Only where it can run
										// (WordPress 6.9+, the Abilities API).
										if ( class_exists( 'WPZOOM_AI_Connect_Installer' ) && 'unsupported' !== WPZOOM_AI_Connect_Installer::state() ) :
											?>
										<div class="section">
											<h4><svg width="26" height="26" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.98359 8.70108L5.58302 9.30884C6.78512 9.76562 7.73437 10.7149 8.19115 11.917L8.7989 13.5164C8.90953 13.8075 9.18856 14 9.49999 14C9.81143 14 10.0905 13.8075 10.2011 13.5164L10.8088 11.917C11.2656 10.7149 12.2149 9.76562 13.417 9.30884L15.0164 8.70108C15.3075 8.59046 15.5 8.31143 15.5 7.99999C15.5 7.68856 15.3075 7.40953 15.0164 7.2989L13.417 6.69115C12.2149 6.23437 11.2656 5.28512 10.8088 4.08302L10.2011 2.48359C10.0905 2.19247 9.81143 2 9.49999 2C9.18856 2 8.90953 2.19247 8.7989 2.48359L8.19115 4.08302C7.73437 5.28512 6.78513 6.23437 5.58302 6.69115L3.98359 7.2989C3.69247 7.40953 3.5 7.68856 3.5 7.99999C3.5 8.31143 3.69247 8.59046 3.98359 8.70108Z" stroke="#000" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.5 14.75V11.75M2 13.25H5M2.75 4.25V1.25M1.25 2.75H4.25" stroke="#000" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php esc_html_e( 'Edit with AI', 'academica' ); ?></h4>
											<p class="about">
												<?php esc_html_e( 'Connect Claude or ChatGPT to your site with the free WPZOOM AI Connect plugin, then just ask: change colors and layouts, add pages and sections, or replace the demo content with your own.', 'academica' ); ?>
											</p>
											<p class="section_footer">
												<?php
												WPZOOM_AI_Connect_Installer::button(
													array(
														'source' => 'academica-theme-dashboard',
														'class'  => 'button button-primary',
														'labels' => array(
															'install'           => __( 'Install AI Connect', 'academica' ),
															'activate'          => __( 'Activate AI Connect', 'academica' ),
															'open'              => __( 'Open AI Connect', 'academica' ),
															'installing'        => __( 'Installing AI Connect…', 'academica' ),
															'activating'        => __( 'Activating…', 'academica' ),
															'done'              => __( 'Done. Opening AI Connect…', 'academica' ),
															'failed'            => __( 'That did not work:', 'academica' ),
															'fallback'          => __( 'Install it from WordPress instead', 'academica' ),
															'error_unsupported' => __( 'WPZOOM AI Connect needs WordPress 6.9 or newer.', 'academica' ),
															'error_install'     => __( 'You are not allowed to install plugins on this site.', 'academica' ),
															'error_activate'    => __( 'You are not allowed to activate plugins on this site.', 'academica' ),
															'error_files'       => __( 'WordPress could not write the plugin files here.', 'academica' ),
														),
													)
												);
												?>
												<a href="<?php echo esc_url( 'https://www.wpzoom.com/plugins/ai-connect/' ); ?>" target="_blank" rel="noopener" class="button button-secondary"><?php esc_html_e( 'Learn more', 'academica' ); ?></a>
											</p>
										</div>
										<?php endif; ?>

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
								<div class="theme-info-wrap academica-pro-teaser">
									<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Academica PRO', 'academica' ); ?> <span class="academica-pro-badge"><?php esc_html_e( 'Now available', 'academica' ); ?></span></h3>
									<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'Academica PRO is an add-on for this theme. You keep your design, settings and content, and add:', 'academica' ); ?></p>

									<?php academica_pro_teaser_list(); ?>

									<p class="academica-pro-actions">
										<a href="<?php echo esc_url( academica_pro_upgrade_url( 'quick-start' ) ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Upgrade to Academica PRO &rarr;', 'academica' ); ?></a>
									</p>
								</div><!-- /.theme-info-wrap -->
								<?php endif; ?>

							</div>

							<?php if ( academica_show_pro_upsells() ) : ?>
							<div id="vs-pro" class="wpz-onboard_content-main-tab">

								<div class="theme-info-wrap">
									<h3 class="wpz-onboard_content-main-title"><?php esc_html_e( 'Academica vs. Academica PRO', 'academica' ); ?></h3>
									<p class="wpz-onboard_content-main-intro"><?php esc_html_e( 'Academica PRO is an add-on for this theme, so you can upgrade without changing your design or content. Here is what it adds.', 'academica' ); ?></p>

									<div class="theme-comparison">
										<table>
											<thead class="theme-comparison-header">
												<tr>
													<th class="table-feature-title"><h3><?php esc_html_e( 'Feature', 'academica' ); ?></h3></th>
													<th><h3><?php esc_html_e( 'Academica', 'academica' ); ?></h3></th>
													<th><h3><?php esc_html_e( 'Academica PRO', 'academica' ); ?></h3></th>
												</tr>
											</thead>
											<tbody>
												<?php
												$academica_rows = array(
													array( __( 'Accessible design, colour schemes and bundled fonts', 'academica' ), true, true ),
													array( __( 'Events calendar, people directory and alert banner (with the free Academica Companion plugin)', 'academica' ), true, true ),
													array( __( 'Demos to import', 'academica' ), __( '1 college demo', 'academica' ), __( '10 demos, from primary schools to universities', 'academica' ) ),
													array( __( 'Hero slideshow', 'academica' ), false, true ),
													array( __( 'Courses with levels, departments and a filterable course list', 'academica' ), false, true ),
													array( __( 'Documents, policies and reading lists', 'academica' ), false, true ),
													array( __( 'Noticeboard for classes, years and courses', 'academica' ), false, true ),
													array( __( 'Members: Student, Parent and Staff roles, private pages and a My area page', 'academica' ), false, true ),
													array( __( 'Header add-ons: top bar, sticky header and mega menus', 'academica' ), false, true ),
													array( __( 'Search across courses, events, people and documents', 'academica' ), false, true ),
													array( __( 'Design options and presets', 'academica' ), false, true ),
													array( __( 'Support', 'academica' ), __( 'Support forum', 'academica' ), __( 'Email support', 'academica' ) ),
												);
												foreach ( $academica_rows as $academica_row ) :
													?>
												<tr>
													<td><h3><?php echo esc_html( $academica_row[0] ); ?></h3></td>
													<?php foreach ( array( $academica_row[1], $academica_row[2] ) as $academica_cell ) : ?>
													<td>
														<?php
														if ( true === $academica_cell ) {
															echo $academica_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
														} elseif ( false === $academica_cell ) {
															echo $academica_cross; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
														} else {
															echo esc_html( $academica_cell );
														}
														?>
													</td>
													<?php endforeach; ?>
												</tr>
												<?php endforeach; ?>
											</tbody>
										</table>
									</div>

									<p class="academica-pro-actions">
										<a href="<?php echo esc_url( academica_pro_upgrade_url( 'vs-pro' ) ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Upgrade to Academica PRO &rarr;', 'academica' ); ?></a>
									</p>

								</div>
							</div>
							<?php endif; ?>

						</div>

						<div class="wpz-onboard_content-side">

							<?php if ( academica_show_pro_upsells() ) : ?>
							<div class="wpz-onboard_content-side-section discover-premium">
								<h3 class="wpz-onboard_content-side-section-title"><?php esc_html_e( 'Academica PRO', 'academica' ); ?> <span class="academica-pro-badge"><?php esc_html_e( 'Now available', 'academica' ); ?></span></h3>
								<img class="discover-premium__shot" src="<?php echo esc_url( get_template_directory_uri() . '/assets/admin/images/academica-pro.jpg' ); ?>" srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/admin/images/academica-pro.jpg' ); ?> 700w, <?php echo esc_url( get_template_directory_uri() . '/assets/admin/images/academica-pro@2x.jpg' ); ?> 1400w" sizes="(max-width: 782px) 100vw, 360px" width="700" height="500" loading="lazy" alt="<?php esc_attr_e( 'A university homepage from one of the new Academica PRO demos', 'academica' ); ?>" />
								<p class="wpz-onboard_content-side-section-content"><?php esc_html_e( 'Academica PRO adds 9 more demos, a hero slideshow, courses, a documents library, a noticeboard and member areas to this theme.', 'academica' ); ?></p>

								<div class="wpz-onboard_content-side-section-button">
									<a href="<?php echo esc_url( academica_pro_upgrade_url( 'sidebar' ) ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Upgrade to Academica PRO', 'academica' ); ?></a>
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

							<div class="wpz-onboard_content-side-section academica-newsletter-section">
								<h3 class="wpz-onboard_content-side-section-title"><?php esc_html_e( 'WPZOOM newsletter', 'academica' ); ?></h3>
								<p class="wpz-onboard_content-side-section-content"><?php esc_html_e( 'Theme updates, guides and offers from WPZOOM, the makers of Academica.', 'academica' ); ?></p>
								<?php academica_newsletter_form( 'sidebar' ); ?>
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
