/* FIT Ingredient Atlas — progressive enhancement for /thanh-phan/.
   Without this script every row is visible and readable; the toolbar stays
   hidden (CSS keys off the .fia--js class added here). This file only adds
   live filtering: text search (diacritic-insensitive), one group filter
   (all / in FIT / reference) and combinable role filters. Roles combine
   with AND logic — an entry must carry every selected role — and all three
   dimensions combine with AND as well. Vanilla JS, no dependencies. */
(function () {
	'use strict';

	var root = document.querySelector('[data-fia-atlas]');
	if (!root) return;

	var searchInput = root.querySelector('[data-fia-search]');
	var countLine = root.querySelector('[data-fia-count]');
	var emptyState = root.querySelector('[data-fia-empty]');
	var tableWrap = root.querySelector('.fia-table-wrap');
	var cardsList = root.querySelector('.fia-cards');
	var resetButton = root.querySelector('[data-fia-reset]');
	var groupChips = Array.prototype.slice.call(root.querySelectorAll('[data-fia-group]'));
	var roleChips = Array.prototype.slice.call(root.querySelectorAll('[data-fia-role]'));
	var entryEls = Array.prototype.slice.call(root.querySelectorAll('[data-fia-entry]'));
	if (!entryEls.length) return;

	root.classList.add('fia--js');

	/* Fold Vietnamese diacritics so "gung" matches "Gừng" and "huong thao"
	   matches "Hương thảo". NFD strips most marks; đ/Đ need a manual map. */
	function fold(text) {
		return (text || '')
			.toLowerCase()
			.replace(/\u0111/g, 'd')
			.normalize('NFD')
			.replace(/[\u0300-\u036f]/g, '')
			.replace(/\s+/g, ' ')
			.trim()
	}

	/* Entries render twice in the DOM (table row + mobile card) under the
	   same data-fia-entry key. Group them so filtering toggles both and the
	   result count reflects unique ingredients. */
	var entries = {};
	var order = [];
	entryEls.forEach(function (el) {
		var key = el.getAttribute('data-fia-entry');
		if (!key) return;
		if (!entries[key]) {
			entries[key] = {
				els: [],
				fit: el.getAttribute('data-fia-fit') === '1',
				roles: (el.getAttribute('data-fia-roles') || '').split(/\s+/).filter(Boolean),
				text: fold(el.getAttribute('data-fia-text') || '')
			};
			order.push(key);
		}
		entries[key].els.push(el);
	});

	var total = order.length;
	var state = { query: '', group: 'all', roles: [] };

	function matches(entry) {
		if (state.group === 'fit' && !entry.fit) return false;
		if (state.group === 'ref' && entry.fit) return false;
		for (var i = 0; i < state.roles.length; i++) {
			if (entry.roles.indexOf(state.roles[i]) === -1) return false;
		}
		if (state.query && entry.text.indexOf(state.query) === -1) return false;
		return true;
	}

	function apply() {
		var visible = 0;
		order.forEach(function (key) {
			var entry = entries[key];
			var show = matches(entry);
			if (show) visible++;
			entry.els.forEach(function (el) {
				if (show) {
					el.removeAttribute('hidden');
				} else {
					el.setAttribute('hidden', '');
				}
			});
		});
		if (countLine) {
			countLine.textContent = 'Hiển thị ' + visible + ' trong ' + total + ' chất';
		}
		/* With zero matches the empty table shell would be noise: swap the
		   whole list for the empty state instead. */
		[tableWrap, cardsList].forEach(function (container) {
			if (!container) return;
			if (visible === 0) {
				container.setAttribute('hidden', '');
			} else {
				container.removeAttribute('hidden');
			}
		});
		if (emptyState) {
			if (visible === 0) {
				emptyState.removeAttribute('hidden');
			} else {
				emptyState.setAttribute('hidden', '');
			}
		}
	}

	if (searchInput) {
		searchInput.addEventListener('input', function () {
			state.query = fold(searchInput.value);
			apply();
		});
		searchInput.addEventListener('search', function () {
			/* Cleared via the native type=search affordance. */
			state.query = fold(searchInput.value);
			apply();
		});
	}

	groupChips.forEach(function (chip) {
		chip.addEventListener('click', function () {
			state.group = chip.getAttribute('data-fia-group') || 'all';
			groupChips.forEach(function (other) {
				other.setAttribute('aria-pressed', other === chip ? 'true' : 'false');
			});
			apply();
		});
	});

	roleChips.forEach(function (chip) {
		chip.addEventListener('click', function () {
			var role = chip.getAttribute('data-fia-role');
			var on = chip.getAttribute('aria-pressed') === 'true';
			chip.setAttribute('aria-pressed', on ? 'false' : 'true');
			var idx = state.roles.indexOf(role);
			if (on && idx !== -1) {
				state.roles.splice(idx, 1);
			} else if (!on && idx === -1) {
				state.roles.push(role);
			}
			apply();
		});
	});

	if (resetButton) {
		resetButton.addEventListener('click', function () {
			state.query = '';
			state.group = 'all';
			state.roles = [];
			if (searchInput) searchInput.value = '';
			groupChips.forEach(function (chip) {
				chip.setAttribute('aria-pressed', chip.getAttribute('data-fia-group') === 'all' ? 'true' : 'false');
			});
			roleChips.forEach(function (chip) {
				chip.setAttribute('aria-pressed', 'false');
			});
			apply();
			if (searchInput) searchInput.focus();
		});
	}
})();
