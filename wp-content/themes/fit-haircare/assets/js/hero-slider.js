/**
 * FIT hero slider — crossfade carousel for the 3-scent homepage hero.
 *
 * Progressive enhancement: without JS the first slide renders statically and
 * no controls exist. With JS, arrows/dots are injected, autoplay starts
 * (unless prefers-reduced-motion), pausing on hover/focus/hidden tab.
 * Keyboard: arrows/Home/End on the slider region. Touch: horizontal swipe.
 */
( function () {
	'use strict';

	var sliders = document.querySelectorAll( '.fit-hero-slider' );
	if ( ! sliders.length ) {
		return;
	}

	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var AUTOPLAY_MS = 6500;

	sliders.forEach( function ( slider ) {
		var slides = Array.prototype.slice.call( slider.querySelectorAll( '.fit-hero-slide' ) );
		if ( slides.length < 2 ) {
			return;
		}

		var current = Math.max( 0, slides.findIndex( function ( s ) { return s.classList.contains( 'is-active' ); } ) );
		var timer = null;
		var playing = false;

		function setInert( slide, inactive ) {
			slide.setAttribute( 'aria-hidden', inactive ? 'true' : 'false' );
			Array.prototype.forEach.call( slide.querySelectorAll( 'a, button' ), function ( el ) {
				if ( inactive ) {
					el.setAttribute( 'tabindex', '-1' );
				} else {
					el.removeAttribute( 'tabindex' );
				}
			} );
		}

		function goTo( index, focus ) {
			var next = ( index + slides.length ) % slides.length;
			if ( next === current ) {
				return;
			}
			slides[ current ].classList.remove( 'is-active' );
			setInert( slides[ current ], true );
			current = next;
			slides[ current ].classList.add( 'is-active' );
			setInert( slides[ current ], false );
			dots.forEach( function ( dot, i ) {
				dot.setAttribute( 'aria-selected', i === current ? 'true' : 'false' );
			} );
			if ( focus ) {
				var heading = slides[ current ].querySelector( 'h1, h2' );
				if ( heading ) {
					heading.setAttribute( 'tabindex', '-1' );
					heading.focus( { preventScroll: true } );
				}
			}
		}

		function stop() {
			playing = false;
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		}

		function play() {
			if ( playing || reduceMotion.matches || document.hidden ) {
				return;
			}
			playing = true;
			timer = window.setInterval( function () {
				goTo( current + 1, false );
			}, AUTOPLAY_MS );
		}

		// --- Controls (injected; no dead buttons without JS) ---
		var chevron = function ( dir ) {
			return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' +
				( dir === 'prev' ? 'M15 5l-7 7 7 7' : 'M9 5l7 7-7 7' ) +
				'" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>';
		};
		var prev = document.createElement( 'button' );
		prev.type = 'button';
		prev.className = 'fit-hero-slider__arrow fit-hero-slider__arrow--prev';
		prev.setAttribute( 'aria-label', 'Slide trước' );
		prev.innerHTML = chevron( 'prev' );
		var next = document.createElement( 'button' );
		next.type = 'button';
		next.className = 'fit-hero-slider__arrow fit-hero-slider__arrow--next';
		next.setAttribute( 'aria-label', 'Slide sau' );
		next.innerHTML = chevron( 'next' );

		var dotsWrap = document.createElement( 'div' );
		dotsWrap.className = 'fit-hero-slider__dots';
		var dots = slides.map( function ( slide, i ) {
			var dot = document.createElement( 'button' );
			dot.type = 'button';
			dot.className = 'fit-hero-slider__dot';
			dot.setAttribute( 'aria-label', 'Tới slide ' + ( i + 1 ) );
			dot.setAttribute( 'aria-selected', i === current ? 'true' : 'false' );
			dot.addEventListener( 'click', function () {
				goTo( i, false );
				stop(); play();
			} );
			dotsWrap.appendChild( dot );
			return dot;
		} );

		prev.addEventListener( 'click', function () { goTo( current - 1, false ); stop(); play(); } );
		next.addEventListener( 'click', function () { goTo( current + 1, false ); stop(); play(); } );

		slider.appendChild( prev );
		slider.appendChild( next );
		slider.appendChild( dotsWrap );
		slider.classList.add( 'is-enhanced' );

		// Initial aria state.
		slides.forEach( function ( slide, i ) {
			setInert( slide, i !== current );
		} );

		// Keyboard on the slider region.
		slider.addEventListener( 'keydown', function ( e ) {
			var handled = true;
			if ( e.key === 'ArrowLeft' ) {
				goTo( current - 1, false );
			} else if ( e.key === 'ArrowRight' ) {
				goTo( current + 1, false );
			} else if ( e.key === 'Home' ) {
				goTo( 0, false );
			} else if ( e.key === 'End' ) {
				goTo( slides.length - 1, false );
			} else {
				handled = false;
			}
			if ( handled ) {
				e.preventDefault();
				stop(); play();
			}
		} );

		// Pause on hover/focus; resume on leave.
		slider.addEventListener( 'mouseenter', stop );
		slider.addEventListener( 'mouseleave', play );
		slider.addEventListener( 'focusin', stop );
		slider.addEventListener( 'focusout', function ( e ) {
			if ( ! slider.contains( e.relatedTarget ) ) {
				play();
			}
		} );
		document.addEventListener( 'visibilitychange', function () {
			if ( document.hidden ) {
				stop();
			} else {
				play();
			}
		} );
		reduceMotion.addEventListener( 'change', function () {
			stop();
			play();
		} );

		// Touch swipe.
		var touchX = null;
		slider.addEventListener( 'touchstart', function ( e ) {
			touchX = e.changedTouches[ 0 ].clientX;
		}, { passive: true } );
		slider.addEventListener( 'touchend', function ( e ) {
			if ( touchX === null ) {
				return;
			}
			var dx = e.changedTouches[ 0 ].clientX - touchX;
			touchX = null;
			if ( Math.abs( dx ) > 48 ) {
				goTo( current + ( dx < 0 ? 1 : -1 ), false );
				stop(); play();
			}
		}, { passive: true } );

		play();
	} );
} )();
