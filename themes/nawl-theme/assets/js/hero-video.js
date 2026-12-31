/**
 * Starts the home hero video only when motion is welcome and data is not being saved,
 * and wires the pause/play button (WCAG 2.2.2: moving content can be paused).
 */
( function () {
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var saveData = navigator.connection && navigator.connection.saveData;

	document.querySelectorAll( '.nawl-hero' ).forEach( function ( hero ) {
		var video = hero.querySelector( 'video' );
		var button = hero.querySelector( '.nawl-hero__toggle' );
		if ( ! video || reduce || saveData ) {
			return;
		}

		function show( playing ) {
			if ( ! button ) {
				return;
			}
			button.hidden = false;
			button.classList.toggle( 'is-paused', ! playing );
			button.setAttribute( 'aria-label', playing ? button.dataset.labelPause : button.dataset.labelPlay );
		}

		var play = video.play();
		if ( play && play.then ) {
			play.then( function () { show( true ); } ).catch( function () { show( false ); } );
		}

		if ( button ) {
			button.addEventListener( 'click', function () {
				if ( video.paused ) {
					video.play();
					show( true );
				} else {
					video.pause();
					show( false );
				}
			} );
		}
	} );
} )();
