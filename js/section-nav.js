/**
 * Sidebar page lists (the Pages widget, a Navigation Menu widget or the Page List block in a
 * sidebar): each page with sub-pages gets a button that shows or hides them. Only the branch
 * with the current page starts open. Without JavaScript every branch stays open.
 */
( function () {
	'use strict';

	var settings = window.academicaSectionNav || {};
	var label = settings.label || 'Pages under %s';
	var count = 0;
	var current = '.current_page_item, .current_page_ancestor, .current_page_parent, .current-menu-item, .current-menu-ancestor, .current-menu-parent';
	var roots = document.querySelectorAll( '.column-narrow .widget_pages, .column-narrow .widget_nav_menu, .column-narrow .academica-page-nav' );

	Array.prototype.forEach.call( roots, function ( root ) {
		Array.prototype.forEach.call( root.querySelectorAll( 'li' ), function ( item ) {
			var link = null;
			var sub = null;
			Array.prototype.forEach.call( item.children, function ( child ) {
				if ( ! link && 'A' === child.tagName ) {
					link = child;
				}
				if ( ! sub && 'UL' === child.tagName ) {
					sub = child;
				}
			} );
			if ( ! link || ! sub || ! sub.querySelector( 'li' ) ) {
				return;
			}

			var open = item.matches( current );
			count++;
			sub.id = sub.id || 'academica-subnav-' + count;

			var button = document.createElement( 'button' );
			button.type = 'button';
			button.className = 'academica-subnav-toggle';
			button.setAttribute( 'aria-controls', sub.id );
			button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			button.innerHTML = '<span class="screen-reader-text"></span><svg width="14" height="9" viewBox="0 0 14 9" aria-hidden="true" focusable="false"><path d="M1.5 1.5 7 7l5.5-5.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
			button.firstChild.textContent = label.replace( '%s', link.textContent.trim() );

			item.classList.add( 'academica-subnav-parent' );
			link.insertAdjacentElement( 'afterend', button );
			sub.hidden = ! open;

			button.addEventListener( 'click', function () {
				var expanded = 'true' === button.getAttribute( 'aria-expanded' );
				button.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );
				sub.hidden = expanded;
			} );
		} );
	} );
}() );
