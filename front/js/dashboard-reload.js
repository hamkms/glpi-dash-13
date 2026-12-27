(function () {
	'use strict';

	var STORAGE_KEY = 'dashRelInt';
	var ALLOWED = ['0', '30', '45', '60', '120', '240', '300'];
	var timerId = null;

	function countdownEl() {
		return document.getElementById('dashboard-reload-count');
	}

	function reloadButton() {
		return document.getElementById('dashboard-reload-button');
	}

	function startTimer(interval) {
		var counter = interval;
		var label = countdownEl();
		var button = reloadButton();
		if (label) {
			label.textContent = String(counter);
		}
		if (button) {
			button.disabled = true;
		}
		timerId = setInterval(function () {
			counter -= 1;
			if (counter <= 0) {
				window.location.reload();
				return;
			}
			if (label) {
				label.textContent = String(counter);
			}
		}, 1000);
	}

	function stopTimer() {
		if (timerId !== null) {
			clearInterval(timerId);
			timerId = null;
		}
		var label = countdownEl();
		var button = reloadButton();
		if (label) {
			label.textContent = '';
		}
		if (button) {
			button.disabled = false;
		}
	}

	function init() {
		var select = document.getElementById('dashboard-reload-interval');
		var button = reloadButton();
		if (!select || !button) {
			return;
		}

		var stored = null;
		try {
			stored = localStorage.getItem(STORAGE_KEY);
		} catch (e) {
			stored = null;
		}
		if (ALLOWED.indexOf(stored) === -1) {
			stored = '0';
		}
		select.value = stored;

		button.addEventListener('click', function () {
			window.location.reload();
		});

		select.addEventListener('change', function () {
			var value = select.value;
			if (ALLOWED.indexOf(value) === -1) {
				value = '0';
			}
			try {
				localStorage.setItem(STORAGE_KEY, value);
			} catch (e) {
				/* storage unavailable: apply for this page load only */
			}
			window.location.reload();
		});

		if (stored !== '0') {
			startTimer(parseInt(stored, 10));
		} else {
			stopTimer();
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();