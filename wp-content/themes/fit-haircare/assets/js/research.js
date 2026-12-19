(() => {
	const hero = document.querySelector('.fite-hero--science, .fhm-science');
	if (hero) {
		const toggle = document.createElement('button');
		toggle.type = 'button';
		toggle.className = 'orb-toggle';
		toggle.setAttribute('aria-label', 'Tạm dừng chuyển động');
		toggle.addEventListener('click', () => {
			const paused = hero.classList.toggle('orb-paused');
			toggle.setAttribute('aria-label', paused ? 'Tiếp tục chuyển động' : 'Tạm dừng chuyển động');
		});
		if (hero.classList.contains('fhm-science')) {
			const sparks = document.createElement('span');
			sparks.className = 'orb-sparks';
			sparks.setAttribute('aria-hidden', 'true');
			hero.append(sparks);
		}
		hero.append(toggle);
		hero.classList.add('orb-ready');
	}

	const list = document.querySelector('.fite-science .research-tabs');
	if (!list) return;
	const tabs = Array.from(list.querySelectorAll('[role="tab"]'));
	const panels = tabs.map(tab => document.getElementById(tab.getAttribute('aria-controls')));
	if (!tabs.length || panels.some(panel => !panel)) return;

	function select(index) {
		tabs.forEach((tab, i) => {
			const active = index === i;
			tab.tabIndex = active ? 0 : -1;
			tab.setAttribute('aria-selected', String(active));
			panels[i].hidden = !active;
		});
	}

	tabs.forEach((tab, i) => {
		const panel = panels[i];
		panel.setAttribute('role', 'tabpanel');
		panel.setAttribute('aria-labelledby', tab.id);
		panel.tabIndex = 0;
		tab.addEventListener('click', () => select(i));
		tab.addEventListener('keydown', event => {
			const last = tabs.length - 1;
			const target = { ArrowLeft: i ? i - 1 : last, ArrowRight: i === last ? 0 : i + 1, Home: 0, End: last }[event.key];
			if (target === undefined) return;
			event.preventDefault();
			select(target);
			tabs[target].focus();
		});
	});
	select(0);
	list.hidden = false;

	if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
		const observer = new IntersectionObserver(entries => {
			for (const entry of entries) {
				if (!entry.isIntersecting) continue;
				entry.target.classList.add('in-view');
				observer.unobserve(entry.target);
			}
		});
		document.querySelectorAll('.fite-science .fite-media, .fite-science .study').forEach(el => observer.observe(el));
	}
})();
