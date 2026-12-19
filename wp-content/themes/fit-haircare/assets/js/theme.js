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
		var item = header.querySelector('[data-fit-mega]');
		var panel = header.querySelector('#fit-product-menu');
		var mobile = header.querySelector('.fit-mobile-menu');
		if (!item || !panel || !mobile) return;
		var trigger = item.querySelector('.fit-nav__mega-trigger');
		var shopLink = Array.from(mobile.querySelectorAll('.fit-nav__list a')).find(function (a) {
			return a.href.replace(/\/$/, '') === panel.dataset.shopUrl.replace(/\/$/, '');
		});
		var mobileItem = shopLink && shopLink.closest('li');
		var toggle = document.createElement('button');
		toggle.type = 'button';
		toggle.setAttribute('aria-label', 'Danh mục sản phẩm');
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-controls', panel.id);
		if (trigger.querySelector('svg')) toggle.append(trigger.querySelector('svg').cloneNode(true));
		if (mobileItem) {
			mobileItem.classList.add('fit-mobile-products');
			shopLink.after(toggle);
		}
		function setPanelTop() {
			header.style.setProperty('--fit-mobile-panel-top', header.getBoundingClientRect().bottom + 'px');
		}
		if ('ResizeObserver' in window) new ResizeObserver(setPanelTop).observe(header);
		mobile.addEventListener('toggle', function () {
			if (mobile.open) setPanelTop();
		});
		var bp = window.matchMedia('(max-width: 900px)');
		var active = trigger;
		var timer;
		var hoverOnly = false;
		function expand(open, hover) {
			clearTimeout(timer);
			hoverOnly = open && hover;
			active.setAttribute('aria-expanded', String(open));
			active.parentElement.classList.toggle('is-open', open);
			if (open) {
				var search = header.querySelector('.fit-search-toggle');
				if (search) search.open = false;
			}
		}
		function layout() {
			expand(false);
			mobile.open = false;
			active = bp.matches && mobileItem ? toggle : trigger;
			active.after(panel);
		}
		layout();
		bp.addEventListener('change', layout);
		[trigger, toggle].forEach(function (button) {
			button.addEventListener('click', function () {
				expand(hoverOnly || button.getAttribute('aria-expanded') !== 'true');
			});
			button.addEventListener('keydown', function (e) {
				if (e.key !== 'ArrowDown') return;
				e.preventDefault();
				expand(true);
				panel.querySelector('a').focus();
			});
		});
		item.addEventListener('pointerenter', function (e) {
			if (e.pointerType !== 'mouse' || bp.matches) return;
			clearTimeout(timer);
			if (!item.classList.contains('is-open')) expand(true, true);
		});
		item.addEventListener('pointerleave', function (e) {
			if (e.pointerType !== 'mouse' || bp.matches) return;
			timer = setTimeout(function () {
				if (!panel.contains(document.activeElement)) expand(false);
			}, 220);
		});
		function outside(e) {
			if (!active.parentElement.contains(e.target)) expand(false);
			if (!mobile.contains(e.target)) mobile.open = false;
		}
		document.addEventListener('click', outside);
		document.addEventListener('focusin', outside);
		document.addEventListener('keydown', function (e) {
			if (e.key !== 'Escape') return;
			if (active.getAttribute('aria-expanded') === 'true') {
				expand(false);
				active.focus();
			} else if (mobile.open) {
				mobile.open = false;
				mobile.querySelector('summary').focus();
			}
		});
		mobile.addEventListener('toggle', function () {
			if (!mobile.open && bp.matches) expand(false);
		});
		header.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				expand(false);
				mobile.open = false;
			}
		});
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

		// Serialize cart writes. Keep the controls in place until the last tap
		// has been confirmed so an earlier response cannot undo a newer one.
		const pending = new Map();
		const targets = new Map();
		let running = false;
		let backup;
		let refreshPage = false;
		function syncPage() {
			if (document.body.matches('.woocommerce-checkout') && window.jQuery && dialog.querySelector('.fit-cart-item')) {
				window.jQuery(document.body).trigger('update_checkout');
				refreshPage = false;
			} else {
				location.reload();
			}
		}
		const status = dialog.querySelector('[data-fit-cart-status]');
		const panel = dialog.querySelector('.fit-drawer__body');
		function updateCartItem(button) {
			if (!window.FIT_THEME?.ajaxUrl) return;
			const key = button.dataset.cartKey;
			// Old WooCommerce fragments may predate the step attribute.
			const step = Number(button.dataset.step || 0);
			const initial = Number(button.dataset.quantity) - step;
			const next = step ? Math.max(0, (targets.get(key) ?? initial) + step) : initial;
			if (!Number.isSafeInteger(next) || next < 0) return;
			if (!running) backup = dialog.querySelector('#fit-cart-content').cloneNode(true);
			targets.set(key, next);
			pending.set(key, next);
			const item = button.closest('.fit-cart-item');
			item.classList.add('is-updating');
			item.querySelector('.fit-cart-item__quantity span').textContent = next;
			if (!next) item.querySelectorAll('button').forEach(el => { el.disabled = true; });
			if (!running) flushCart();
		}

		async function flushCart() {
			running = true;
			const original = dialog.querySelector('#fit-cart-content');
			const scroll = original.querySelector('.fit-cart-items')?.scrollTop || 0;
			panel.setAttribute('aria-busy', 'true');
			status.hidden = true;
			status.textContent = '';
			let confirmed;
			try {
				while (pending.size) {
					const [key, quantity] = pending.entries().next().value;
					pending.delete(key);
					const body = new URLSearchParams({
						action:'fit_update_cart_item', nonce:window.FIT_THEME.cartNonce || '',
						cart_key:key, quantity:String(quantity)
					});
					const response = await fetch(window.FIT_THEME.ajaxUrl, {method:'POST',credentials:'same-origin',body});
					const payload = await response.json();
					if (!response.ok || !payload.success || !payload.data?.markup) {
						status.textContent = payload.data?.message || 'Không thể cập nhật giỏ hàng. Vui lòng thử lại.';
						break;
					}
					confirmed = payload.data;
				}
			} catch {
				status.textContent = 'Chưa xác nhận được thay đổi. Hãy tải lại trang để kiểm tra giỏ hàng.';
			} finally {
				const focus = document.activeElement?.dataset;
				const area = dialog.querySelector('#fit-cart-content');
				if (confirmed) {
					area.outerHTML = confirmed.markup;
					document.querySelectorAll('.fit-cart-count').forEach(el => { el.outerHTML = confirmed.count; });
					refreshPage = document.body.matches('.woocommerce-cart,.woocommerce-checkout');
					document.dispatchEvent(new CustomEvent('fit:cart-updated',{detail:confirmed}));
				} else {
					area.replaceWith(backup);
				}
				const list = dialog.querySelector('.fit-cart-items');
				if (list) list.scrollTop = scroll;
				if (focus?.cartKey && dialog.open) {
					const match = [...dialog.querySelectorAll('[data-fit-cart-change]')].find(el => el.dataset.cartKey === focus.cartKey && el.dataset.step === focus.step);
					(match || dialog.querySelector('[data-fit-close-dialog]')).focus({preventScroll:true});
				}
				pending.clear();
				targets.clear();
				running = false;
				panel.removeAttribute('aria-busy');
				status.hidden = !status.textContent;
				backup = null;
				if (!dialog.open && refreshPage) syncPage();
			}
		}
		dialog.addEventListener('close', () => {
			if (refreshPage && !running) syncPage();
		});
		dialog.addEventListener('click', event => {
			if (running && event.target.closest('a')) event.preventDefault();
		}, true);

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

	function initQuiz() {
		var quiz = document.querySelector( '[data-fh-quiz]' );
		if ( ! quiz ) {
			return;
		}
		var section = document.getElementById( 'lieu-trinh' );
		var next = section.querySelector( '[data-fh-quiz-next]' );
		var back = section.querySelector( '[data-fh-quiz-back]' );
		var label = section.querySelector( '[data-fh-step-label]' );
		var segs = Array.prototype.slice.call( section.querySelectorAll( '.fh-quiz__progress span' ) );
		var steps = Array.prototype.slice.call( quiz.querySelectorAll( '[data-fh-step]' ) );
		var result = quiz.querySelector( '[data-fh-result]' );
		var note = quiz.querySelector( '[data-fh-result-note]' );
		var idx = 0;
		var showingResult = false;
		function valueOf( name ) {
			var checked = quiz.querySelector( 'input[name="' + name + '"]:checked' );
			return checked ? checked.value : '';
		}
		function sync() {
			if ( showingResult ) {
				return;
			}
			next.disabled = ! valueOf( [ 'fh-loc', 'fh-sev', 'fh-scalp' ][ idx ] );
			label.textContent = 'Bước ' + ( idx + 1 ) + '/3';
			segs.forEach( function ( seg, j ) {
				seg.classList.toggle( 'is-on', j <= idx );
			} );
			back.hidden = idx === 0;
			back.textContent = 'Quay lại';
			next.innerHTML = ( idx === 2 ? 'Xem lộ trình phù hợp' : 'Tiếp tục' ) + ' <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg>';
		}
		function showStep( i ) {
			steps.forEach( function ( step, j ) {
				step.hidden = j !== i;
			} );
			result.hidden = true;
			showingResult = false;
			next.hidden = false;
			idx = i;
			sync();
			var first = steps[ i ].querySelector( 'input[type="radio"]' );
			if ( first ) {
				first.focus( { preventScroll: true } );
			}
		}
		function showResult() {
			var loc = valueOf( 'fh-loc' );
			var sev = valueOf( 'fh-sev' );
			var scalp = valueOf( 'fh-scalp' );
			var score = ( 'forehead' === loc ? 1 : 2 ) + ( 'mild' === sev ? 0 : ( 'noticeable' === sev ? 1 : 2 ) );
			var key = score >= 3 ? 'trio' : ( score <= 1 ? 'duo' : 'serum' );
			var locText = {
				forehead: 'Tóc thưa chủ yếu ở hai bên trán',
				crown: 'Tóc thưa tập trung ở đỉnh đầu',
				all: 'Tóc thưa toàn đầu'
			}[ loc ] || '';
			var scalpText = {
				oily: 'da đầu dầu',
				dry: 'da đầu khô dễ ngứa',
				normal: 'da đầu bình thường'
			}[ scalp ] || '';
			if ( note ) {
				note.textContent = locText + ( scalpText ? ' · ' + scalpText : '' ) + '.';
			}
			steps.forEach( function ( step ) {
				step.hidden = true;
			} );
			result.hidden = false;
			Array.prototype.forEach.call( result.querySelectorAll( '[data-fh-result-for]' ), function ( variant ) {
				variant.hidden = variant.getAttribute( 'data-fh-result-for' ) !== key;
			} );
			showingResult = true;
			next.hidden = true;
			next.disabled = true;
			back.hidden = false;
			back.textContent = 'Làm lại từ đầu';
			label.textContent = 'Kết quả của bạn';
			segs.forEach( function ( seg ) {
				seg.classList.add( 'is-on' );
			} );
			var heading = result.querySelector( 'h3' );
			if ( heading ) {
				heading.setAttribute( 'tabindex', '-1' );
				heading.focus( { preventScroll: true } );
			}
		}
		quiz.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
		} );
		quiz.addEventListener( 'change', sync );
		next.addEventListener( 'click', function () {
			if ( showingResult ) {
				return;
			}
			if ( idx < 2 ) {
				showStep( idx + 1 );
			} else {
				showResult();
			}
		} );
		back.addEventListener( 'click', function () {
			if ( showingResult ) {
				quiz.reset();
				showStep( 0 );
			} else if ( idx > 0 ) {
				showStep( idx - 1 );
			}
		} );
		sync();
	}

	function initHomeTabs() {
		var wrap = document.querySelector( '[data-fh-steps]' );
		if ( ! wrap ) {
			return;
		}
		var tabs = Array.prototype.slice.call( wrap.querySelectorAll( '[data-fh-tab]' ) );
		function select( tab ) {
			tabs.forEach( function ( t ) {
				var on = t === tab;
				t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				var panel = document.getElementById( t.getAttribute( 'aria-controls' ) );
				if ( panel ) {
					panel.hidden = ! on;
				}
			} );
		}
		tabs.forEach( function ( tab ) {
			tab.addEventListener( 'click', function () {
				select( tab );
			} );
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

	// Preserve the original link lists on desktop and without JavaScript.
	function initFooter() {
		var columns = document.querySelectorAll('.fit-site-footer__col');
		var compact = window.matchMedia('(max-width: 960px)');
		columns.forEach(function (column, index) {
			var title = column.querySelector('h2');
			var links = column.querySelector('ul');
			if (!title || !links) return;
			var label = title.textContent;
			var toggle = document.createElement('button');
			toggle.type = 'button';
			toggle.textContent = label;
			toggle.className = 'fit-footer-toggle';
			if (!links.id) links.id = 'fit-footer-links-' + index;
			toggle.setAttribute('aria-controls', links.id);
			function setOpen(open) {
				toggle.setAttribute('aria-expanded', String(open));
				links.hidden = !open;
			}
			function layout() {
				if (compact.matches) {
					title.replaceChildren(toggle);
					setOpen(links.contains(document.activeElement));
				} else {
					title.textContent = label;
					setOpen(true);
				}
			}
			toggle.addEventListener('click', function () { setOpen(links.hidden); });
			compact.addEventListener('change', layout);
			layout();
		});
	}

	function initProductSearch() {
		const toggle = document.querySelector('.fit-search-toggle');
		if (!toggle) return;
		const form = toggle.querySelector('[data-catalog]');
		if (!form) return;
		const input = form.querySelector('input[type="search"]');
		const results = form.querySelector('.fit-search-answers');
		const status = form.querySelector('.fit-search-status');
		let items, pending;

		function update() {
			results.replaceChildren();
			status.textContent = '';
			const words = input.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd').match(/[a-z0-9]+/g);
			if (!words || !items) return;
			const exact = items.filter(item => item.sku === words.join(' '));
			const hits = exact.length ? exact : items.filter(item => words.every(word => (' ' + item.terms).includes(' ' + word)));
			status.textContent = hits.length ? hits.length + ' sản phẩm phù hợp' : 'Chưa có kết quả. Thử tên khác hoặc chọn nhóm ở trên.';
			hits.slice(0, 4).forEach(item => {
				const link = document.createElement('a');
				link.href = item.url;
				if (item.image) {
					const photo = document.createElement('img');
					photo.alt = '';
					photo.src = item.image;
					link.append(photo);
				}
				const title = document.createElement('span');
				title.textContent = item.name;
				const price = document.createElement('strong');
				price.textContent = item.price;
				title.append(price);
				link.append(title);
				results.append(link);
			});
			if (hits.length > 4) {
				const all = document.createElement('button');
				all.type = 'submit';
				all.textContent = 'Xem cả ' + hits.length + ' sản phẩm →';
				results.append(all);
			}
		}

		toggle.addEventListener('toggle', () => {
			if (!toggle.open) return;
			input.focus({preventScroll:true});
			input.select();
			if (items || pending) return;
			pending = true;
			fetch(form.dataset.catalog).then(res => res.json()).then(data => {
				if (!Array.isArray(data)) throw new Error();
				items = data;
				update();
			}).catch(() => {
				status.textContent = 'Nhấn Tìm để xem kết quả.';
			}).finally(() => { pending = false; });
		});
		input.addEventListener('input', update);
		form.addEventListener('submit', event => {
			input.value = input.value.trim();
			if (!input.value) {
				event.preventDefault();
				input.reportValidity();
			}
		});
		document.addEventListener('click', event => {
			if (toggle.open && !toggle.contains(event.target)) toggle.open = false;
		});
		toggle.addEventListener('keydown', event => {
			if (event.key === 'Escape') {
				event.preventDefault();
				toggle.open = false;
				toggle.querySelector('summary').focus();
			}
		});
	}

	function init() {
		initProductSearch();
		initFooter();
		initHeader();
		initHero();
		initFilters();
		initCart();
		initEntrance();
		initQuiz();
		initHomeTabs();
		initBackToTop();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
