/**
 * Academica primary navigation.
 *
 * Small, dependency-free menu script:
 * - "Menu" button shows/hides the menu on small screens (aria-expanded).
 * - A toggle button after each parent link opens its submenu (aria-expanded),
 *   so submenus work with keyboard, touch and screen readers.
 * - Escape closes the open submenu (or the mobile menu) and returns focus.
 * - Clicking outside, or tabbing out of a submenu, closes it.
 * Without JavaScript the menu stays visible and dropdowns open on hover/focus.
 */
( function () {
	'use strict';

	var nav = document.getElementById( 'site-navigation' );
	var toggle = document.querySelector( '.menu-toggle' );
	if ( ! nav ) {
		return;
	}

	var strings = window.academicaNav || {};
	var expandText = strings.expand || 'Show submenu for %s';

	function setExpanded( button, open ) {
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	}

	function closeItem( li ) {
		li.classList.remove( 'is-open' );
		var button = li.querySelector( ':scope > .submenu-toggle' );
		if ( button ) {
			setExpanded( button, false );
		}
		li.querySelectorAll( '.is-open' ).forEach( closeItem );
	}

	function closeAll( except ) {
		nav.querySelectorAll( '.is-open' ).forEach( function ( li ) {
			if ( ! except || ! li.contains( except ) ) {
				closeItem( li );
			}
		} );
	}

	// Mobile "Menu" button.
	if ( toggle ) {
		toggle.addEventListener( 'click', function () {
			var open = toggle.getAttribute( 'aria-expanded' ) !== 'true';
			setExpanded( toggle, open );
			nav.classList.toggle( 'is-open', open );
			if ( ! open ) {
				closeAll();
			}
		} );
	}

	// Submenu toggle buttons.
	nav.querySelectorAll( 'li' ).forEach( function ( li, index ) {
		var link = li.querySelector( ':scope > a' );
		var submenu = li.querySelector( ':scope > ul' );
		if ( ! link || ! submenu ) {
			return;
		}

		if ( ! submenu.id ) {
			submenu.id = 'academica-submenu-' + index;
		}

		var button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'submenu-toggle';
		button.setAttribute( 'aria-expanded', 'false' );
		button.setAttribute( 'aria-controls', submenu.id );

		var label = document.createElement( 'span' );
		label.className = 'screen-reader-text';
		label.textContent = expandText.replace( '%s', link.textContent.trim() );
		button.appendChild( label );

		link.insertAdjacentElement( 'afterend', button );
		li.classList.add( 'has-submenu-toggle' );

		button.addEventListener( 'click', function () {
			var open = button.getAttribute( 'aria-expanded' ) !== 'true';
			closeAll( li );
			li.classList.toggle( 'is-open', open );
			setExpanded( button, open );
		} );

		// Close when focus leaves this item entirely.
		li.addEventListener( 'focusout', function ( event ) {
			if ( event.relatedTarget && ! li.contains( event.relatedTarget ) ) {
				closeItem( li );
			}
		} );
	} );

	// Escape: close the innermost open submenu, else the mobile menu.
	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key !== 'Escape' ) {
			return;
		}
		var openItems = nav.querySelectorAll( '.is-open' );
		if ( openItems.length ) {
			var li = openItems[ openItems.length - 1 ];
			closeItem( li );
			var button = li.querySelector( ':scope > .submenu-toggle' );
			if ( button ) {
				button.focus();
			}
			return;
		}
		// A submenu shown because the pointer is over it: hide it until the pointer leaves (WCAG 1.4.13).
		var hovered = nav.querySelectorAll( '.menu-item-has-children:hover' );
		if ( hovered.length ) {
			hovered.forEach( function ( item ) {
				item.classList.add( 'is-hover-dismissed' );
				item.addEventListener( 'mouseleave', function () {
					item.classList.remove( 'is-hover-dismissed' );
				}, { once: true } );
			} );
			return;
		}
		if ( toggle && nav.classList.contains( 'is-open' ) ) {
			nav.classList.remove( 'is-open' );
			setExpanded( toggle, false );
			toggle.focus();
		}
	} );

	// Click outside closes open submenus.
	document.addEventListener( 'click', function ( event ) {
		if ( ! nav.contains( event.target ) ) {
			closeAll();
		}
	} );
} )();
