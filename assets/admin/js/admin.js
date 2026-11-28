/**
 * Academica admin pages: dashboard tabs and the "Install Inspiro Starter Sites" button.
 */
( function ( $ ) {
	'use strict';

	var settings = window.academicaAdmin || {};

	$( function () {
		// Dashboard: Quick Start / Free vs. PRO switch in place, the other tabs are links to their pages.
		if ( $.fn.tabs && $( '#tabs' ).length ) {
			$( '#tabs' ).tabs( {
				beforeLoad: function () {
					return false;
				},
				beforeActivate: function ( event, ui ) {
					var href = ui.newTab.find( 'a' ).attr( 'href' ) || '';
					if ( href.charAt( 0 ) !== '#' ) {
						window.location.href = href;
						return false;
					}
				}
			} );
		}

		// Import Demo page: install and activate Inspiro Starter Sites, then reload the page with the importer.
		$( '#academica-install-starter-sites' ).on( 'click', function () {
			var $btn = $( this );
			var $err = $( '.academica-install-starter-sites-error' );
			var label = $btn.text();

			$btn.prop( 'disabled', true ).text( $btn.data( 'installing' ) );
			$err.attr( 'hidden', true );

			$.post( settings.ajaxUrl, {
				action: 'academica_install_starter_sites',
				security: settings.starterSitesNonce
			} ).done( function ( res ) {
				if ( res && res.success ) {
					window.location.href = res.data.redirect;
					return;
				}
				$err.text( res && res.data && res.data.message ? res.data.message : settings.starterSitesFailed ).removeAttr( 'hidden' );
				$btn.prop( 'disabled', false ).text( label );
			} ).fail( function () {
				$err.text( settings.starterSitesFailed ).removeAttr( 'hidden' );
				$btn.prop( 'disabled', false ).text( label );
			} );
		} );
	} );
}( jQuery ) );
