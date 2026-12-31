/**
 * Home "How Nawl works" story: while the reader scrolls through the section, one pinned
 * scene moves from chapter to chapter (slow zoom, crossfade, numbered captions).
 * Without JavaScript, or when the reader asks for reduced motion, the chapters stay a
 * plain list, so nothing is hidden and nothing moves.
 */
( function () {
	var motion = window.matchMedia ? window.matchMedia( '(prefers-reduced-motion: reduce)' ) : null;

	document.querySelectorAll( '.nawl-story' ).forEach( function ( story ) {
		var track = story.querySelector( '.nawl-story__track' );
		var chapters = Array.prototype.slice.call( story.querySelectorAll( '.nawl-story__chapter' ) );
		var bar = story.querySelector( '.nawl-story__progress span' );
		var count = chapters.length;
		var frame = 0;
		var active = -1;

		if ( ! track || ! count ) {
			return;
		}

		function clamp( v, min, max ) {
			return Math.min( max, Math.max( min, v ) );
		}

		function render() {
			frame = 0;
			var rect = track.getBoundingClientRect();
			var room = rect.height - window.innerHeight;
			var progress = room > 0 ? clamp( -rect.top / room, 0, 1 ) : 0;
			// Position in chapters: 0 at the start of chapter 1, count at the end of the last.
			var at = progress * count;

			chapters.forEach( function ( chapter, i ) {
				var local = at - i;
				// Crossfade window around each chapter boundary, as a share of one chapter.
				var w = 0.2;
				var fadeIn = i === 0 ? 1 : clamp( ( local + w / 2 ) / w, 0, 1 );
				// Captions take turns: the old one is gone before the new one appears.
				var textIn = i === 0 ? 1 : clamp( local / ( w / 2 ), 0, 1 );
				var textOut = i === count - 1 ? 1 : clamp( ( 1 - local ) / ( w / 2 ), 0, 1 );
				// Later pictures sit on top, so a picture only fades in.
				chapter.style.setProperty( '--in', fadeIn.toFixed( 3 ) );
				chapter.style.setProperty( '--o', ( textIn * textOut ).toFixed( 3 ) );
				chapter.style.setProperty( '--t', clamp( local, 0, 1 ).toFixed( 3 ) );
			} );

			var current = clamp( Math.floor( at ), 0, count - 1 );
			if ( current !== active ) {
				active = current;
				chapters.forEach( function ( chapter, i ) {
					chapter.classList.toggle( 'is-active', i === current );
				} );
			}
			if ( bar ) {
				bar.style.transform = 'scaleX(' + progress.toFixed( 4 ) + ')';
			}
		}

		function request() {
			if ( ! frame ) {
				frame = window.requestAnimationFrame( render );
			}
		}

		function setup() {
			var on = ! ( motion && motion.matches );
			story.classList.toggle( 'is-scrolly', on );
			if ( on ) {
				// Fetch every scene once the story is a screen away, so none is blank mid-scroll.
				var eager = function () {
					chapters.forEach( function ( chapter ) {
						var img = chapter.querySelector( 'img' );
						if ( img ) {
							img.loading = 'eager';
						}
					} );
				};
				if ( 'IntersectionObserver' in window ) {
					var watch = new IntersectionObserver( function ( entries ) {
						if ( entries[ 0 ].isIntersecting ) {
							eager();
							watch.disconnect();
						}
					}, { rootMargin: '100% 0px' } );
					watch.observe( story );
				} else {
					eager();
				}
				window.addEventListener( 'scroll', request, { passive: true } );
				window.addEventListener( 'resize', request );
				render();
			} else {
				window.removeEventListener( 'scroll', request );
				window.removeEventListener( 'resize', request );
				chapters.forEach( function ( chapter ) {
					chapter.style.removeProperty( '--in' );
					chapter.style.removeProperty( '--o' );
					chapter.style.removeProperty( '--t' );
					chapter.classList.remove( 'is-active' );
				} );
			}
		}

		setup();
		if ( motion && motion.addEventListener ) {
			motion.addEventListener( 'change', setup );
		}
	} );
}() );
