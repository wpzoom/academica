/**
 * Academica: Post Layout panel in the block editor sidebar (Post tab).
 * Saves the `_academica_post_layout` post meta.
 */
( function ( wp, config ) {
	if ( ! wp || ! wp.plugins || ! config ) {
		return;
	}
	var el = wp.element.createElement;
	var Panel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || ( wp.editPost && wp.editPost.PluginDocumentSettingPanel );
	var RadioControl = wp.components.RadioControl;
	var useSelect = wp.data.useSelect;
	var useDispatch = wp.data.useDispatch;

	if ( ! Panel ) {
		return;
	}

	function PostLayoutPanel() {
		var layout = useSelect( function ( select ) {
			var meta = select( 'core/editor' ).getEditedPostAttribute( 'meta' ) || {};
			return meta._academica_post_layout || '';
		}, [] );
		var editPost = useDispatch( 'core/editor' ).editPost;

		return el(
			Panel,
			{ name: 'academica-post-layout', title: config.title, className: 'academica-post-layout-panel' },
			el( RadioControl, {
				label: config.title,
				hideLabelFromVision: true,
				help: config.help,
				selected: layout,
				options: config.choices,
				onChange: function ( value ) {
					editPost( { meta: { _academica_post_layout: value } } );
				},
			} )
		);
	}

	wp.plugins.registerPlugin( 'academica-post-layout', { render: PostLayoutPanel } );
} )( window.wp, window.academicaPostLayout );
