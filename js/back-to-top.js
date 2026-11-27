/**
 * Back-to-top button: shows after scrolling down, returns to the top and
 * moves keyboard focus to the start of the page.
 */
( function () {
	'use strict';

	var btn = document.getElementById( 'academica-back-to-top' );
	if ( ! btn ) {
		return;
	}

	var threshold = 300;
	var ticking = false;

	function update() {
		btn.classList.toggle( 'is-visible', window.scrollY > threshold );
		ticking = false;
	}

	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			window.requestAnimationFrame( update );
			ticking = true;
		}
	}, { passive: true } );

	btn.addEventListener( 'click', function ( event ) {
		event.preventDefault();
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } );

		// Move focus to the start of the page, like following a "#top" link would.
		var start = document.querySelector( '.skip-link' ) || document.body;
		if ( start === document.body ) {
			document.body.setAttribute( 'tabindex', '-1' );
		}
		start.focus( { preventScroll: true } );
	} );

	update();
} )();
