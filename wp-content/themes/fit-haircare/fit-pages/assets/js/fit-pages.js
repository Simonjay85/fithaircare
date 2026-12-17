/* FIT Pages — progressive enhancement for inner pages.
   The quiz and the click behaviour of the ritual tabs stay in the theme's
   assets/js/theme.js (single instance per page). This file only adds the
   keyboard pattern the APG expects for tablists: ←/→/Home/End move between
   tabs, activation follows focus, and tabindex roves with the selection. */
(function () {
	'use strict';

	function initRitualTabs() {
		var wraps = document.querySelectorAll('.fit-pages [data-fh-steps]');
		Array.prototype.forEach.call(wraps, function (wrap) {
			var tabs = Array.prototype.slice.call(wrap.querySelectorAll('[data-fh-tab]'));
			if (tabs.length < 2) return;
			function selectedIndex() {
				for (var i = 0; i < tabs.length; i++) {
					if (tabs[i].getAttribute('aria-selected') === 'true') return i;
				}
				return 0;
			}
			function rove() {
				var on = selectedIndex();
				tabs.forEach(function (tab, i) {
					tab.tabIndex = i === on ? 0 : -1;
				});
			}
			function activate(i, focus) {
				var tab = tabs[(i + tabs.length) % tabs.length];
				tab.click();
				rove();
				if (focus) tab.focus();
			}
			wrap.addEventListener('keydown', function (event) {
				var current = tabs.indexOf(document.activeElement);
				if (current === -1) return;
				var target = null;
				if (event.key === 'ArrowRight' || event.key === 'ArrowDown') target = current + 1;
				else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') target = current - 1;
				else if (event.key === 'Home') target = 0;
				else if (event.key === 'End') target = tabs.length - 1;
				if (target === null) return;
				event.preventDefault();
				activate(target, true);
			});
			tabs.forEach(function (tab, i) {
				tab.addEventListener('click', function () { rove(); void i; });
			});
			rove();
		});
	}

	/* Editor bodies often end with a paragraph holding only a link
	   (e.g. “So sánh hai dòng sản phẩm”). Mark those so CSS can give the
	   standalone link a 44px target without touching in-sentence links. */
	function initLoneLinks() {
		document.querySelectorAll('.fit-pages .fit-prose p').forEach(function (p) {
			if (p.children.length === 1 && p.children[0].tagName === 'A'
				&& p.textContent.trim() === p.children[0].textContent.trim()) {
				p.classList.add('fp-lone-link');
			}
		});
	}

	function init() {
		initRitualTabs();
		initLoneLinks();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
