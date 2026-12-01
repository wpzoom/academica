/**
 * Customizer live preview: colour settings update the theme's CSS variables
 * instantly, without reloading the preview.
 */
( function ( api ) {
	'use strict';

	var root = document.documentElement;

	// The button on a widget area: ask the Customizer to open that area's widgets.
	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( '.academica-area-shortcut' ) : null;
		if ( button ) {
			event.preventDefault();
			api.preview.send( 'academica-focus-widget-area', button.getAttribute( 'data-widget-area' ) );
		}
	} );
	var DEFAULT = '#1b4f8f';

	// Same maths as academica_darken_hex() in PHP: mix with black.
	function darken( hex, amount ) {
		hex = String( hex || '' ).replace( '#', '' );
		if ( 3 === hex.length ) {
			hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
		}
		if ( ! /^[0-9a-f]{6}$/i.test( hex ) ) {
			return '';
		}
		var out = '#';
		for ( var i = 0; i < 6; i += 2 ) {
			var c = Math.round( parseInt( hex.substr( i, 2 ), 16 ) * ( 1 - amount ) );
			out += ( '0' + c.toString( 16 ) ).slice( -2 );
		}
		return out;
	}

	function setVar( name, value ) {
		if ( value ) {
			root.style.setProperty( name, value );
		} else {
			root.style.removeProperty( name );
		}
	}

	api( 'academica-accent-color', function ( setting ) {
		setting.bind( function ( value ) {
			value = value || DEFAULT;
			setVar( '--ask-accent', value );
			setVar( '--ask-accent-dark', darken( value, 0.25 ) );
		} );
	} );

	api( 'header-background-color', function ( setting ) {
		setting.bind( function ( value ) {
			setVar( '--ask-header', value || DEFAULT );
		} );
	} );

	// Empty footer colour = follow the header colour. Set it here too: removing
	// the variable would leave a saved footer colour from the page's own CSS.
	api( 'footer-background-color', function ( setting ) {
		setting.bind( function ( value ) {
			setVar( '--ask-footer', value || 'var(--ask-header, #1b4f8f)' );
		} );
	} );

	api( 'academica-body-text-color', function ( setting ) {
		setting.bind( function ( value ) {
			setVar( '--ask-text', value );
		} );
	} );

	// Header text colour, or "blank" when "Display Site Title and Tagline" is off.
	api( 'header_textcolor', function ( setting ) {
		setting.bind( function ( value ) {
			var hidden = 'blank' === value;
			document.body.classList.toggle( 'academica-hide-header-text', hidden );
			if ( ! hidden ) {
				value = String( value || '' ).replace( '#', '' );
				setVar( '--ask-header-text', value ? '#' + value : '' );
			}
		} );
	} );

	// Site title and tagline text.
	api( 'blogname', function ( setting ) {
		setting.bind( function ( value ) {
			var link = document.querySelector( '#site-title a' );
			if ( link ) {
				link.textContent = value;
			}
		} );
	} );

	api( 'blogdescription', function ( setting ) {
		setting.bind( function ( value ) {
			var desc = document.getElementById( 'site-description' );
			if ( desc ) {
				desc.textContent = value;
			}
		} );
	} );
	// Logo width (the logo itself is refreshed by the "academica_site_branding" partial).
	api( 'academica_logo_width', function ( setting ) {
		setting.bind( function ( value ) {
			var style = document.getElementById( 'academica-logo-width-preview' );
			if ( ! style ) {
				style = document.createElement( 'style' );
				style.id = 'academica-logo-width-preview';
				document.head.appendChild( style );
			}
			value = parseInt( value, 10 );
			style.textContent = value > 0 ? '#logo .custom-logo{width:' + value + 'px;}' : '#logo .custom-logo{width:auto;}';
		} );
	} );

	// Back-to-top button.
	function backToTop() {
		return document.getElementById( 'academica-back-to-top' );
	}

	api( 'academica_back_to_top_enable', function ( setting ) {
		setting.bind( function ( value ) {
			var btn = backToTop();
			if ( btn ) {
				btn.hidden = ! value;
				btn.classList.toggle( 'is-visible', !! value && window.scrollY > 300 );
			}
		} );
	} );

	api( 'academica_back_to_top_bg', function ( setting ) {
		setting.bind( function ( value ) {
			var btn = backToTop();
			if ( btn ) {
				btn.style[ value ? 'setProperty' : 'removeProperty' ]( '--ask-btt-bg', value );
			}
		} );
	} );

	api( 'academica_back_to_top_icon', function ( setting ) {
		setting.bind( function ( value ) {
			var btn = backToTop();
			if ( btn ) {
				btn.style[ value ? 'setProperty' : 'removeProperty' ]( '--ask-btt-icon', value );
			}
		} );
	} );

	// Header > Show the search form.
	api( 'academica_header_search', function ( value ) {
		value.bind( function ( show ) {
			var search = document.getElementById( 'search' );
			if ( search ) {
				search.hidden = ! show;
			}
		} );
	} );
} )( wp.customize );
