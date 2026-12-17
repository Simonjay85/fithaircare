/**
 * FIT Interactions frontend: hair quiz, ritual tabs, FAQ accordion.
 * Vanilla JS, no dependencies, no tracking/storage/network calls.
 */
(function () {
	'use strict';

	function toArray(list) {
		return Array.prototype.slice.call(list || []);
	}

	/* ---------------- Hair quiz ---------------- */
	function initQuiz(root) {
		var form = root.querySelector('[data-fit-quiz-form]');
		if (!form) {
			return;
		}
		var steps = toArray(form.querySelectorAll('[data-fit-quiz-step]'));
		var result = form.querySelector('[data-fit-quiz-result]');
		var noteEl = form.querySelector('[data-fit-quiz-note]');
		var scalpEl = form.querySelector('[data-fit-quiz-scalp-tip]');
		var next = root.querySelector('[data-fit-quiz-next]');
		var nextLabel = root.querySelector('[data-fit-quiz-next-label]');
		var back = root.querySelector('[data-fit-quiz-back]');
		var resetBtn = form.querySelector('[data-fit-quiz-reset]');
		var alertEl = root.querySelector('[data-fit-quiz-alert]');
		var hint = root.querySelector('[data-fit-quiz-hint]');
		var bar = root.querySelector('[data-fit-quiz-progressbar]');
		var segs = bar ? toArray(bar.querySelectorAll('span')) : [];
		var stepLabel = root.querySelector('[data-fit-quiz-step-label]');
		if (!next || steps.length !== 3) {
			return;
		}

		/* Stacked layout (<=1024px): Back/Next + hint must follow the choices
		   in both visual order and keyboard/tab order, so relocate the nodes
		   into the form; wide layout keeps them in the progress column. */
		var controls = root.querySelector('.fitx-quiz__controls');
		var asideCopy = root.querySelector('.fitx-quiz__aside-copy');
		function placeControls() {
			if (!controls || !asideCopy) {
				return;
			}
			if (window.matchMedia('(max-width: 1024px)').matches) {
				form.appendChild(controls);
				if (hint) {
					form.appendChild(hint);
				}
			} else {
				asideCopy.appendChild(controls);
				if (hint) {
					asideCopy.appendChild(hint);
				}
			}
		}
		placeControls();
		var quizMq = window.matchMedia('(max-width: 1024px)');
		if (quizMq.addEventListener) {
			quizMq.addEventListener('change', placeControls);
		}

		function nameFor(suffix) {
			var input = form.querySelector('input[name$="-' + suffix + '"]');
			return input ? input.getAttribute('name') : '';
		}
		var names = [nameFor('loc'), nameFor('sev'), nameFor('scalp')];

		var idx = 0;
		var showingResult = false;

		function valueOf(name) {
			var checked = name ? form.querySelector('input[name="' + name + '"]:checked') : null;
			return checked ? checked.value : '';
		}

		function hideAlert() {
			if (alertEl) {
				alertEl.hidden = true;
				alertEl.textContent = '';
			}
		}

		function showAlert(message) {
			if (!alertEl) {
				return;
			}
			alertEl.textContent = message;
			alertEl.hidden = false;
		}

		function sync() {
			if (showingResult) {
				return;
			}
			var hasValue = Boolean(valueOf(names[idx]));
			next.disabled = !hasValue;
			next.hidden = false;
			if (hint) {
				hint.hidden = hasValue;
			}
			if (back) {
				back.hidden = idx === 0;
			}
			if (nextLabel) {
				nextLabel.textContent = idx === 2 ? 'Xem lộ trình phù hợp' : 'Tiếp tục';
			}
			if (stepLabel) {
				stepLabel.textContent = 'Bước ' + (idx + 1) + '/3';
			}
			if (bar) {
				bar.setAttribute('aria-valuenow', String(idx + 1));
				bar.setAttribute('aria-valuetext', 'Bước ' + (idx + 1) + '/3');
			}
			segs.forEach(function (seg, j) {
				seg.classList.toggle('is-on', j <= idx);
			});
		}

		function focusFirstInStep(i) {
			var first = steps[i] ? steps[i].querySelector('input[type="radio"]') : null;
			if (first) {
				first.focus();
			}
		}

		function showStep(i) {
			steps.forEach(function (step, j) {
				step.hidden = j !== i;
			});
			if (result) {
				result.hidden = true;
			}
			toArray(form.querySelectorAll('[data-fit-quiz-result-for]')).forEach(function (variant) {
				variant.hidden = true;
			});
			showingResult = false;
			idx = i;
			hideAlert();
			sync();
			focusFirstInStep(i);
		}

		function showResult() {
			var loc = valueOf(names[0]);
			var sev = valueOf(names[1]);
			var scalp = valueOf(names[2]);
			if (!loc || !sev || !scalp) {
				showAlert('Hãy chọn một mục ở từng bước để xem lộ trình phù hợp.');
				return;
			}
			var score = (loc === 'forehead' ? 1 : 2) + (sev === 'mild' ? 0 : sev === 'noticeable' ? 1 : 2);
			var key = score >= 3 ? 'trio' : score <= 1 ? 'duo' : 'serum';
			var locText = {
				forehead: 'Tóc thưa chủ yếu ở hai bên trán',
				crown: 'Tóc thưa tập trung ở đỉnh đầu',
				all: 'Tóc thưa toàn đầu'
			}[loc] || '';
			var sevText = {
				mild: 'mức rụng còn ít',
				noticeable: 'rụng nhiều hơn, thấy tóc trên lược và gối',
				visible: 'tóc mỏng dần, bắt đầu thấy rõ da đầu'
			}[sev] || '';
			var scalpTips = key === 'duo' ? {
				oily: 'Da đầu dầu: ưu tiên làm sạch mỗi ngày với dầu gội Active và massage nhẹ nhàng khi gội.',
				dry: 'Da đầu khô dễ ngứa: massage nhẹ tay khi gội xả, tránh chà xát mạnh. Nếu ngứa rát kéo dài, hãy ngưng dùng và nhắn FIT tư vấn.',
				normal: 'Da đầu cân bằng: duy trì nhịp gội hằng ngày với bộ đôi gội và xả Active.'
			} : {
				oily: 'Da đầu dầu: ưu tiên làm sạch mỗi ngày và massage serum lên da đầu khô ráo sau khi gội.',
				dry: 'Da đầu khô dễ ngứa: massage nhẹ tay, tránh chà xát mạnh. Nếu ngứa rát kéo dài, hãy ngưng dùng và nhắn FIT tư vấn.',
				normal: 'Da đầu cân bằng: duy trì nhịp gội hằng ngày và bước serum sáng – tối.'
			};
			if (noteEl) {
				noteEl.textContent = locText + (sevText ? ' · ' + sevText : '') + '.';
			}
			if (scalpEl) {
				scalpEl.textContent = scalpTips[scalp] || '';
			}
			steps.forEach(function (step) {
				step.hidden = true;
			});
			var visibleHeading = null;
			toArray(form.querySelectorAll('[data-fit-quiz-result-for]')).forEach(function (variant) {
				var on = variant.getAttribute('data-fit-quiz-result-for') === key;
				variant.hidden = !on;
				if (on) {
					visibleHeading = variant.querySelector('h3');
				}
			});
			if (result) {
				result.hidden = false;
			}
			showingResult = true;
			next.hidden = true;
			next.disabled = true;
			if (back) {
				back.hidden = true;
			}
			if (hint) {
				hint.hidden = true;
			}
			hideAlert();
			if (stepLabel) {
				stepLabel.textContent = 'Kết quả của bạn';
			}
			if (bar) {
				bar.setAttribute('aria-valuenow', '3');
				bar.setAttribute('aria-valuetext', 'Kết quả của bạn');
			}
			segs.forEach(function (seg) {
				seg.classList.add('is-on');
			});
			if (visibleHeading) {
				visibleHeading.focus();
			}
		}

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			if (!showingResult && !valueOf(names[idx])) {
				showAlert('Hãy chọn một mục để tiếp tục.');
				focusFirstInStep(idx);
			}
		});
		form.addEventListener('change', function () {
			hideAlert();
			sync();
		});
		next.addEventListener('click', function () {
			if (showingResult) {
				return;
			}
			if (!valueOf(names[idx])) {
				showAlert('Hãy chọn một mục để tiếp tục.');
				focusFirstInStep(idx);
				return;
			}
			if (idx < 2) {
				showStep(idx + 1);
			} else {
				showResult();
			}
		});
		if (back) {
			back.addEventListener('click', function () {
				if (!showingResult && idx > 0) {
					showStep(idx - 1);
				}
			});
		}
		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				form.reset();
				showStep(0);
			});
		}
		sync();
	}

	/* ---------------- Ritual tabs (APG pattern) ---------------- */
	function initRitual(root) {
		var tabs = toArray(root.querySelectorAll('[data-fit-ritual-tab]'));
		if (!tabs.length) {
			return;
		}
		function panelFor(tab) {
			var id = tab.getAttribute('aria-controls');
			return id ? document.getElementById(id) : null;
		}
		function select(tab, moveFocus) {
			tabs.forEach(function (t) {
				var on = t === tab;
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
				var panel = panelFor(t);
				if (panel) {
					panel.hidden = !on;
				}
			});
			if (moveFocus) {
				tab.focus();
			}
		}
		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () {
				select(tab, false);
			});
			tab.addEventListener('keydown', function (event) {
				var target = null;
				if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
					target = tabs[(i + 1) % tabs.length];
				} else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
					target = tabs[(i - 1 + tabs.length) % tabs.length];
				} else if (event.key === 'Home') {
					target = tabs[0];
				} else if (event.key === 'End') {
					target = tabs[tabs.length - 1];
				}
				if (target) {
					event.preventDefault();
					select(target, true);
				}
			});
		});
	}

	/* ---------------- FAQ accordion (single-open) ---------------- */
	function initFaq(root) {
		var buttons = toArray(root.querySelectorAll('[data-fit-faq-item] .fitx-faq__button'));
		if (!buttons.length) {
			return;
		}
		function setOpen(button, open) {
			button.setAttribute('aria-expanded', open ? 'true' : 'false');
			var panelId = button.getAttribute('aria-controls');
			var panel = panelId ? document.getElementById(panelId) : null;
			if (panel) {
				panel.hidden = !open;
			}
		}
		function toggle(button) {
			var wasOpen = button.getAttribute('aria-expanded') === 'true';
			buttons.forEach(function (b) {
				setOpen(b, false);
			});
			setOpen(button, !wasOpen);
		}
		buttons.forEach(function (button, i) {
			button.addEventListener('click', function () {
				toggle(button);
			});
			button.addEventListener('keydown', function (event) {
				var target = null;
				if (event.key === 'ArrowDown') {
					target = buttons[(i + 1) % buttons.length];
				} else if (event.key === 'ArrowUp') {
					target = buttons[(i - 1 + buttons.length) % buttons.length];
				} else if (event.key === 'Home') {
					target = buttons[0];
				} else if (event.key === 'End') {
					target = buttons[buttons.length - 1];
				}
				if (target) {
					event.preventDefault();
					target.focus();
				}
			});
		});
	}

	function init() {
		/* Root attribute is data-fitx-quiz (not data-fit-quiz): the
		   fit-gutenberg plugin's fit-dna.js binds [data-fit-quiz] roots
		   expecting its own .fit-dna-quiz-app markup and throws on ours. */
		toArray(document.querySelectorAll('[data-fitx-quiz]')).forEach(initQuiz);
		toArray(document.querySelectorAll('[data-fit-ritual]')).forEach(initRitual);
		toArray(document.querySelectorAll('[data-fit-faq]')).forEach(initFaq);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();

