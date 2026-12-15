/* Hlavička: rozbalení menu klikem, hamburger, zmenšení při scrollu, tlačítko Nahoru. Bez jQuery. */
( function () {
	'use strict';
	var header = document.getElementById( 'kv-header' );
	if ( ! header ) { return; }
	var nav = document.getElementById( 'kv-nav' );
	var burger = header.querySelector( '.kv-header__toggle' );
	var toggles = header.querySelectorAll( '.kv-nav__toggle' );

	function closeAll( except ) {
		toggles.forEach( function ( t ) {
			if ( t !== except ) {
				t.setAttribute( 'aria-expanded', 'false' );
				t.parentNode.classList.remove( 'is-open' );
			}
		} );
	}

	toggles.forEach( function ( t ) {
		t.addEventListener( 'click', function ( e ) {
			e.stopPropagation();
			var open = t.getAttribute( 'aria-expanded' ) === 'true';
			closeAll( t );
			t.setAttribute( 'aria-expanded', open ? 'false' : 'true' );
			t.parentNode.classList.toggle( 'is-open', ! open );
		} );
	} );

	document.addEventListener( 'click', function () { closeAll( null ); } );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) {
			closeAll( null );
			setMenu( false );
		}
	} );

	function setMenu( open ) {
		if ( ! burger || ! nav ) { return; }
		burger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		nav.classList.toggle( 'is-open', open );
		document.documentElement.classList.toggle( 'kv-nav-open', open );
	}
	if ( burger ) {
		burger.addEventListener( 'click', function ( e ) {
			e.stopPropagation();
			setMenu( burger.getAttribute( 'aria-expanded' ) !== 'true' );
		} );
	}
	if ( nav ) { nav.addEventListener( 'click', function ( e ) { e.stopPropagation(); } ); }

	var top = document.getElementById( 'kv-top' );
	var ticking = false;
	function onScroll() {
		var y = window.pageYOffset || document.documentElement.scrollTop;
		// Hystereze: zmenší se po 60 px, zvětší až pod 8 px, aby lišta u vrcholu neblikala.
		var small = header.classList.contains( 'is-scrolled' );
		if ( ! small && y > 60 ) { header.classList.add( 'is-scrolled' ); }
		else if ( small && y < 8 ) { header.classList.remove( 'is-scrolled' ); }
		if ( top ) { top.classList.toggle( 'is-visible', y > 400 ); }
		ticking = false;
	}
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) { ticking = true; window.requestAnimationFrame( onScroll ); }
	}, { passive: true } );
	onScroll();

	if ( top ) {
		top.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );
	}
}() );
