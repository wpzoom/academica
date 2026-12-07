<?php
/**
 * Customizer preview: a button on each widget area that opens its widgets in
 * the Customizer.
 *
 * @package Academica
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The button for one widget area. Only in the Customizer preview.
 *
 * @since 3.1.0
 *
 * @param string $sidebar_id Widget area ID.
 * @return string HTML, or an empty string outside the preview.
 */
function academica_widget_area_shortcut( $sidebar_id ) {
	global $wp_registered_sidebars;

	if ( ! is_customize_preview() || ! isset( $wp_registered_sidebars[ $sidebar_id ] ) ) {
		return '';
	}
	$name = $wp_registered_sidebars[ $sidebar_id ]['name'];
	return sprintf(
		'<button type="button" class="academica-area-shortcut" data-widget-area="%1$s"><svg width="14" height="14" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path fill="currentColor" d="M13.89 3.39l2.71 2.72c.46.46.42 1.24.03 1.64l-8.01 8.02-5.56 1.16 1.16-5.58s7.6-7.63 7.99-8.03c.39-.39 1.22-.39 1.68.07zm-2.73 2.79l-5.59 5.61 1.11 1.11 5.54-5.65zm-2.97 8.23l5.58-5.6-1.07-1.08-5.59 5.6z"/></svg><span class="screen-reader-text">%2$s </span>%3$s</button>',
		esc_attr( $sidebar_id ),
		/* translators: Hidden text before a widget area's name, on its button in the Customizer preview. */
		esc_html__( 'Edit widgets:', 'academica' ),
		esc_html( $name )
	);
}

/**
 * Print the button before the widgets of each area.
 *
 * @param string $sidebar_id Widget area ID.
 */
function academica_print_widget_area_shortcut( $sidebar_id ) {
	echo academica_widget_area_shortcut( $sidebar_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the function.
}
add_action( 'dynamic_sidebar_before', 'academica_print_widget_area_shortcut' );

/**
 * Preview: the buttons' styles.
 */
function academica_widget_area_shortcut_assets() {
	wp_enqueue_style(
		'academica-customize-preview',
		get_template_directory_uri() . '/css/customize-preview.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' ) . '.' . filemtime( get_template_directory() . '/css/customize-preview.css' )
	);
}
add_action( 'customize_preview_init', 'academica_widget_area_shortcut_assets' );
