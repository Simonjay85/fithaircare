/* FIT Minoxidil pages — progressive enhancement for the discontinuation
   timeline (/minoxidil-la-gi/) and the decision guide
   (/minoxidil-va-cham-soc-nang-toc/).

   Contract: every [data-fmx-switch] component renders ALL of its panels
   visible in the HTML, so the content is complete without JavaScript.
   When this file runs it enhances the component into a tabbed stepper:
   clicking or arrow-keying between [data-fmx-tab] buttons swaps the
   visible [data-fmx-panel], updates the counter and announces the change
   through a polite live region. No animation is driven from JS — CSS owns
   transitions and honors prefers-reduced-motion. */
(function () {
	'use strict';

	function initSwitch(root) {
		if (!root || root.dataset.fmxReady === '1') return;
		var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-fmx-tab]'));
		var panels = Array.prototype.slice.call(root.querySelectorAll('[data-fmx-panel]'));
		if (!tabs.length || !panels.length) return;
		root.dataset.fmxReady = '1';

		var live = root.querySelector('[data-fmx-live]');
		var count = root.querySelector('[data-fmx-count]');
		var prev = root.querySelector('[data-fmx-prev]');
		var next = root.querySelector('[data-fmx-next]');
		var total = tabs.length;

		function indexOf(tab) {
			return tabs.indexOf(tab);
		}

		function currentIndex() {
			for (var i = 0; i < total; i++) {
				if (tabs[i].getAttribute('aria-selected') === 'true') return i;
			}
			return 0;
		}

		function label(i) {
			var el = tabs[i].querySelector('.fmx-tl__tab-label') || tabs[i].querySelector('.fmx-guide__tab-label');
			return el ? el.textContent.trim() : tabs[i].textContent.trim();
		}

		var noun = root.getAttribute('data-fmx-noun') || 'giai đoạn';
		var nounCap = noun.charAt(0).toUpperCase() + noun.slice(1);

		function announce(i) {
			if (live) {
				live.textContent = 'Đang xem ' + noun + ' ' + (i + 1) + ' trên ' + total + ': ' + label(i);
			}
		}

		function updateCount(i) {
			if (count) {
				count.textContent = nounCap + ' ' + (i + 1) + '/' + total;
			}
		}

		function activate(i, focus) {
			var target = (i + total) % total;
			tabs.forEach(function (tab, n) {
				var on = n === target;
				tab.setAttribute('aria-selected', on ? 'true' : 'false');
				tab.tabIndex = on ? 0 : -1;
			});
			panels.forEach(function (panel, n) {
				panel.classList.toggle('is-active', n === target);
			});
			updateCount(target);
			announce(target);
			/* Keep the active tab visible inside horizontally scrollable tracks
			   (mobile). nearest-neighbour scrolling avoids moving the page. */
			if (tabs[target].scrollIntoView) {
				var reduce = typeof window.matchMedia === 'function' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
				try {
					tabs[target].scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'nearest', inline: 'nearest' });
				} catch (e) {
					tabs[target].scrollIntoView(false);
				}
			}
			if (focus) tabs[target].focus();
		}

		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () {
				activate(i, false);
			});
		});

		root.addEventListener('keydown', function (event) {
			var current = indexOf(document.activeElement);
			if (current === -1) return;
			var target = null;
			if (event.key === 'ArrowRight' || event.key === 'ArrowDown') target = current + 1;
			else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') target = current - 1;
			else if (event.key === 'Home') target = 0;
			else if (event.key === 'End') target = total - 1;
			if (target === null) return;
			event.preventDefault();
			activate(target, true);
		});

		if (prev) {
			prev.addEventListener('click', function () {
				activate(currentIndex() - 1, true);
			});
		}
		if (next) {
			next.addEventListener('click', function () {
				activate(currentIndex() + 1, true);
			});
		}

		/* Flip into enhanced mode: panels collapse to the active one. */
		root.classList.add('is-enhanced');
		activate(currentIndex(), false);
	}

	function init() {
		if (!document.querySelectorAll) return;
		var roots = document.querySelectorAll('.fit-minoxidil-page [data-fmx-switch], .fit-minoxidil-compare-page [data-fmx-switch]');
		Array.prototype.forEach.call(roots, initSwitch);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
