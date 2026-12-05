/**
 * MCOA promo: "Sell or Buy a MyCiti plot" banner, the social media strip,
 * and the Contact MCOA enquiry form (posts to plot-enquiry.php).
 *
 * Shared by every page. Include it right after </header>:
 *   <script src="assets/js/mcoa-promo.js?v=YYYYMMDD"></script>
 * It inserts its markup in place, so there is no layout shift.
 */
(function () {
	'use strict';

	var SOCIAL = [
		{ title: 'Facebook', icon: 'fab fa-facebook-f', cls: 'fb', url: 'https://www.facebook.com/profile.php?id=61582301592288' },
		{ title: 'X (Twitter)', icon: 'fab fa-twitter', cls: 'x', url: 'https://x.com/myciti_bidadi' },
		{ title: 'Instagram', icon: 'fab fa-instagram', cls: 'ig', url: 'https://www.instagram.com/myciti.bidadi' },
		{ title: 'YouTube', icon: 'fab fa-youtube', cls: 'yt', url: 'https://youtube.com/@mycitibidadi' },
		{ title: 'Threads', icon: 'fab fa-threads', cls: 'th', url: 'https://threads.net/mycitibidadi' }
	];

	var script = document.currentScript;
	if (!script) return;

	var socialLinks = SOCIAL.map(function (s) {
		return '<a class="mcoa-social-' + s.cls + '" href="' + s.url + '" target="_blank" rel="noopener noreferrer" title="' + s.title + '" aria-label="' + s.title + '"><i class="' + s.icon + '"></i></a>';
	}).join('');

	script.insertAdjacentHTML('beforebegin',
		'<section class="mcoa-promo">' +
			'<div class="container">' +
				'<div class="mcoa-promo-box">' +
					'<div class="mcoa-promo-icon"><i class="fas fa-handshake"></i></div>' +
					'<div class="mcoa-promo-text">' +
						'<h4>Sell or Buy a MyCiti plot</h4>' +
						'<p>Hassle free, best value, and quickly.</p>' +
					'</div>' +
					'<button type="button" class="mcoa-promo-btn" data-mcoa-open>Contact MCOA <i class="fas fa-arrow-right"></i></button>' +
				'</div>' +
			'</div>' +
		'</section>' +
		'<section class="mcoa-social">' +
			'<div class="container text-center">' +
				'<span>Follow us on Social Media</span>' + socialLinks +
			'</div>' +
		'</section>'
	);

	var MODAL_HTML =
		'<div class="mcoa-modal" role="dialog" aria-modal="true" aria-labelledby="mcoaModalTitle">' +
			'<div class="mcoa-modal-card">' +
				'<button type="button" class="mcoa-modal-close" data-mcoa-close aria-label="Close">&times;</button>' +
				'<h3 id="mcoaModalTitle">Contact MCOA</h3>' +
				'<p class="mcoa-modal-sub">Tell us about the plot and MCOA will get in touch with you.</p>' +
				'<form class="mcoa-form" novalidate>' +
					'<div class="mcoa-toggle" role="radiogroup" aria-label="I want to">' +
						'<label><input type="radio" name="type" value="sell" checked> <span>I want to sell</span></label>' +
						'<label><input type="radio" name="type" value="buy"> <span>I want to buy</span></label>' +
					'</div>' +
					'<div class="mcoa-field">' +
						'<label for="mcoaName" data-sell="Name (as registered for the plot)*" data-buy="Name*"></label>' +
						'<input id="mcoaName" name="name" type="text" maxlength="100" autocomplete="name" required>' +
					'</div>' +
					'<div class="mcoa-field">' +
						'<label for="mcoaPhone">Contact phone number*</label>' +
						'<input id="mcoaPhone" name="phone" type="tel" maxlength="20" autocomplete="tel" placeholder="+91 98xxxxxxxx" required>' +
					'</div>' +
					'<div class="mcoa-field" data-only="buy">' +
						'<label for="mcoaLocation">Your location*</label>' +
						'<input id="mcoaLocation" name="location" type="text" maxlength="100" placeholder="e.g. Bengaluru, Kengeri">' +
					'</div>' +
					'<div class="mcoa-row">' +
						'<div class="mcoa-field">' +
							'<label for="mcoaPhase" data-sell="Phase*" data-buy="Preferred phase*"></label>' +
							'<select id="mcoaPhase" name="phase" required>' +
								'<option value="">-- Select --</option>' +
								'<option value="1">Phase 1</option>' +
								'<option value="2">Phase 2</option>' +
								'<option value="any" data-only="buy">Either phase</option>' +
							'</select>' +
						'</div>' +
						'<div class="mcoa-field" data-only="sell">' +
							'<label for="mcoaSite">Site number*</label>' +
							'<input id="mcoaSite" name="site_number" type="text" maxlength="50" placeholder="e.g. 220">' +
						'</div>' +
					'</div>' +
					'<div class="mcoa-field">' +
						'<label for="mcoaRate" data-sell="Expected price (₹ per sq ft)*" data-buy="Budget (₹ per sq ft)*"></label>' +
						'<input id="mcoaRate" name="rate" type="number" inputmode="numeric" min="1" max="1000000" step="1" required>' +
					'</div>' +
					'<div class="mcoa-field">' +
						'<label for="mcoaComments">Comments</label>' +
						'<textarea id="mcoaComments" name="comments" maxlength="2000" rows="3"></textarea>' +
					'</div>' +
					'<div class="mcoa-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>' +
					'<p class="mcoa-error" role="alert" hidden></p>' +
					'<button type="submit" class="mcoa-promo-btn mcoa-submit">Send to MCOA <i class="fas fa-arrow-right"></i></button>' +
				'</form>' +
				'<div class="mcoa-success" hidden>' +
					'<div class="mcoa-success-icon"><i class="fas fa-check"></i></div>' +
					'<h3>Thank you!</h3>' +
					'<p>Your request has been sent. MCOA will contact you shortly.</p>' +
					'<button type="button" class="mcoa-promo-btn" data-mcoa-close>Close</button>' +
				'</div>' +
			'</div>' +
		'</div>';

	var modal = null;
	var lastFocus = null;

	function currentType(form) {
		return form.querySelector('input[name="type"]:checked').value;
	}

	function applyType(form) {
		var type = currentType(form);
		form.querySelectorAll('[data-sell]').forEach(function (el) {
			el.textContent = el.getAttribute('data-' + type);
		});
		form.querySelectorAll('[data-only]').forEach(function (el) {
			var show = el.getAttribute('data-only') === type;
			el.hidden = !show;
			if (el.tagName === 'OPTION') {
				el.disabled = !show;
				if (!show && el.selected) el.parentNode.value = '';
			}
			el.querySelectorAll('input').forEach(function (input) { input.required = show; });
		});
	}

	function showError(form, message) {
		var el = form.querySelector('.mcoa-error');
		el.textContent = message;
		el.hidden = !message;
	}

	function buildModal() {
		document.body.insertAdjacentHTML('beforeend', MODAL_HTML);
		modal = document.body.lastElementChild;
		var form = modal.querySelector('form');

		form.addEventListener('change', function (e) {
			if (e.target.name === 'type') applyType(form);
		});
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			submitForm(form);
		});
		modal.addEventListener('click', function (e) {
			if (e.target === modal || e.target.closest('[data-mcoa-close]')) closeModal();
		});
		modal.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') closeModal();
		});
		applyType(form);
	}

	function openModal(type) {
		if (!modal) buildModal();
		lastFocus = document.activeElement;
		var form = modal.querySelector('form');
		if (type) {
			form.querySelector('input[name="type"][value="' + type + '"]').checked = true;
			applyType(form);
		}
		form.hidden = false;
		modal.querySelector('.mcoa-success').hidden = true;
		showError(form, '');
		modal.classList.add('is-open');
		document.documentElement.classList.add('mcoa-modal-open');
		setTimeout(function () { form.querySelector('input[name="type"]:checked').focus(); }, 50);
	}

	function closeModal() {
		if (!modal) return;
		modal.classList.remove('is-open');
		document.documentElement.classList.remove('mcoa-modal-open');
		if (lastFocus && lastFocus.focus) lastFocus.focus();
		if (Object.prototype.hasOwnProperty.call(HASH_TYPES, location.hash) && history.replaceState) {
			history.replaceState(null, '', location.pathname + location.search);
		}
	}

	function submitForm(form) {
		showError(form, '');
		if (!form.checkValidity()) {
			showError(form, 'Please fill in all required fields.');
			var invalid = form.querySelector(':invalid');
			if (invalid) invalid.focus();
			return;
		}

		var button = form.querySelector('.mcoa-submit');
		button.disabled = true;
		button.textContent = 'Sending...';

		var data = new FormData(form);
		data.append('page', window.location.pathname);

		fetch('get-csrf-token.php', { credentials: 'same-origin', cache: 'no-store' })
			.then(function (r) { return r.json(); })
			.then(function (json) {
				data.append('csrf_token', json.token);
				return fetch('plot-enquiry.php', { method: 'POST', body: data, credentials: 'same-origin' });
			})
			.then(function (r) { return r.json(); })
			.then(function (result) {
				if (result.ok) {
					form.reset();
					applyType(form);
					form.hidden = true;
					var success = modal.querySelector('.mcoa-success');
					success.hidden = false;
					success.querySelector('button').focus();
				} else {
					showError(form, result.error || 'Something went wrong. Please try again.');
				}
			})
			.catch(function () {
				showError(form, 'We could not send your request right now. Please try again later or call +91 9900742192.');
			})
			.then(function () {
				button.disabled = false;
				button.innerHTML = 'Send to MCOA <i class="fas fa-arrow-right"></i>';
			});
	}

	document.addEventListener('click', function (e) {
		if (e.target.closest('[data-mcoa-open]')) openModal();
	});

	// Shareable links open the form directly:
	//   https://mycitibidadi.com/#sell   (seller form)
	//   https://mycitibidadi.com/#buy    (buyer form)
	//   https://mycitibidadi.com/#contact-mcoa
	var HASH_TYPES = { '#sell': 'sell', '#buy': 'buy', '#contact-mcoa': null };
	function openFromHash() {
		if (Object.prototype.hasOwnProperty.call(HASH_TYPES, location.hash)) {
			openModal(HASH_TYPES[location.hash]);
		}
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', openFromHash);
	} else {
		openFromHash();
	}
	window.addEventListener('hashchange', openFromHash);
})();
