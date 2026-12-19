/**
 * FIT Shop storefront behaviour.
 *
 * Preserves the live storefront event contract so the shared header works
 * with either theme active:
 *  - triggers: [data-fit-open-cart], close: [data-fit-close-dialog]
 *  - quantity buttons: [data-fit-shop-cart-change] (and legacy
 *    [data-fit-cart-change] when this theme owns the drawer markup)
 *  - AJAX: action=fit_update_cart_item, nonce key `nonce`
 *  - after every successful change: document CustomEvent `fit:cart-updated`
 *    with detail { markup, count }; WooCommerce's own `added_to_cart`
 *    jQuery event also opens the drawer.
 * No tracking, no order creation, no payment calls happen here.
 */
(function () {
	'use strict';

	var config = window.FIT_SHOP || {};
	var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	var ICON_MINUS = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14"/></svg>';
	var ICON_PLUS = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 5v14M5 12h14"/></svg>';

	function onReady(fn) {
		if (document.readyState !== 'loading') {
			fn();
		} else {
			document.addEventListener('DOMContentLoaded', fn);
		}
	}

	/* ---------- Header: close detail panels on navigation ---------- */
	function initHeader() {
		document.querySelectorAll('.fs-mobile-menu a, .fs-search-toggle a').forEach(function (link) {
			link.addEventListener('click', function () {
				var details = link.closest('details');
				if (details) { details.open = false; }
			});
		});
		document.addEventListener('keydown', function (event) {
			if (event.key !== 'Escape') { return; }
			document.querySelectorAll('details.fs-mobile-menu[open], details.fs-search-toggle[open]').forEach(function (details) {
				details.open = false;
				var summary = details.querySelector('summary');
				if (summary) { summary.focus(); }
			});
		});
	}

	/* ---------- Cart drawer + AJAX quantity updates ---------- */
	function initCart() {
		var dialog = document.querySelector('[data-fit-cart-dialog]');
		if (!dialog) { return; }

		function openDialog() {
			if (typeof dialog.showModal === 'function' && !dialog.open) {
				dialog.showModal();
			}
		}
		function closeDialog() {
			if (dialog.open) { dialog.close(); }
		}

		document.addEventListener('click', function (event) {
			var trigger = event.target.closest('[data-fit-open-cart]');
			if (trigger) {
				if (typeof dialog.showModal === 'function') {
					event.preventDefault();
					openDialog();
				}
				return;
			}
			if (event.target.closest('[data-fit-close-dialog]')) {
				closeDialog();
				return;
			}
			if (event.target === dialog) {
				closeDialog();
				return;
			}
			// Own drawer buttons, plus the lead header drawer's legacy
			// [data-fit-cart-change] buttons when the lead theme.js (which
			// owns them, localized as FIT_THEME) is not running — this
			// avoids handling the same click twice.
			var changeSelector = window.FIT_THEME ? '[data-fit-shop-cart-change]' : '[data-fit-shop-cart-change], [data-fit-cart-change]';
			var changeButton = event.target.closest(changeSelector);
			if (changeButton && dialog.contains(changeButton)) {
				event.preventDefault();
				updateCartItem(changeButton);
			}
		});

		function setStatus(message) {
			var statuses = document.querySelectorAll('[data-fit-shop-cart-status], [data-fit-cart-status]');
			statuses.forEach(function (status) {
				status.textContent = message || '';
				status.hidden = !message;
			});
		}

		function updateCartItem(button) {
			if (!config.ajaxUrl) { return; }
			setStatus('');
			button.disabled = true;
			var body = new URLSearchParams();
			body.set('action', 'fit_update_cart_item');
			body.set('nonce', config.cartNonce || '');
			body.set('cart_key', button.getAttribute('data-cart-key') || '');
			body.set('quantity', button.getAttribute('data-quantity') || '0');
			window.fetch(config.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'Accept': 'application/json' },
				body: body.toString(),
			}).then(function (response) {
				return response.json().then(function (payload) {
					if (!response.ok || !payload.success) {
						throw new Error((payload.data && payload.data.message) || 'Không thể cập nhật giỏ hàng. Vui lòng thử lại.');
					}
					return payload.data;
				});
			}).then(function (payload) {
				var content = document.querySelector('#fit-cart-content');
				if (content && payload.markup) {
					var wrapper = document.createElement('div');
					wrapper.innerHTML = payload.markup;
					var fresh = wrapper.querySelector('#fit-cart-content');
					if (fresh) { content.replaceWith(fresh); }
				}
				if (payload.count) {
					document.querySelectorAll('.fit-cart-count').forEach(function (badge) {
						var holder = document.createElement('div');
						holder.innerHTML = payload.count;
						var freshBadge = holder.querySelector('.fit-cart-count');
						if (freshBadge) { badge.replaceWith(freshBadge); }
					});
				}
				document.dispatchEvent(new CustomEvent('fit:cart-updated', { detail: payload }));
			}).catch(function (error) {
				setStatus(error.message);
			}).finally(function () {
				button.disabled = false;
			});
		}

		if (window.jQuery) {
			window.jQuery(document.body).on('added_to_cart.fitShop', function () {
				openDialog();
			});
		}
		// Note: badges are replaced above from the AJAX payload. The
		// dispatched `fit:cart-updated` event lets the lead header (owned
		// by another module) refresh its own badge/UI without this file
		// owning header markup.
	}

	/* ---------- Quantity steppers for native WC forms ---------- */
	function enhanceSteppers(scope) {
		(scope || document).querySelectorAll('form.cart .quantity input.qty, .woocommerce-cart-form input.qty').forEach(function (input) {
			if (input.dataset.fitShopStepper) { return; }
			input.dataset.fitShopStepper = '1';
			var wrap = document.createElement('span');
			wrap.className = 'fs-qty-stepper';
			var minus = document.createElement('button');
			minus.type = 'button';
			minus.setAttribute('aria-label', 'Giảm số lượng');
			minus.innerHTML = ICON_MINUS;
			var plus = document.createElement('button');
			plus.type = 'button';
			plus.setAttribute('aria-label', 'Tăng số lượng');
			plus.innerHTML = ICON_PLUS;
			input.parentNode.insertBefore(wrap, input);
			wrap.appendChild(minus);
			wrap.appendChild(input);
			wrap.appendChild(plus);
			function step(delta) {
				if (input.disabled || input.readOnly) { return; }
				var min = input.min !== '' ? Number(input.min) : 0;
				var max = input.max !== '' ? Number(input.max) : Infinity;
				var stepAttr = input.step;
				var amount = stepAttr && stepAttr !== 'any' ? Number(stepAttr) : 1;
				if (!Number.isFinite(min)) { min = 0; }
				if (!Number.isFinite(max)) { max = Infinity; }
				if (!Number.isFinite(amount) || amount <= 0) { amount = 1; }
				if (max < min) { return; }
				var current = input.valueAsNumber;
				if (!Number.isFinite(current)) { current = min; }
				var next = Math.max(min, current + (delta * amount));
				if (Number.isFinite(max)) { next = Math.min(max, next); }
				if (!Number.isFinite(next)) { return; }
				function decimalPlaces(value) {
					var text = String(value);
					var decimal = text.indexOf('.');
					return decimal < 0 ? 0 : Math.min(10, text.length - decimal - 1);
				}
				var precision = Math.max(decimalPlaces(current), decimalPlaces(amount), decimalPlaces(min), Number.isFinite(max) ? decimalPlaces(max) : 0);
				next = Number(next.toFixed(precision));
				if (next === current) { return; }
				input.value = String(next);
				input.dispatchEvent(new Event('input', { bubbles: true }));
				input.dispatchEvent(new Event('change', { bubbles: true }));
			}
			minus.addEventListener('click', function () { step(-1); });
			plus.addEventListener('click', function () { step(1); });
		});
	}

	/* ---------- PDP: scent picker, gallery, buybar ---------- */
	function initProduct() {
		var labels = (window.FIT_SHOP_PRODUCT && window.FIT_SHOP_PRODUCT.labels) || {};
		var form = document.querySelector('form.cart.variations_form, form.cart');
		var group = document.querySelector('[data-fit-shop-scent-options]');
		var note = document.querySelector('[data-fit-shop-scent-note]');
		var stockNote = document.querySelector('[data-fit-shop-stock-note]');
		var photoImg = document.querySelector('.fs-pdp__photo-img');
		var galleryThumbs = Array.prototype.slice.call(document.querySelectorAll('[data-fit-shop-thumb]'));
		// Non-square photos need edge colour, not cropping or a stretched label.
		function trackPhotoFrame(img) {
			if (!img) return;
			var frame = img.parentElement;
			function updateFrame() {
				var needsMatte = img.naturalWidth && img.naturalWidth !== img.naturalHeight;
				frame.classList.toggle('has-photo-matte', Boolean(needsMatte));
				if (needsMatte) {
					frame.style.setProperty('--photo-matte', 'url(' + JSON.stringify(img.currentSrc || img.src) + ')');
				} else {
					frame.style.removeProperty('--photo-matte');
				}
			}
			img.addEventListener('load', updateFrame);
			if (img.complete) updateFrame();
		}
		trackPhotoFrame(photoImg);
		function setPhoto(media, selectedThumb) {
			if (!photoImg || !media) { return; }
			var src = media.src || media.url || '';
			if (!src) { return; }
			var stage = photoImg.closest('[data-fit-shop-zoom]');
			if (stage) {
				stage.classList.toggle('is-campaign', /\/campaign\/(phyto|keep|shampoo|conditioner)(-oud)?\.webp(?:\?|$)/i.test(src));
				if (/\/campaign\/(shampoo|conditioner)-oud\.webp/i.test(src)) {
					stage.dataset.campaignScent = 'oud';
				} else if (/\/campaign\/(shampoo|conditioner)\.webp/i.test(src)) {
					stage.dataset.campaignScent = 'ginger';
				}
			}
			var full = media.full || media.full_src || src;
			var srcset = media.srcset || '';
			var sizes = media.sizes || '';
			photoImg.removeAttribute('srcset');
			photoImg.removeAttribute('sizes');
			if (sizes) { photoImg.setAttribute('sizes', sizes); }
			if (srcset) { photoImg.setAttribute('srcset', srcset); }
			photoImg.setAttribute('data-fit-shop-full-src', full);
			if (media.alt) { photoImg.alt = media.alt; }
			photoImg.src = src;
			galleryThumbs.forEach(function (thumb) {
				var thumbSrc = thumb.getAttribute('data-fit-shop-src') || thumb.getAttribute('data-fit-shop-thumb') || '';
				var thumbFull = thumb.getAttribute('data-fit-shop-full-src') || thumbSrc;
				var active = selectedThumb ? thumb === selectedThumb : (thumbSrc === src || thumbFull === full);
				thumb.setAttribute('aria-pressed', active ? 'true' : 'false');
				if (active) {
					document.querySelectorAll('[data-gallery-count]').forEach(function (el) {
						el.textContent = (galleryThumbs.indexOf(thumb) + 1) + ' / ' + galleryThumbs.length;
					});
				}
			});
		}
		// Per-variation WooCommerce image URLs rendered server-side from
		// the variation objects (never hardcoded client-side).
		var variationImages = {};
		if (group && group.getAttribute('data-fit-shop-variation-images')) {
			try {
				variationImages = JSON.parse(group.getAttribute('data-fit-shop-variation-images')) || {};
			} catch (error) {
				variationImages = {};
			}
		}
		function showVariationImage(value) {
			if (!photoImg || !value || !variationImages[value]) { return; }
			setPhoto(variationImages[value]);
		}

		if (form && group) {
			var select = form.querySelector('select[name^="attribute_"]');
			if (select) {
				var syncButtons = function () {
					var current = select.value || '';
					showVariationImage(current);
					group.querySelectorAll('.fs-scent-option').forEach(function (button) {
						var active = button.getAttribute('data-value') === current;
						button.setAttribute('aria-checked', active ? 'true' : 'false');
						button.tabIndex = active || (!current && button === group.querySelector('.fs-scent-option:not([disabled])')) ? 0 : -1;
					});
				};

				Array.prototype.forEach.call(select.options, function (option) {
					if (!option.value) { return; }
					var button = document.createElement('button');
					button.type = 'button';
					button.className = 'fs-scent-option';
					button.setAttribute('role', 'radio');
					button.setAttribute('aria-checked', 'false');
					button.setAttribute('data-value', option.value);
					button.textContent = labels[option.value] || option.textContent.trim();
					if (option.disabled) { button.disabled = true; }
					button.addEventListener('click', function () {
						if (button.disabled) { return; }
						select.value = option.value;
						select.dispatchEvent(new Event('change', { bubbles: true }));
						syncButtons();
						if (note) { note.textContent = ''; }
					});
					group.appendChild(button);
				});

				if (group.children.length) {
					form.classList.add('is-enhanced');
					// Pre-select from ?attribute_pa_dong= or URL variation_id.
					var params = new URLSearchParams(window.location.search);
					var preset = params.get(select.name) || params.get('attribute_pa_dong');
					if (preset && select.querySelector('option[value="' + preset + '"]')) {
						select.value = preset;
						select.dispatchEvent(new Event('change', { bubbles: true }));
					}
					syncButtons();
					select.addEventListener('change', syncButtons);
				}

				// Arrow-key navigation within the radiogroup.
				group.addEventListener('keydown', function (event) {
					if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft' && event.key !== 'ArrowDown' && event.key !== 'ArrowUp') { return; }
					var buttons = Array.prototype.filter.call(group.querySelectorAll('.fs-scent-option'), function (b) { return !b.disabled; });
					var index = buttons.indexOf(document.activeElement);
					if (index === -1) { return; }
					event.preventDefault();
					var nextIndex = (index + (event.key === 'ArrowRight' || event.key === 'ArrowDown' ? 1 : -1) + buttons.length) % buttons.length;
					buttons[nextIndex].focus();
					buttons[nextIndex].click();
				});

				// WooCommerce variation events keep stock/price notes truthful.
				if (window.jQuery) {
					window.jQuery(form).on('found_variation', function (event, variation) {
						if (note) { note.textContent = ''; }
						// Swap the gallery to this variation's own WooCommerce image.
						if (select && variationImages[select.value]) {
							setPhoto(variationImages[select.value]);
						} else if (photoImg && variation && variation.image) {
							var variationSrc = variation.image.src || variation.image.full_src || '';
							if (variationSrc) {
								setPhoto({
									src: variationSrc,
									full: variation.image.full_src || variationSrc,
									srcset: variation.image.srcset || '',
									sizes: variation.image.sizes || '',
									alt: variation.image.alt || photoImg.alt
								});
							}
						}
						if (stockNote) {
							if (variation && variation.is_in_stock) {
								stockNote.hidden = true;
								stockNote.textContent = '';
							} else {
								stockNote.hidden = false;
								stockNote.textContent = (window.FIT_SHOP_PRODUCT && window.FIT_SHOP_PRODUCT.scentSoldOut) || 'Hương này đang tạm hết hàng.';
							}
						}
					});
					window.jQuery(form).on('reset_data', function () {
						syncButtons();
					});
				}
			}
		}

		// Gallery thumbs + zoom.
		document.querySelectorAll('[data-fit-shop-thumb]').forEach(function (thumb) {
			thumb.addEventListener('click', function () {
				var img = thumb.querySelector('img');
				var src = thumb.getAttribute('data-fit-shop-src') || thumb.getAttribute('data-fit-shop-thumb') || '';
				if (!src || thumb.disabled || (img && img.complete && img.naturalWidth === 0)) { return; }
				setPhoto({
					src: src,
					full: thumb.getAttribute('data-fit-shop-full-src') || src,
					srcset: thumb.getAttribute('data-fit-shop-srcset') || '',
					sizes: thumb.getAttribute('data-fit-shop-sizes') || '',
					alt: thumb.dataset.photoAlt || (photoImg ? photoImg.alt : '')
				}, thumb);
			});
			var thumbImage = thumb.querySelector('img');
			trackPhotoFrame(thumbImage);
			if (thumbImage) {
				thumbImage.addEventListener('error', function () { thumb.hidden = true; });
			}
		});
		var zoomDialog = document.querySelector('[data-fit-shop-zoom-dialog]');
		var zoomButton = document.querySelector('[data-fit-shop-zoom]');
		var zoomImg = document.querySelector('[data-fit-shop-zoom-img]');
		trackPhotoFrame(zoomImg);
		function movePhoto(direction) {
			var options = galleryThumbs.filter(function (el) { return !el.hidden && !el.disabled; });
			if (options.length < 2) return;
			var index = options.findIndex(function (el) { return el.getAttribute('aria-pressed') === 'true'; });
			var next = options[(index + direction + options.length) % options.length];
			next.click();
			if (zoomDialog.open) {
				refreshZoom();
			} else {
				var rail = next.parentElement;
				if (rail.scrollWidth > rail.clientWidth) rail.scrollLeft = next.offsetLeft - rail.offsetLeft;
			}
		}
		function refreshZoom() {
			zoomDialog.classList.toggle('is-campaign', zoomButton.classList.contains('is-campaign'));
			zoomDialog.dataset.campaignScent = zoomButton.dataset.campaignScent;
			zoomImg.src = photoImg.getAttribute('data-fit-shop-full-src') || photoImg.currentSrc || photoImg.src;
			zoomImg.alt = photoImg.alt;
			var current = document.querySelector('.fs-gallery-nav [data-gallery-count]');
			var counter = zoomDialog.querySelector('[data-gallery-count]');
			if (current && counter) counter.textContent = current.textContent;
		}
		if (zoomDialog && zoomButton && zoomImg) {
			zoomButton.addEventListener('click', function () {
				refreshZoom();
				if (typeof zoomDialog.showModal === 'function' && !zoomDialog.open) { zoomDialog.showModal(); }
			});
			document.querySelectorAll('[data-gallery-move]').forEach(function (button) {
				button.addEventListener('click', function () { movePhoto(Number(button.dataset.galleryMove)); });
			});
			zoomDialog.querySelectorAll('[data-slide]').forEach(function (button) {
				button.hidden = galleryThumbs.length < 2;
				button.addEventListener('click', function () { movePhoto(Number(button.dataset.slide)); });
			});
			zoomDialog.addEventListener('keydown', function (event) {
				if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
					event.preventDefault();
					movePhoto(event.key === 'ArrowRight' ? 1 : -1);
				}
			});
			[zoomDialog, zoomButton].forEach(function (surface) {
				var start, swiped = false;
				surface.addEventListener('touchstart', function (e) {
					start = e.touches.length === 1 ? e.touches[0] : null;
					swiped = false;
				}, {passive:true});
				surface.addEventListener('touchmove', function (e) {
					if (e.touches.length > 1) start = null;
				}, {passive:true});
				surface.addEventListener('touchend', function (e) {
					if (!start) return;
					var dx = e.changedTouches[0].clientX - start.clientX;
					var dy = e.changedTouches[0].clientY - start.clientY;
					if (Math.abs(dx) > 48 && Math.abs(dx) > 1.5 * Math.abs(dy)) {
						swiped = true;
						movePhoto(dx < 0 ? 1 : -1);
					}
					start = null;
				}, {passive:true});
				surface.addEventListener('click', function (e) {
					if (swiped && e.detail) { e.stopImmediatePropagation(); swiped = false; }
				}, true);
			});
			var zoomClose = zoomDialog.querySelector('[data-fit-shop-zoom-close]');
			if (zoomClose) { zoomClose.addEventListener('click', function () { zoomDialog.close(); }); }
			zoomDialog.addEventListener('click', function (event) { if (event.target === zoomDialog) { zoomDialog.close(); } });
		}

		// Mobile buybar: appears after the main cart area scrolls away.
		var buybar = document.querySelector('[data-fit-shop-buybar]');
		var cartArea = document.querySelector('[data-fit-shop-cart-area]');
		var buybarAction = document.querySelector('[data-fit-shop-buybar-action]');
		if (buybar && cartArea && 'IntersectionObserver' in window) {
			var observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					// Show only once the cart area has been scrolled past (above the
					// viewport top); keep hidden while it is visible or still below.
					buybar.hidden = entry.isIntersecting || entry.boundingClientRect.top > 80;
				});
			}, { rootMargin: '-80px 0px 0px 0px' });
			observer.observe(cartArea);
		}
		if (buybarAction && form) {
			buybarAction.addEventListener('click', function () {
				var submit = form.querySelector('.single_add_to_cart_button');
				var selectEl = form.querySelector('select[name^="attribute_"]');
				if (selectEl && !selectEl.value && window.FIT_SHOP_PRODUCT) {
					if (note) { note.textContent = window.FIT_SHOP_PRODUCT.chooseScent; }
					var target = document.querySelector('[data-fit-shop-scent-options] .fs-scent-option:not([disabled])');
					if (target) { target.focus(); }
					window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
					return;
				}
				if (submit) { submit.click(); }
			});
		}
	}

	function initPurchaseGuide() {
		var subtotal = document.querySelector('.fit-subtotal');
		var qty = document.querySelector('.fs-pdp__cart form.cart input.qty');
		if (subtotal && qty) {
			var amount = new Intl.NumberFormat('vi-VN', {style: 'currency', currency: 'VND'});
			var barPrice = document.querySelector('.fs-buybar__info .fs-price');
			var initialPrice = barPrice && barPrice.innerHTML;
			function updateSubtotal() {
				var count = qty.valueAsNumber;
				subtotal.hidden = !qty.validity.valid || !Number.isSafeInteger(count) || count < 2;
				var total = amount.format(count * Number(subtotal.dataset.unit));
				subtotal.textContent = subtotal.hidden ? '' : 'Tạm tính cho ' + count + ' sản phẩm · ' + total;
				if (barPrice) {
					if (subtotal.hidden) { barPrice.innerHTML = initialPrice; }
					else { barPrice.textContent = count + ' món · ' + total; }
				}
			}
			qty.addEventListener('input', updateSubtotal);
			qty.addEventListener('change', updateSubtotal);
			updateSubtotal();
		}
		var controls = document.querySelector('.fit-decide-controls');
		if (!controls) { return; }
		var tabs = Array.from(controls.querySelectorAll('button'));
		var panels = tabs.map(function (tab) { return document.getElementById(tab.getAttribute('aria-controls')); });
		function show(index) {
			tabs.forEach(function (tab, i) {
				tab.tabIndex = i === index ? 0 : -1;
				tab.setAttribute('aria-selected', String(i === index));
				panels[i].hidden = i !== index;
			});
		}
		tabs.forEach(function (tab, i) {
			panels[i].setAttribute('role', 'tabpanel');
			panels[i].setAttribute('aria-labelledby', tab.id);
			tab.addEventListener('click', function () { show(i); });
			tab.addEventListener('keydown', function (event) {
				var target = {ArrowLeft: (i + tabs.length - 1) % tabs.length, ArrowRight: (i + 1) % tabs.length, Home: 0, End: tabs.length - 1}[event.key];
				if (typeof target !== 'number') { return; }
				event.preventDefault();
				show(target);
				tabs[target].focus();
			});
		});
		show(Math.max(0, tabs.findIndex(function (tab) { return tab.getAttribute('aria-selected') === 'true'; })));
		controls.hidden = false;
		// While comparing, use the selected panel's link rather than the page's cart action.
		if ('IntersectionObserver' in window) {
			var bar = document.querySelector('[data-fit-shop-buybar]');
			if (bar) {
				new IntersectionObserver(function (entries) {
					bar.classList.toggle('is-comparing', entries[0].isIntersecting);
				}).observe(controls.parentElement);
			}
		}

		if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			var observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (!entry.isIntersecting) { return; }
					entry.target.classList.add('fit-revealed');
					observer.unobserve(entry.target);
				});
			});
			document.querySelectorAll('.fit-decision, .fs-pdp-science__media, .fs-pdp-routine__steps li').forEach(function (el) { observer.observe(el); });
		}
	}

	onReady(function () {
		initHeader();
		initCart();
		initProduct();
		initPurchaseGuide();
		enhanceSteppers(document);
		if (window.jQuery && document.querySelector('.fit-basket')) {
			window.jQuery(document.body).on('updated_wc_div.fitBasket', function () {
				enhanceSteppers(document);
			});
		}
	});
})();
