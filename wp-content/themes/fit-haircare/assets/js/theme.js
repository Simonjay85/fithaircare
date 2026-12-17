/* FIT Haircare storefront interactions. */
( function () {
	'use strict';

	var reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var gsap = window.gsap || null;

	function icon( name ) {
		var paths = {
			pause: '<path d="M8 5v14M16 5v14"/>',
			play: '<path d="m8 5 11 7-11 7V5Z"/>',
		};
		return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' + paths[ name ] + '</svg>';
	}

	function initHero() {
		var hero = document.querySelector( '[data-fit-hero]' );
		if ( ! hero ) {
			return;
		}

		var scenes = Array.prototype.slice.call( hero.querySelectorAll( '[data-fit-hero-scene]' ) );
		var tabs = Array.prototype.slice.call( hero.querySelectorAll( '[data-fit-hero-tab]' ) );
		var progress = tabs.map( function ( tab ) {
			return tab.querySelector( '[data-fit-hero-progress]' );
		} );
		var title = hero.querySelector( '[data-fit-hero-title]' );
		var line = hero.querySelector( '[data-fit-hero-line]' );
		var kicker = hero.querySelector( '[data-fit-hero-kicker]' );
		var description = hero.querySelector( '[data-fit-hero-description]' );
		var link = hero.querySelector( '[data-fit-hero-link]' );
		var action = hero.querySelector( '[data-fit-hero-action]' );
		var toggle = hero.querySelector( '[data-fit-hero-toggle]' );
		var current = Math.max( 0, tabs.findIndex( function ( tab ) {
			return tab.classList.contains( 'is-active' );
		} ) );
		var paused = reducedMotion.matches;
		var visible = true;
		var fallbackTimer = 0;
		var duration = 9500;
		var touchStart = null;

		function stopProgress() {
			window.clearTimeout( fallbackTimer );
			if ( gsap ) {
				progress.forEach( function ( bar ) {
					if ( bar ) {
						gsap.killTweensOf( bar );
						gsap.set( bar, { scaleX: 0 } );
					}
				} );
			} else {
				progress.forEach( function ( bar ) {
					if ( bar ) {
						bar.style.transform = 'scaleX(0)';
					}
				} );
			}
		}

		function canPlay() {
			return ! paused && visible && ! document.hidden && ! reducedMotion.matches && ! document.querySelector( '[data-fit-cart-dialog][open]' );
		}

		function startProgress() {
			stopProgress();
			if ( ! canPlay() || ! progress[ current ] ) {
				return;
			}
			if ( gsap ) {
				gsap.to( progress[ current ], {
					scaleX: 1,
					duration: duration / 1000,
					ease: 'none',
					onComplete: function () {
						showSlide( current + 1 );
					},
				} );
			} else {
				progress[ current ].style.transition = 'transform ' + duration + 'ms linear';
				window.requestAnimationFrame( function () {
					progress[ current ].style.transform = 'scaleX(1)';
				} );
				fallbackTimer = window.setTimeout( function () {
					showSlide( current + 1 );
				}, duration );
			}
		}

		function setPaused( nextPaused ) {
			paused = Boolean( nextPaused );
			hero.classList.toggle( 'is-playing', canPlay() );
			if ( toggle ) {
				toggle.setAttribute( 'aria-pressed', paused ? 'true' : 'false' );
				toggle.setAttribute( 'aria-label', paused ? 'Phát trình chiếu' : 'Tạm dừng trình chiếu' );
				toggle.innerHTML = icon( paused ? 'play' : 'pause' );
			}
			if ( canPlay() ) {
				startProgress();
			} else {
				stopProgress();
			}
		}

		function showSlide( index, shouldAnimate ) {
			if ( ! tabs.length ) {
				return;
			}
			current = ( index + tabs.length ) % tabs.length;
			hero.classList.toggle( 'fit-hero--warm', current > 0 );
			var selected = tabs[ current ];
			scenes.forEach( function ( scene, sceneIndex ) {
				scene.classList.toggle( 'is-active', sceneIndex === current );
			} );
			tabs.forEach( function ( tab, tabIndex ) {
				var active = tabIndex === current;
				tab.classList.toggle( 'is-active', active );
				tab.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
			} );
			if ( kicker ) {
				kicker.textContent = selected.dataset.kicker || '';
			}
			if ( title ) {
				title.textContent = selected.dataset.title || '';
			}
			if ( line ) {
				line.textContent = selected.dataset.line || '';
			}
			if ( description ) {
				description.textContent = selected.dataset.description || '';
			}
			if ( link ) {
				link.href = selected.dataset.url || link.href;
			}
			if ( action ) {
				action.textContent = selected.dataset.action || '';
			}
			stopProgress();
			if ( shouldAnimate && gsap && ! reducedMotion.matches ) {
				gsap.fromTo( hero.querySelector( '.fit-hero__content' ), { autoAlpha: 0, y: 12 }, { autoAlpha: 1, y: 0, duration: 0.45, ease: 'power2.out' } );
			}
			if ( canPlay() ) {
				startProgress();
			}
		}

		tabs.forEach( function ( tab, index ) {
			tab.addEventListener( 'click', function () {
				setPaused( true );
				showSlide( index, true );
			} );
		} );
		var previous = hero.querySelector( '[data-fit-hero-prev]' );
		var next = hero.querySelector( '[data-fit-hero-next]' );
		if ( previous ) {
			previous.addEventListener( 'click', function () { showSlide( current - 1, true ); } );
		}
		if ( next ) {
			next.addEventListener( 'click', function () { showSlide( current + 1, true ); } );
		}
		if ( toggle ) {
			toggle.addEventListener( 'click', function () { setPaused( ! paused ); } );
		}
		hero.addEventListener( 'touchstart', function ( event ) {
			if ( event.touches && event.touches[ 0 ] ) {
				touchStart = { x: event.touches[ 0 ].clientX, y: event.touches[ 0 ].clientY };
			}
		}, { passive: true } );
		hero.addEventListener( 'touchend', function ( event ) {
			if ( ! touchStart || ! event.changedTouches || ! event.changedTouches[ 0 ] ) {
				return;
			}
			var deltaX = event.changedTouches[ 0 ].clientX - touchStart.x;
			var deltaY = event.changedTouches[ 0 ].clientY - touchStart.y;
			if ( Math.abs( deltaX ) > 55 && Math.abs( deltaX ) > Math.abs( deltaY ) * 1.4 ) {
				showSlide( current - Math.sign( deltaX ), true );
			}
			touchStart = null;
		}, { passive: true } );
		var cartDialog = document.querySelector( '[data-fit-cart-dialog]' );
		if ( cartDialog && 'MutationObserver' in window ) {
			new MutationObserver( function () {
				if ( canPlay() ) {
					startProgress();
				} else {
					stopProgress();
				}
			} ).observe( cartDialog, { attributes: true, attributeFilter: [ 'open' ] } );
		}
		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				visible = Boolean( entries[ 0 ] && entries[ 0 ].isIntersecting );
				if ( canPlay() ) {
					startProgress();
				} else {
					stopProgress();
				}
			}, { threshold: 0.15 } ).observe( hero );
		}
		document.addEventListener( 'visibilitychange', function () {
			if ( canPlay() ) {
				startProgress();
			} else {
				stopProgress();
			}
		} );
		reducedMotion.addEventListener( 'change', function ( event ) {
			if ( event.matches ) {
				setPaused( true );
			} else {
				setPaused( false );
			}
		} );
		showSlide( current, false );
		setPaused( paused );
	}

	function initHeader() {
		var header = document.querySelector( '[data-fit-header]' );
		if ( ! header ) {
			return;
		}
		function updateHeader() {
			header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		}
		updateHeader();
		window.addEventListener( 'scroll', updateHeader, { passive: true } );
		var megaItems = header.querySelectorAll( '[data-fit-mega]' );
		function closeMega( item ) {
			item.classList.remove( 'is-open' );
			var t = item.querySelector( '.fit-nav__mega-trigger' );
			if ( t ) t.setAttribute( 'aria-expanded', 'false' );
		}
		megaItems.forEach( function (item) {
			var trigger = item.querySelector( '.fit-nav__mega-trigger' );
			if ( ! trigger ) return;
			trigger.addEventListener( 'click', function () {
				var willOpen = ! item.classList.contains( 'is-open' );
				megaItems.forEach( closeMega );
				if ( willOpen ) {
					item.classList.add( 'is-open' );
					trigger.setAttribute( 'aria-expanded', 'true' );
				}
			} );
			item.addEventListener( 'keydown', function (event) {
				if ( event.key === 'Escape' ) {
					closeMega( item );
					trigger.focus();
				}
			} );
		} );
		document.addEventListener( 'click', function (event) {
			megaItems.forEach( function (item) {
				if ( ! item.contains( event.target ) ) closeMega( item );
			} );
		} );
		header.querySelectorAll( '.fit-mobile-menu a' ).forEach( function (link) {
			link.addEventListener( 'click', function () {
				var menu = link.closest( '.fit-mobile-menu' );
				if ( menu ) {
					menu.open = false;
				}
			} );
		} );
	}

	function initFilters() {
		document.querySelectorAll( '[data-fit-filters]' ).forEach( function (filterGroup) {
			var scope = filterGroup.closest( 'section, main' ) || document;
			var grid = scope.querySelector( '[data-fit-product-grid]' );
			if ( ! grid ) {
				return;
			}
			filterGroup.addEventListener( 'click', function ( event ) {
				var button = event.target.closest( '[data-fit-filter]' );
				if ( ! button || ! filterGroup.contains( button ) ) {
					return;
				}
				var filter = button.dataset.fitFilter || 'all';
				filterGroup.querySelectorAll( '[data-fit-filter]' ).forEach( function (item) {
					item.setAttribute( 'aria-pressed', item === button ? 'true' : 'false' );
				} );
				grid.querySelectorAll( '[data-fit-product-card]' ).forEach( function (card) {
					var matches = filter === 'all' || card.dataset.fitCategory === filter;
					card.hidden = ! matches;
					card.classList.toggle( 'is-filtered-out', ! matches );
				} );
				grid.querySelectorAll( '[data-fit-group]' ).forEach( function (group) {
					group.hidden = ! group.querySelector( '[data-fit-product-card]:not([hidden])' );
				} );
			} );
			var wanted = new URLSearchParams( window.location.search ).get( 'danh-muc' );
			if ( wanted ) {
				var wantedBtn = filterGroup.querySelector( '[data-fit-filter="' + wanted + '"]' );
				if ( wantedBtn ) wantedBtn.click();
			}
		} );
	}

	function initCart() {
		var dialog = document.querySelector( '[data-fit-cart-dialog]' );
		if ( ! dialog ) {
			return;
		}

		function openDialog() {
			if ( typeof dialog.showModal === 'function' && ! dialog.open ) {
				dialog.showModal();
				document.body.classList.add( 'fit-dialog-open' );
			}
		}

		function closeDialog() {
			if ( dialog.open ) {
				dialog.close();
			}
			document.body.classList.remove( 'fit-dialog-open' );
		}

		document.addEventListener( 'click', function ( event ) {
			var trigger = event.target.closest( '[data-fit-open-cart]' );
			if ( trigger ) {
				if ( typeof dialog.showModal === 'function' ) {
					event.preventDefault();
					openDialog();
				}
				return;
			}
			if ( event.target.closest( '[data-fit-close-dialog]' ) ) {
				closeDialog();
				return;
			}
			if ( event.target === dialog ) {
				closeDialog();
				return;
			}
			var changeButton = event.target.closest( '[data-fit-cart-change]' );
			if ( changeButton ) {
				event.preventDefault();
				updateCartItem( changeButton );
			}
		} );

		dialog.addEventListener( 'close', function () {
			document.body.classList.remove( 'fit-dialog-open' );
		} );

		function updateCartItem( button ) {
			if ( ! window.FIT_THEME || ! window.FIT_THEME.ajaxUrl ) {
				return;
			}
			var status = dialog.querySelector( '[data-fit-cart-status]' );
			button.disabled = true;
			if ( status ) {
				status.hidden = true;
				status.textContent = '';
			}
			var body = new URLSearchParams();
			body.set( 'action', 'fit_update_cart_item' );
			body.set( 'nonce', window.FIT_THEME.cartNonce || '' );
			body.set( 'cart_key', button.dataset.cartKey || '' );
			body.set( 'quantity', button.dataset.quantity || '0' );
			window.fetch( window.FIT_THEME.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'Accept': 'application/json' },
				body: body.toString(),
			} ).then( function ( response ) {
				return response.json().then( function (payload) {
					if ( ! response.ok || ! payload.success ) {
						throw new Error( payload.data && payload.data.message ? payload.data.message : 'Không thể cập nhật giỏ hàng. Vui lòng thử lại.' );
					}
					return payload.data;
				} );
			} ).then( function ( payload ) {
				var content = dialog.querySelector( '#fit-cart-content' );
				var count = document.querySelector( '.fit-cart-count' );
				if ( content && payload.markup ) {
					content.outerHTML = payload.markup;
				}
				if ( count && payload.count ) {
					count.outerHTML = payload.count;
				}
				document.dispatchEvent( new CustomEvent( 'fit:cart-updated', { detail: payload } ) );
			} ).catch( function ( error ) {
				if ( status ) {
					status.textContent = error.message;
					status.hidden = false;
				}
			} ).finally( function () {
				button.disabled = false;
			} );
		}

		if ( window.jQuery ) {
			window.jQuery( document.body ).on( 'added_to_cart.fitHaircare', function () {
				openDialog();
			} );
		}
	}

	function initEntrance() {
		if ( ! gsap || reducedMotion.matches || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( ! entry.isIntersecting ) {
					return;
				}
				observer.unobserve( entry.target );
				var nodes = entry.target.querySelectorAll( '.fit-section-heading, .fit-ritual-card, .fit-compare-card, .fit-product-card, .fj-story, .fit-accordion details' );
				if ( nodes.length ) {
					gsap.from( nodes, { autoAlpha: 0, y: 22, stagger: 0.07, duration: 0.65, ease: 'power2.out', clearProps: 'transform,opacity,visibility' } );
				}
			} );
		}, { rootMargin: '0px 0px -5% 0px' } );
		document.querySelectorAll( '.fit-main--home > section:not(.fit-hero), .fit-main--home > div > section' ).forEach( function (section) {
			observer.observe( section );
		} );
	}

	function initBackToTop() {
		var button = document.querySelector( '[data-fit-back-to-top]' );
		if ( ! button ) {
			return;
		}
		function update() {
			button.classList.toggle( 'is-visible', window.scrollY > 600 );
		}
		window.addEventListener( 'scroll', update, { passive: true } );
		update();
		button.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: reducedMotion.matches ? 'auto' : 'smooth' } );
		} );
	}

	function init() {
		initHeader();
		initHero();
		initFilters();
		initCart();
		initEntrance();
		initBackToTop();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
