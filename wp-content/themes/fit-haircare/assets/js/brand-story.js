/* Only reorganize the existing About page's legacy Gutenberg groups. */
(function () {
	const content = document.querySelector('.story-content');
	if (!content) return;
	const guide = content.querySelector(':scope > .fit-about-blocks');
	if (!guide) return;
	const headings = guide.querySelectorAll(':scope > h2');
	if (!headings.length) return;
	const panels = [];
	for (const heading of headings) {
		const panel = document.createElement('details');
		const label = document.createElement('summary');
		label.textContent = heading.textContent;
		if (heading.id) panel.id = heading.id;
		panel.append(label);
		while (heading.nextElementSibling && heading.nextElementSibling.tagName !== 'H2') {
			panel.append(heading.nextElementSibling);
		}
		heading.replaceWith(panel);
		panels.push(panel);
	}
	content.classList.add('is-organized');
	function revealAnchor() {
		if (!location.hash) return;
		const target = document.getElementById(location.hash.slice(1));
		const parent = target && target.closest('details');
		if (panels.includes(parent)) {
			parent.open = true;
			target.scrollIntoView({block:'start'});
		}
	}
	window.addEventListener('hashchange', revealAnchor);
	revealAnchor();
})();
