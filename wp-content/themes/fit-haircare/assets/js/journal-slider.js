(() => {
	const slider = document.querySelector('.journal-slider');
	if (!slider) return;

	const track = slider.querySelector('.journal-track');
	const slides = Array.from(track.children);
	const controls = slider.querySelector('.journal-controls');
	const [prev, next] = controls.querySelectorAll('button');
	const counter = controls.querySelector('span');
	const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
	let active = -1;

	function sync() {
		const index = Math.round(track.scrollLeft / track.clientWidth);
		if (index === active || !slides[index]) return;
		if (slides[active]?.contains(document.activeElement)) next.focus({ preventScroll: true });
		active = index;
		slides.forEach((slide, i) => { slide.inert = i !== index; });
		counter.textContent = (index + 1) + ' / ' + slides.length;
	}

	function move(delta) {
		const index = (active + delta + slides.length) % slides.length;
		track.scrollTo({ left: index * track.clientWidth, behavior: reduced.matches ? 'instant' : 'smooth' });
	}

	prev.addEventListener('click', () => move(-1));
	next.addEventListener('click', () => move(1));
	slider.addEventListener('keydown', event => {
		if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
		if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
		event.preventDefault();
		move(event.key === 'ArrowLeft' ? -1 : 1);
	});
	track.addEventListener('scroll', sync, { passive: true });
	controls.hidden = false;
	sync();
})();
