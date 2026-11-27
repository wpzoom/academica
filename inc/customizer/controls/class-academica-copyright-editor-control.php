<?php
/**
 * Copyright text editor with click-to-copy tags (same UI as Inspiro's).
 *
 * @package Academica
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Small visual editor (bold, italic, underline, link) for the footer copyright.
 */
class Academica_Customize_Copyright_Editor_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'academica-copyright-editor';

	/**
	 * No server-side render: the editor is printed in the JS template below,
	 * which runs early enough for WordPress to also print the editor scripts
	 * (same approach as Inspiro's copyright editor).
	 */
	public function render_content() {}

	/**
	 * JS template with the editor and the tag list.
	 */
	public function content_template() {
		if ( ! function_exists( 'wp_editor' ) ) {
			require_once ABSPATH . WPINC . '/class-wp-editor.php';
		}
		?>
		<span class="customize-control-title">{{ data.label }}</span>
		<?php
		$value = get_theme_mod( 'academica_footer_copyright', academica_footer_copyright_default() );
		wp_editor(
			(string) $value,
			'academica_footer_copyright_editor',
			array(
				'media_buttons' => false,
				'textarea_rows' => 4,
				'teeny'         => true,
				'quicktags'     => true,
				'tinymce'       => array(
					'toolbar1' => 'bold,italic,underline,|,link,unlink',
					'toolbar2' => '',
					'wpautop'  => false,
				),
			)
		);
		?>
		<p class="description customize-control-description"><?php esc_html_e( 'Available tags (click to copy):', 'academica' ); ?></p>
		<div class="academica-copyright-tags">
			<?php
			$tags = array(
				'{copyright}'    => '©',
				'{current-year}' => wp_date( 'Y' ),
				'{site-title}'   => get_bloginfo( 'name' ),
			);
			foreach ( $tags as $tag => $preview ) :
				?>
				<div class="academica-copyright-tag-row">
					<input type="text" readonly value="<?php echo esc_attr( $tag ); ?>" class="academica-copyright-tag" onclick="this.select(); document.execCommand('copy');" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: placeholder tag. */ __( 'Copy %s', 'academica' ), $tag ) ); ?>" />
					<span class="academica-copyright-tag-preview">&rarr; <?php echo esc_html( $preview ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
		<style>
			.academica-copyright-tags { display: flex; flex-direction: column; gap: 4px; margin-top: 6px; }
			.academica-copyright-tag-row { display: flex; align-items: center; gap: 8px; }
			.academica-copyright-tag { width: auto !important; min-width: 0 !important; padding: 2px 8px !important; font-family: monospace; font-size: 12px; cursor: pointer; background: #f0f0f1; border: 1px solid #c3c4c7; border-radius: 3px; color: #2c3338; text-align: center; flex: 0 0 auto; }
			.academica-copyright-tag:hover { background: #e0e0e0; }
			.academica-copyright-tag:focus { border-color: #2271b1; box-shadow: 0 0 0 1px #2271b1; outline: none; }
			.academica-copyright-tag-preview { font-size: 12px; color: #757575; font-style: italic; }
		</style>
		<?php
	}
}
