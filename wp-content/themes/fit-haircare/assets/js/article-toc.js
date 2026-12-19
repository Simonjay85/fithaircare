(() => {
	const toc = document.querySelector('.fite-toc');
	if (!toc) return;
	const layout = toc.closest('.fite-article-layout');
	const article = layout.querySelector('.fite-article-body .fit-prose');
	const list = toc.querySelector('ol');
	const heading = toc.querySelector('h2');
	const percent = toc.querySelector('.fit-read-progress');
	const line = toc.querySelector('.fit-read-line');
	const header = document.querySelector('.fit-site-header');
	const mobile = matchMedia('(max-width: 900px)');
	const items = Array.from(list.querySelectorAll('a')).map(link => ({
		link, target: document.getElementById(link.getAttribute('href').slice(1))
	})).filter(item => item.target);
	if (!items.length || !article || !line) return;
	const button = document.createElement('button');
	button.type = 'button';
	list.id = 'fit-article-sections';
	button.setAttribute('aria-controls', list.id);
	function expand(open) {
		button.setAttribute('aria-expanded', String(open));
		list.hidden = !open;
	}
	button.addEventListener('click', () => expand(list.hidden));
	let active, scheduled = false, inset = 0;
	function update() {
		scheduled = false;
		const top = Math.max(inset, (header?.getBoundingClientRect().bottom || 0) + 18);
		const rect = article.getBoundingClientRect();
		const progress = Math.min(1, Math.max(0, (top - rect.top) / Math.max(1, rect.height - innerHeight + top)));
		const text = Math.round(progress * 100) + '%';
		if (percent.textContent !== text) percent.textContent = text;
		line.firstElementChild.style.transform = 'scaleX(' + progress + ')';
		let current = items[0].link;
		for (const {link, target} of items) {
			if (target.getBoundingClientRect().top <= top + 12) current = link;
		}
		if (active === current) return;
		active?.removeAttribute('aria-current');
		active = current;
		active.setAttribute('aria-current', 'location');
		if (!mobile.matches && !list.contains(document.activeElement)) {
			const box = active.getBoundingClientRect();
			const bounds = list.getBoundingClientRect();
			if (box.top < bounds.top || box.bottom > bounds.bottom) {
				list.scrollTop += box.top - bounds.top - (list.clientHeight - box.height) / 2;
			}
		}
	}
	function resize() {
		inset = parseFloat(getComputedStyle(document.documentElement).scrollPaddingTop) || 0;
		const offset = (header?.offsetHeight || 72) + (document.querySelector('#wpadminbar')?.offsetHeight || 0) + 18;
		layout.style.setProperty('--reading-top', offset + 'px');
		layout.style.setProperty('--reading-extra', Math.max(0, offset - inset) + 'px');
		if (mobile.matches && !button.parentNode) {
			button.append(...heading.childNodes);
			heading.append(button);
			expand(false);
		} else if (!mobile.matches && button.parentNode) {
			button.replaceWith(...button.childNodes);
			expand(true);
		}
		update();
	}
	line.hidden = percent.hidden = false;
	resize();
	if (header && window.ResizeObserver) new ResizeObserver(resize).observe(header);
	window.addEventListener('resize', resize);
	window.addEventListener('load', update);
	window.addEventListener('scroll', () => {
		if (!scheduled) {
			scheduled = true;
			requestAnimationFrame(update);
		}
	}, {passive:true});
})();
