<?php
/**
 * Review notice: after two weeks of use, a polite request for a review on WordPress.org.
 * Shown on the Dashboard (and right after activation) only, until dismissed.
 *
 * @package Academica
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class academica_Notice_Review extends academica_Notices {

	/**
	 * Current user ID (each user dismisses the notice for themselves).
	 *
	 * @var int
	 */
	public $current_user_id;

	public function __construct() {
		add_action( 'wp_loaded', array( $this, 'review_notice' ), 20 );
		add_action( 'wp_loaded', array( $this, 'hide_notices' ), 15 );

		$this->current_user_id = get_current_user_id();
	}

	/**
	 * Remember when the theme was first used, and show the notice when it is due.
	 *
	 * @return void
	 */
	public function review_notice() {
		global $pagenow;

		if ( ! get_option( 'academica_theme_installed_time' ) ) {
			update_option( 'academica_theme_installed_time', time() );
		}

		// Ask for a review only after the theme has been in use for two weeks.
		if ( time() - (int) get_option( 'academica_theme_installed_time' ) < 14 * DAY_IN_SECONDS ) {
			return;
		}

		if ( ! current_user_can( 'edit_theme_options' ) || $this->get_notice_status( 'review-user-' . $this->current_user_id ) ) {
			return;
		}

		$on_dashboard = 'index.php' === $pagenow || ( 'themes.php' === $pagenow && isset( $_GET['activated'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! $on_dashboard ) {
			return;
		}

		// One notice at a time: wait until the welcome notice has been dismissed.
		if ( function_exists( 'academica_should_display_welcome_notice' ) && academica_should_display_welcome_notice() ) {
			return;
		}

		add_action( 'admin_enqueue_scripts', array( $this, 'review_notice_styles' ) );
		add_action( 'admin_notices', array( $this, 'review_notice_markup' ) );
	}

	/**
	 * The review notice uses the welcome notice's styles.
	 *
	 * @return void
	 */
	public function review_notice_styles() {
		wp_enqueue_style( 'academica-welcome-notice', get_template_directory_uri() . '/assets/admin/css/welcome-notice.css', array(), academica_asset_version( 'assets/admin/css/welcome-notice.css' ) );
	}

	/**
	 * Notice markup.
	 *
	 * @return void
	 */
	public function review_notice_markup() {
		$dismiss_url = wp_nonce_url(
			remove_query_arg( array( 'activated' ), add_query_arg( 'academica-hide-notice', 'review-user-' . $this->current_user_id ) ),
			'academica_hide_notices_nonce',
			'_academica_notice_nonce'
		);
		$review_url  = 'https://wordpress.org/support/theme/academica/reviews/?rate=5#new-post';
		?>
		<div class="notice wpz-welcome-notice academica-review-notice">
			<a class="notice-dismiss wpz-welcome-notice-hide" href="<?php echo esc_url( $dismiss_url ); ?>">
				<span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice.', 'academica' ); ?></span>
			</a>

			<div class="wpz-notice-image">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=academica' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/screenshot.png' ); ?>" width="233" alt="<?php esc_attr_e( 'Academica', 'academica' ); ?>" /></a>
			</div>

			<div class="wpz-notice-text">
				<h3><?php esc_html_e( 'Leave us a review!', 'academica' ); ?></h3>
				<p>
					<?php
					printf(
						/* translators: %s: Academica theme name, linked to the theme dashboard. */
						esc_html__( 'We hope you are enjoying the %s theme! If you can spare a moment, please consider adding a review on WordPress.org. It helps other schools and organisations find the theme, and helps us keep improving it.', 'academica' ),
						'<a href="' . esc_url( admin_url( 'admin.php?page=academica' ) ) . '"><strong>Academica</strong></a>'
					);
					?>
				</p>
				<div class="wpz-welcome-notice-button">
					<a class="button button-primary" href="<?php echo esc_url( $review_url ); ?>" target="_blank" rel="noopener">
						<span class="dashicons dashicons-star-filled" aria-hidden="true"></span>
						<?php esc_html_e( 'Leave a Review', 'academica' ); ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'academica' ); ?></span>
					</a>
					<a class="button button-secondary" href="<?php echo esc_url( $dismiss_url ); ?>"><?php esc_html_e( 'Hide this notice', 'academica' ); ?></a>
				</div>
			</div>
		</div>
		<?php
	}
}

new academica_Notice_Review();
