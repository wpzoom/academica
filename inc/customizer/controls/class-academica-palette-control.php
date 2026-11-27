<?php
/**
 * Visual colour palette selector (same UI as Inspiro's palette control).
 *
 * @package Academica
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Palette cards: each card shows a scheme's colours; clicking one selects it.
 */
class Academica_Customize_Palette_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'academica-palette';

	/**
	 * Enqueue control styles.
	 */
	public function enqueue() {
		wp_enqueue_style(
			'academica-palette-control',
			get_template_directory_uri() . '/inc/customizer/controls/palette-control.css',
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}

	/**
	 * Data for the JS template.
	 */
	public function to_json() {
		parent::to_json();
		$this->json['value']    = $this->value();
		$this->json['link']     = $this->get_link();
		$this->json['palettes'] = array();

		foreach ( academica_color_schemes() as $slug => $scheme ) {
			$this->json['palettes'][ $slug ] = array(
				'id'     => $slug,
				'label'  => $scheme['label'],
				'colors' => array(
					__( 'Header', 'academica' ) => $scheme['header'],
					__( 'Accent', 'academica' ) => $scheme['accent'],
					__( 'Text', 'academica' )   => $scheme['text'],
				),
			);
		}
	}

	/**
	 * JS template.
	 */
	public function content_template() {
		?>
		<# if ( data.label ) { #>
			<span class="customize-control-title">{{{ data.label }}}</span>
		<# } #>
		<# if ( data.description ) { #>
			<span class="description customize-control-description">{{{ data.description }}}</span>
		<# } #>
		<div class="customize-control-content academica-palette-control-wrapper">
			<input type="hidden" class="academica-palette-input" value="{{ data.value }}" {{{ data.link }}} />
			<div class="academica-palette-options" role="radiogroup" aria-label="{{ data.label }}">
				<# _.each( data.palettes, function( palette ) { #>
					<button type="button" role="radio" aria-checked="{{ data.value === palette.id ? 'true' : 'false' }}" class="academica-palette-option {{ data.value === palette.id ? 'selected' : '' }}" data-palette="{{ palette.id }}">
						<span class="academica-palette-label">{{ palette.label }}</span>
						<span class="academica-palette-colors" aria-hidden="true">
							<# _.each( palette.colors, function( color, key ) { #>
								<span class="academica-palette-color" style="background-color: {{ color }}" title="{{ key }}: {{ color }}"></span>
							<# }); #>
						</span>
					</button>
				<# }); #>
			</div>
			<p class="academica-palette-custom-note" <# if ( 'custom' !== data.value ) { #>hidden<# } #>><?php esc_html_e( 'Custom colours: adjust them below, or pick a scheme above.', 'academica' ); ?></p>
		</div>
		<?php
	}
}
