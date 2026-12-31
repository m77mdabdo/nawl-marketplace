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
			if ( film ) {
				draw( Math.round( progress * ( film.frames.length - 1 ) ) );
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

		// Optional film: a frame sequence (data-film on the section) drawn on a canvas and
		// scrubbed by the scroll. Frames load coarse-to-fine so the scene works early.
		var film = null;
		function setupFilm() {
			var spec;
			try {
				spec = JSON.parse( story.dataset.film || 'null' );
			} catch ( e ) {
				spec = null;
			}
			var stage = story.querySelector( '.nawl-story__stage' );
			if ( ! spec || ! spec.count || ! stage || film ) {
				return;
			}
			var canvas = document.createElement( 'canvas' );
			canvas.className = 'nawl-story__film';
			canvas.setAttribute( 'aria-hidden', 'true' );
			stage.insertBefore( canvas, stage.firstChild );
			film = { canvas: canvas, ctx: canvas.getContext( '2d' ), frames: new Array( spec.count ), shown: -1, want: 0, base: '' };
			story.classList.add( 'has-film' );

			// Every 8th frame first, then every 4th, 2nd, then the rest.
			var order = [];
			[ 8, 4, 2, 1 ].forEach( function ( step ) {
				for ( var i = 0; i < spec.count; i += step ) {
					if ( order.indexOf( i ) === -1 ) {
						order.push( i );
					}
				}
			} );
			var next = 0;
			var timer = 0;

			function load( i ) {
				if ( film.frames[ i ] ) {
					return;
				}
				var img = new Image();
				img.decoding = 'async';
				img.onload = function () {
					if ( Math.abs( i - film.want ) <= 8 ) {
						film.shown = -1;
						draw( film.want );
					}
				};
				img.src = film.base + String( i + 1 ).padStart( 3, '0' ) + '.' + ( spec.ext || 'webp' );
				film.frames[ i ] = img;
			}
			function pump() {
				for ( var k = 0; k < 6 && next < order.length; k++ ) {
					load( order[ next++ ] );
				}
				timer = next < order.length ? window.setTimeout( pump, 60 ) : 0;
			}
			function size() {
				var ratio = Math.min( window.devicePixelRatio || 1, 2 );
				canvas.width = Math.round( canvas.clientWidth * ratio );
				canvas.height = Math.round( canvas.clientHeight * ratio );
				// Portrait screens get the tall crop, others the wide frames.
				var base = spec.small && canvas.clientHeight > canvas.clientWidth ? spec.small : spec.base;
				if ( base !== film.base ) {
					film.base = base;
					film.frames = new Array( spec.count );
					next = 0;
					window.clearTimeout( timer );
					pump();
				}
				film.shown = -1;
				draw( film.want );
			}
			window.addEventListener( 'resize', size );
			size();
		}

		// Draws the loaded frame closest to frame i, covering the canvas like object-fit: cover.
		function draw( i ) {
			if ( ! film ) {
				return;
			}
			film.want = i;
			var best = -1;
			for ( var d = 0; d < film.frames.length; d++ ) {
				var a = film.frames[ i - d ];
				var b = film.frames[ i + d ];
				if ( a && a.complete && a.naturalWidth ) {
					best = i - d;
					break;
				}
				if ( b && b.complete && b.naturalWidth ) {
					best = i + d;
					break;
				}
			}
			if ( best < 0 || best === film.shown ) {
				return;
			}
			var img = film.frames[ best ];
			var cw = film.canvas.width;
			var ch = film.canvas.height;
			var scale = Math.max( cw / img.naturalWidth, ch / img.naturalHeight );
			var w = img.naturalWidth * scale;
			var h = img.naturalHeight * scale;
			film.ctx.drawImage( img, ( cw - w ) / 2, ( ch - h ) / 2, w, h );
			film.shown = best;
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
				setupFilm();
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
