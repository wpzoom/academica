/**
 * Customizer controls: the Color Scheme select fills in the colour settings.
 * Editing any of those colours by hand switches the scheme to "Custom".
 */
( function ( api, schemes ) {
	'use strict';

	var fields = {
		header: 'header-background-color',
		footer: 'footer-background-color',
		accent: 'academica-accent-color',
		text: 'academica-body-text-color'
	};
	var applying = false;

	// Copy a scheme's colours into the individual settings.
	function applyScheme( slug ) {
		var preset = schemes[ slug ];
		if ( ! preset ) {
			return;
		}
		applying = true;
		Object.keys( fields ).forEach( function ( key ) {
			var setting = api( fields[ key ] );
			if ( setting ) {
				setting.set( preset[ key ] );
			}
		} );
		applying = false;
	}

	function normalise( value ) {
		return String( value || '' ).toLowerCase();
	}

	// A widget area's button in the preview: open that area's widgets.
	api.bind( 'ready', function () {
		api.previewer.bind( 'academica-focus-widget-area', function ( sidebarId ) {
			var section = api.section( 'sidebar-widgets-' + sidebarId );
			if ( section ) {
				section.focus();
			}
		} );
	} );

	api.bind( 'ready', function () {
		var scheme = api( 'academica_color_scheme' );
		if ( ! scheme ) {
			return;
		}

		// Choosing a scheme: copy its colours into the individual settings.
		scheme.bind( applyScheme );

		// Editing a colour by hand: mark the scheme as Custom when it no longer matches.
		Object.keys( fields ).forEach( function ( key ) {
			var setting = api( fields[ key ] );
			if ( ! setting ) {
				return;
			}
			setting.bind( function ( value ) {
				if ( applying ) {
					return;
				}
				var preset = schemes[ scheme.get() ];
				if ( preset && normalise( preset[ key ] ) !== normalise( value ) ) {
					scheme.set( 'custom' );
				}
			} );
		} );
	} );
	// Palette cards (same behaviour as Inspiro's palette control).
	api.controlConstructor[ 'academica-palette' ] = api.Control.extend( {
		ready: function () {
			var control = this;
			var container = this.container[0];
			var note = container.querySelector( '.academica-palette-custom-note' );

			function render( value ) {
				container.querySelectorAll( '.academica-palette-option' ).forEach( function ( option ) {
					var selected = option.getAttribute( 'data-palette' ) === value;
					option.classList.toggle( 'selected', selected );
					option.setAttribute( 'aria-checked', selected ? 'true' : 'false' );
				} );
				if ( note ) {
					note.hidden = 'custom' !== value;
				}
			}

			container.addEventListener( 'click', function ( event ) {
				var option = event.target.closest( '.academica-palette-option' );
				if ( option ) {
					var slug = option.getAttribute( 'data-palette' );
					if ( control.setting.get() === slug ) {
						// Already chosen, but a colour may have been saved that
						// isn't the scheme's: put all of its colours back.
						applyScheme( slug );
					} else {
						control.setting.set( slug );
					}
				}
			} );

			control.setting.bind( render );
			render( control.setting.get() );
		}
	} );

	// Copyright editor: keep the setting in sync with the visual and text editors.
	// Bound immediately, because the editor may initialise before "ready".
	var copyrightEditorId = 'academica_footer_copyright_editor';

	function setCopyright( value ) {
		var setting = api( 'academica_footer_copyright' );
		if ( setting ) {
			setting.set( value );
		}
	}

	if ( window.jQuery ) {
		window.jQuery( document ).on( 'tinymce-editor-init', function ( event, editor ) {
			if ( editor.id === copyrightEditorId ) {
				editor.on( 'input change keyup undo redo', function () {
					setCopyright( editor.getContent() );
				} );
			}
		} );
	}

	document.addEventListener( 'input', function ( event ) {
		if ( event.target && event.target.id === copyrightEditorId ) {
			setCopyright( event.target.value );
		}
	} );
} )( wp.customize, window.academicaColorSchemes || {} );
