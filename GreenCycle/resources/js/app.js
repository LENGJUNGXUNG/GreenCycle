import './bootstrap';

window.addEventListener('load', () => {
	const loader = document.getElementById('global-loader');
	if (loader) {
		setTimeout(() => loader.classList.add('hidden'), 400);
	}
});

document.addEventListener('DOMContentLoaded', () => {
	const liveCounter = document.getElementById('live-counter-value');

	if (liveCounter) {
		const target = Number(liveCounter.dataset.target || 0);
		let current = 0;
		const step = Math.max(1, Math.ceil(target / 80));
		const timer = setInterval(() => {
			current += step;
			if (current >= target) {
				current = target;
				clearInterval(timer);
			}
			liveCounter.textContent = current.toLocaleString();
		}, 22);
	}

	const autoDetectButton = document.getElementById('auto-detect-location');
	const addressField = document.getElementById('address');

	if (autoDetectButton && addressField) {
		autoDetectButton.addEventListener('click', () => {
			if (!navigator.geolocation) {
				return;
			}

			navigator.geolocation.getCurrentPosition((position) => {
				const { latitude, longitude } = position.coords;
				addressField.value = `${addressField.value}\nAuto-detected coordinates: ${latitude.toFixed(6)}, ${longitude.toFixed(6)}`.trim();
			});
		});
	}
});
