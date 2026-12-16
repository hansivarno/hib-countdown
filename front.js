(() => {
	'use strict';
	const clocks = new Map();
	const reduced = matchMedia('(prefers-reduced-motion: reduce)');
	let alarm;

	// The static pair shows the new upper leaf and the old lower leaf. Only
	// the two surfaces sharing the center hinge rotate through the change.
	function flip(tile, before, after) {
		tile.querySelectorAll('.hibe-count-leaf').forEach(node => node.remove());
		for (const side of ['back', 'top', 'bottom']) {
			const leaf = document.createElement('span');
			leaf.className = 'hibe-count-leaf hibe-count-' + side;
			leaf.setAttribute('aria-hidden', 'true');
			const face = document.createElement('span');
			face.textContent = side === 'bottom' ? after : before;
			leaf.append(face);
			tile.append(leaf);
			setTimeout(() => leaf.remove(), 650);
		}
	}

	function prepare(root) {
		const running = root.querySelector('.hibe-count-running');
		const clock = root.querySelector('.hibe-count-units');
		const date = root.querySelector('time');
		const toggle = root.querySelector('.hibe-count-toggle');
		const units = Array.from(root.querySelectorAll('.hibe-count-unit'), node => ({
			value: node.querySelector('.hibe-count-value'),
			tile: node.querySelector('.hibe-count-tile'),
			label: node.querySelector('.hibe-count-name'),
			duration: Number(node.dataset.unit),
			one: node.dataset.one,
			many: node.dataset.many,
		}));
		const interval = units[units.length - 1].duration;
		const target = Number(root.dataset.target) * 1000;
		const designFlip = root.classList.contains('hibe-count-flip');
		function showClock(show) {
			date.hidden = show;
			clock.hidden = !show;
			toggle.textContent = show ? toggle.dataset.date : toggle.dataset.clock;
		}
		toggle.addEventListener('click', () => showClock(clock.hidden));
		toggle.hidden = false;
		showClock(true);
		return now => {
			const left = Math.max(0, target - now);
			// A timer showing only whole minutes must not say zero a minute early.
			let seconds = Math.ceil(left / (interval * 1000)) * interval;
			if (!left) {
				toggle.hidden = true;
				if (root.dataset.expiry === 'hide') root.hidden = true;
				if (root.dataset.expiry !== 'zero') {
					running.hidden = true;
					root.querySelector('.hibe-count-ended').hidden = false;
					return Infinity;
				}
				showClock(true);
			}
			for (const unit of units) {
				const amount = Math.floor(seconds / unit.duration);
				seconds %= unit.duration;
				const text = String(amount).padStart(2, '0');
				const old = unit.value.textContent;
				if (text === old) continue;
				unit.tile.style.setProperty('--count-length', String(text.length));
				unit.value.textContent = text;
				unit.label.textContent = amount === 1 ? unit.one : unit.many;
				if (old && old.length === text.length && designFlip && !reduced.matches && !clock.hidden) {
					flip(unit.tile, old, text);
				}
			}
			return left ? (left - 1) % (interval * 1000) + 1 : Infinity;
		};
	}

	function tick() {
		clearTimeout(alarm);
		if (document.hidden) return;
		const now = Date.now();
		let wait = Infinity;
		for (const [root, update] of clocks) {
			if (!root.isConnected) clocks.delete(root);
			else wait = Math.min(wait, update(now));
		}
		if (isFinite(wait)) alarm = setTimeout(tick, wait + 10);
	}

	function scan() {
		document.querySelectorAll('.hibe-count[data-target]').forEach(root => {
			if (!clocks.has(root)) clocks.set(root, prepare(root));
		});
		tick();
	}
	document.addEventListener('visibilitychange', tick);
	window.addEventListener('pageshow', tick);
	document.addEventListener('hibe:preview', scan);
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', scan);
	else scan();
})();
