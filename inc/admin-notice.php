<?php
/**
 * Welcome notice after theme activation.
 *
 * @package Academica
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'academica_should_display_welcome_notice' ) ) {
	/**
	 * Whether to show the welcome notice: on the Dashboard and right after activation, until dismissed.
	 *
	 * @return bool
	 */
	function academica_should_display_welcome_notice() {
		global $pagenow;

		if ( ! current_user_can( 'edit_theme_options' ) || get_option( 'academica_notice_welcome' ) ) {
			return false;
		}

		return 'index.php' === $pagenow || ( 'themes.php' === $pagenow && isset( $_GET['activated'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
}

if ( ! function_exists( 'academica_welcome_notice_styles' ) ) {
	/**
	 * Styles of the welcome notice.
	 *
	 * @return void
	 */
	function academica_welcome_notice_styles() {
		if ( academica_should_display_welcome_notice() ) {
			wp_enqueue_style( 'academica-welcome-notice', get_template_directory_uri() . '/assets/admin/css/welcome-notice.css', array(), academica_asset_version( 'assets/admin/css/welcome-notice.css' ) );
		}
	}
}
add_action( 'admin_enqueue_scripts', 'academica_welcome_notice_styles' );

if ( ! function_exists( 'academica_admin_notice' ) ) {
	/**
	 * Welcome Notice after Theme Activation
	 *
	 * @return void
	 */
	function academica_admin_notice() {
		if ( academica_should_display_welcome_notice() ) {
			academica_welcome_notice();
		}
	}
}
add_action( 'admin_notices', 'academica_admin_notice' );

if ( ! function_exists( 'academica_hide_notice' ) ) {
	/**
	 * Hide Welcome Notice in WordPress Dashboard
	 *
	 * @return void
	 */
	function academica_hide_notice() {
		if ( isset( $_GET['academica-hide-notice'] ) && isset( $_GET['_academica_notice_nonce'] ) ) {
			if ( ! check_admin_referer( 'academica_hide_notices_nonce', '_academica_notice_nonce' ) ) {
				wp_die( esc_html__( 'Action failed. Please refresh the page and retry.', 'academica' ) );
			}

			if ( ! current_user_can( 'edit_theme_options' ) ) {
				wp_die( esc_html__( 'You do not have the necessary permission to perform this action.', 'academica' ) );
			}

			$hide_notice = sanitize_key( wp_unslash( $_GET['academica-hide-notice'] ) );

			// Only the welcome notice is stored here; the review notice keeps its own list (inc/admin/academica-notices.php).
			if ( 'welcome' === $hide_notice ) {
				update_option( 'academica_notice_welcome', 1 );
			}
		}
	}
}
add_action( 'wp_loaded', 'academica_hide_notice' );

if ( ! function_exists( 'academica_welcome_notice_companion_url' ) ) {
	/**
	 * Where the welcome notice's Academica Companion button goes: WordPress's own install or
	 * activate screen, or '' when Companion is active, can't be offered or the user can't install plugins.
	 *
	 * @return string
	 */
	function academica_welcome_notice_companion_url() {
		if ( ! function_exists( 'academica_get_plugin_file' ) || ! function_exists( 'academica_companion_available' ) || academica_is_plugin_active( 'academica-companion' ) ) {
			return '';
		}

		$file = academica_get_plugin_file( 'academica-companion' );

		if ( $file ) {
			return current_user_can( 'activate_plugins' ) ? wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file ) : '';
		}

		if ( ! current_user_can( 'install_plugins' ) || ! academica_companion_available() ) {
			return '';
		}

		return wp_nonce_url( admin_url( 'update.php?action=install-plugin&plugin=academica-companion' ), 'install-plugin_academica-companion' );
	}
}

if ( ! function_exists( 'academica_welcome_notice' ) ) {
	/**
	 * Content of Welcome Notice in WordPress Dashboard
	 *
	 * @return void
	 */
	function academica_welcome_notice() {
		$dashboard_url = admin_url( 'admin.php?page=academica' );
		$companion_url = academica_welcome_notice_companion_url();
		?>
		<div class="notice wpz-welcome-notice">
			<a class="notice-dismiss wpz-welcome-notice-hide" href="<?php echo esc_url( wp_nonce_url( remove_query_arg( array( 'activated' ), add_query_arg( 'academica-hide-notice', 'welcome' ) ), 'academica_hide_notices_nonce', '_academica_notice_nonce' ) ); ?>">
				<span class="screen-reader-text">
					<?php esc_html_e( 'Dismiss this notice.', 'academica' ); ?>
				</span>
			</a>

			<div class="wpz-notice-image">
				<a href="<?php echo esc_url( $dashboard_url ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/screenshot.png' ); ?>" width="233" alt="<?php esc_attr_e( 'Academica', 'academica' ); ?>" /></a>
			</div>

			<div class="wpz-notice-text">

				<h3><?php esc_html_e( 'Welcome to Academica', 'academica' ); ?></h3>
				<p>
				<?php
				printf(
					/* translators: %1$s: Academica theme, %2$s: anchor tag open, %3$s: anchor tag close */
					esc_html__( 'Thank you for installing the %1$s theme! To get started, visit the %2$stheme dashboard%3$s, or import the demo to set up a complete website for your school, college or organisation in a few clicks.', 'academica' ),
					'Academica',
					'<a href="' . esc_url( $dashboard_url ) . '">',
					'</a>'
				);
				?>
				</p>
				<?php if ( $companion_url ) : ?>
					<p><?php esc_html_e( 'The free Academica Companion plugin adds events, a people directory and an alert banner. The theme works without it.', 'academica' ); ?></p>
				<?php endif; ?>
				<div class="wpz-welcome-notice-button">
					<?php if ( $companion_url ) : ?>
						<a class="button button-primary" href="<?php echo esc_url( $companion_url ); ?>">
							<?php echo academica_get_plugin_file( 'academica-companion' ) ? esc_html__( 'Activate Academica Companion', 'academica' ) : esc_html__( 'Install Academica Companion', 'academica' ); ?>
						</a>
					<?php endif; ?>
					<a class="button <?php echo $companion_url ? 'button-secondary' : 'button-primary'; ?>" href="<?php echo esc_url( $dashboard_url ); ?>">
						<?php
						/* translators: %s: Academica theme */
						printf( esc_html__( '%s Dashboard &rarr;', 'academica' ), 'Academica' );
						?>
					</a>
					<?php if ( ! $companion_url && current_user_can( 'manage_options' ) ) : ?>
						<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'admin.php?page=academica-demo' ) ); ?>">
							<?php esc_html_e( 'Import Demo &rarr;', 'academica' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
