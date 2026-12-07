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

		// One-click "install and activate" buttons, then go to the page that uses the plugin:
		// Inspiro Starter Sites (Import Demo page) and Academica Companion (Quick Start and Import Demo).
		$( '#academica-install-starter-sites, .academica-install-plugin' ).on( 'click', function () {
			var $btn = $( this );
			var $err = $btn.is( '#academica-install-starter-sites' ) ? $( '.academica-install-starter-sites-error' ) : $btn.closest( '.theme-info-wrap' ).find( '.academica-install-plugin-error' );
			var label = $btn.text();

			$btn.prop( 'disabled', true ).text( $btn.data( 'installing' ) );
			$err.attr( 'hidden', true );

			$.post( settings.ajaxUrl, {
				action: $btn.data( 'action' ) || 'academica_install_starter_sites',
				security: $btn.data( 'nonce' ) || settings.starterSitesNonce,
				to: $btn.data( 'to' ) || ''
			} ).done( function ( res ) {
				if ( res && res.success ) {
					window.location.href = res.data.redirect;
					if ( res.data.redirect.indexOf( '#' ) > -1 ) {
						window.location.reload();
					}
					return;
				}
				$err.text( res && res.data && res.data.message ? res.data.message : ( $btn.data( 'failed' ) || settings.starterSitesFailed ) ).removeAttr( 'hidden' );
				$btn.prop( 'disabled', false ).text( label );
			} ).fail( function () {
				$err.text( $btn.data( 'failed' ) || settings.starterSitesFailed ).removeAttr( 'hidden' );
				$btn.prop( 'disabled', false ).text( label );
			} );
		} );
	} );
}( jQuery ) );
