/* FIT Science — progressive enhancement for the science pillar pages.
   Currently wires the DHT pathway diagram: the static HTML renders every
   node explanation as a readable stack; when JS is present the node row
   becomes an APG-style tablist (activation follows focus, arrows/Home/End
   move between nodes) driving a single detail panel, and the matching
   SVG group lights up in sync. Everything is null-guarded because this
   file is also enqueued on sibling science pages. No libraries. */
(function () {
	'use strict';

	function initPathway() {
		var roots = document.querySelectorAll('[data-fsc-pathway]');
		if (!roots.length) return;

		Array.prototype.forEach.call(roots, function (root) {
			var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-fsc-tab]'));
			var panels = Array.prototype.slice.call(root.querySelectorAll('[data-fsc-panel]'));
			if (!tabs.length || !panels.length) return;

			var nodes = Array.prototype.slice.call(root.querySelectorAll('[data-fsc-node]'));

			function panelFor(key) {
				for (var i = 0; i < panels.length; i++) {
					if (panels[i].getAttribute('data-fsc-panel') === key) return panels[i];
				}
				return null;
			}

			function activate(tab, focusPanelless) {
				var key = tab.getAttribute('data-fsc-tab');
				tabs.forEach(function (item) {
					var on = item === tab;
					item.setAttribute('aria-selected', on ? 'true' : 'false');
					item.tabIndex = on ? 0 : -1;
				});
				panels.forEach(function (panel) {
					panel.hidden = panel.getAttribute('data-fsc-panel') !== key;
				});
				nodes.forEach(function (node) {
					node.classList.toggle('is-active', node.getAttribute('data-fsc-node') === key);
				});
				if (focusPanelless) tab.focus();
			}

			function currentIndex() {
				for (var i = 0; i < tabs.length; i++) {
					if (tabs[i].getAttribute('aria-selected') === 'true') return i;
				}
				return 0;
			}

			tabs.forEach(function (tab, index) {
				/* Click covers mouse, touch and keyboard Enter/Space natively;
				   focus adds the automatic-activation pattern so keyboard and
				   screen-reader users hear the panel change as they move. */
				tab.addEventListener('click', function () {
					activate(tab, false);
				});
				tab.addEventListener('focus', function () {
					activate(tab, false);
				});
				tab.addEventListener('keydown', function (event) {
					var target = null;
					if (event.key === 'ArrowRight' || event.key === 'ArrowDown') target = (index + 1) % tabs.length;
					else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') target = (index - 1 + tabs.length) % tabs.length;
					else if (event.key === 'Home') target = 0;
					else if (event.key === 'End') target = tabs.length - 1;
					if (target === null) return;
					event.preventDefault();
					activate(tabs[target], true);
				});
			});

			/* Initial state: whatever the static markup selected (first node). */
			activate(tabs[currentIndex()], false);
			root.classList.add('is-enhanced');
		});
	}

	function init() {
		initPathway();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
