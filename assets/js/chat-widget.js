/* Store chat widget: chatbot + live chat with the team (managed in Admin > Chatbot / Live chat). */
(function () {
	'use strict';
	var C = window.STORE_CHAT;
	if (!C || document.getElementById('oc-chat')) return;

	var KEY = 'store_chat_token';
	var token = null;
	try { token = localStorage.getItem(KEY); } catch (e) {}

	var lastId = 0, isOpen = false, busy = false, hasContact = false, pollTimer = null, polling = false;

	var ICONS = {
		chat: '<svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true"><path fill="currentColor" d="M12 3C6.5 3 2 6.9 2 11.7c0 2.4 1.1 4.6 3 6.2-.2 1.4-.8 2.7-1.8 3.6 2 .1 3.9-.6 5.3-1.8 1.1.3 2.3.5 3.5.5 5.5 0 10-3.9 10-8.7S17.5 3 12 3zm-4.5 10a1.3 1.3 0 110-2.6 1.3 1.3 0 010 2.6zm4.5 0a1.3 1.3 0 110-2.6 1.3 1.3 0 010 2.6zm4.5 0a1.3 1.3 0 110-2.6 1.3 1.3 0 010 2.6z"/></svg>',
		close: '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>',
		down: '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>',
		send: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M3.4 20.4l17.5-7.5a1 1 0 000-1.8L3.4 3.6a1 1 0 00-1.4 1.1L4 11l9 1-9 1-2 6.3a1 1 0 001.4 1.1z"/></svg>'
	};

	function esc(s) {
		return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}
	function fmt(s) {
		return esc(s).replace(/(https?:\/\/[^\s<]+[^\s<.,;:!?)])/g, '<a href="$1" target="_blank" rel="noopener">$1</a>').replace(/\n/g, '<br>');
	}

	/* ---------- build the widget ---------- */
	var root = document.createElement('div');
	root.id = 'oc-chat';
	root.className = 'oc-chat oc-' + (C.position === 'left' ? 'left' : 'right');
	root.style.setProperty('--oc-color', C.color || '#fed700');
	root.style.setProperty('--oc-text', C.textColor || '#111');
	root.innerHTML =
		'<div class="oc-panel" role="dialog" aria-label="' + esc(C.botName) + '" hidden>' +
			'<div class="oc-head">' +
				'<span class="oc-avatar"><img src="' + esc(C.avatar) + '" alt=""></span>' +
				'<div class="oc-title"><strong>' + esc(C.botName) + '</strong><span><i class="oc-dot"></i>' + esc(C.subtitle || 'Online') + '</span></div>' +
				'<button type="button" class="oc-close" aria-label="Close chat">' + ICONS.down + '</button>' +
			'</div>' +
			'<div class="oc-body" aria-live="polite"></div>' +
			'<div class="oc-quick"></div>' +
			'<form class="oc-form" autocomplete="off">' +
				'<textarea rows="1" maxlength="1000" placeholder="Type your message..." aria-label="Your message"></textarea>' +
				'<button type="submit" class="oc-send" aria-label="Send">' + ICONS.send + '</button>' +
			'</form>' +
		'</div>' +
		'<button type="button" class="oc-launcher" aria-label="Chat with us" aria-expanded="false">' +
			'<span class="oc-ic-open">' + ICONS.chat + '</span><span class="oc-ic-close">' + ICONS.close + '</span>' +
			'<span class="oc-badge" hidden></span>' +
		'</button>';
	document.body.appendChild(root);

	var panel = root.querySelector('.oc-panel'),
		body = root.querySelector('.oc-body'),
		quick = root.querySelector('.oc-quick'),
		form = root.querySelector('.oc-form'),
		input = form.querySelector('textarea'),
		sendBtn = form.querySelector('.oc-send'),
		launcher = root.querySelector('.oc-launcher'),
		badge = root.querySelector('.oc-badge');

	/* ---------- rendering ---------- */
	function scrollDown() { body.scrollTop = body.scrollHeight; }

	function renderQuick(show) {
		quick.innerHTML = '';
		if (!show || !C.quickReplies || !C.quickReplies.length) { quick.hidden = true; return; }
		C.quickReplies.forEach(function (q) {
			var b = document.createElement('button');
			b.type = 'button';
			b.className = 'oc-chip';
			b.textContent = q;
			b.addEventListener('click', function () { send(q); });
			quick.appendChild(b);
		});
		quick.hidden = false;
	}

	function productCards(products) {
		return '<div class="oc-products">' + products.map(function (p) {
			return '<a class="oc-product" href="' + esc(p.url) + '">' +
				'<img src="' + esc(p.image) + '" alt="" loading="lazy">' +
				'<span class="oc-product-info"><span class="oc-product-name">' + esc(p.name) + '</span>' +
				'<span class="oc-product-price">' + esc(p.price) +
				(p.mrp ? ' <s>' + esc(p.mrp) + '</s>' : '') +
				(p.off ? ' <em>-' + esc(p.off) + '%</em>' : '') + '</span>' +
				(p.in_stock ? '' : '<span class="oc-product-oos">Out of stock</span>') +
				'</span></a>';
		}).join('') + '</div>';
	}

	function contactForm() {
		var f = document.createElement('form');
		f.className = 'oc-contact';
		f.innerHTML =
			'<label>Leave your details so we can get back to you</label>' +
			'<input type="text" name="name" placeholder="Your name" maxlength="120" required autocomplete="name">' +
			'<input type="email" name="email" placeholder="Email address" maxlength="190" required autocomplete="email">' +
			'<button type="submit">Send details</button><span class="oc-contact-err"></span>';
		f.addEventListener('submit', function (e) {
			e.preventDefault();
			var btn = f.querySelector('button');
			btn.disabled = true;
			post(C.contact, { token: token, name: f.name.value, email: f.email.value, after: lastId })
				.then(function (r) {
					hasContact = true;
					body.querySelectorAll('.oc-contact').forEach(function (x) { x.remove(); });
					handle(r);
				})
				.catch(function (err) { f.querySelector('.oc-contact-err').textContent = err.message; btn.disabled = false; });
		});
		return f;
	}

	function render(m) {
		if (m.id && body.querySelector('[data-id="' + m.id + '"]')) return;
		var meta = m.meta || {};
		var wrap = document.createElement('div');
		wrap.className = 'oc-msg oc-' + m.sender;
		if (m.id) wrap.setAttribute('data-id', m.id);

		var html = '';
		if (m.sender === 'admin') html += '<span class="oc-who">Support team</span>';
		html += '<div class="oc-bubble">' + fmt(m.body);
		if (meta.products && meta.products.length) html += productCards(meta.products);
		if (meta.link) html += '<a class="oc-link" href="' + esc(meta.link.url) + '">' + esc(meta.link.label) + ' &rarr;</a>';
		html += '</div>';
		if (m.time) html += '<span class="oc-time">' + esc(m.time) + '</span>';
		wrap.innerHTML = html;

		if (meta.contact_form && !hasContact) wrap.appendChild(contactForm());
		body.appendChild(wrap);
		if (m.id) lastId = Math.max(lastId, m.id);
	}

	function typing(on) {
		var t = body.querySelector('.oc-typing');
		if (on && !t) {
			t = document.createElement('div');
			t.className = 'oc-msg oc-bot oc-typing';
			t.innerHTML = '<div class="oc-bubble"><i></i><i></i><i></i></div>';
			body.appendChild(t);
			scrollDown();
		} else if (!on && t) {
			t.remove();
		}
	}

	function setBadge(n) {
		badge.hidden = !n || isOpen;
		badge.textContent = n > 9 ? '9+' : n;
	}

	/* ---------- server ---------- */
	function post(url, data) {
		var params = new URLSearchParams();
		Object.keys(data).forEach(function (k) { if (data[k] != null) params.append(k, data[k]); });
		return fetch(url, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
			body: params.toString()
		}).then(function (res) {
			return res.json().catch(function () { return {}; }).then(function (json) {
				if (!res.ok || !json.ok) throw new Error(json.error || 'Something went wrong. Please try again.');
				return json;
			});
		});
	}

	function handle(r) {
		if (r.token && r.token !== token) {
			token = r.token;
			try { localStorage.setItem(KEY, token); } catch (e) {}
		}
		hasContact = !!r.has_contact;
		if (hasContact) body.querySelectorAll('.oc-contact').forEach(function (x) { x.remove(); });
		if (r.messages && r.messages.length) {
			// the locally shown greeting is replaced by the stored conversation
			body.querySelectorAll('.oc-local').forEach(function (x) { x.remove(); });
			var nearBottom = body.scrollHeight - body.scrollTop - body.clientHeight < 120;
			r.messages.forEach(render);
			if (nearBottom || isOpen) scrollDown();
			if (r.messages.some(function (m) { return m.sender === 'visitor'; })) renderQuick(false);
		}
		setBadge(isOpen ? 0 : r.unread || 0);
	}

	function send(text) {
		text = String(text || '').trim();
		if (!text || busy) return;
		busy = true;
		sendBtn.disabled = true;
		renderQuick(false);

		var temp = document.createElement('div');
		temp.className = 'oc-msg oc-visitor oc-pending';
		temp.innerHTML = '<div class="oc-bubble">' + fmt(text) + '</div>';
		body.appendChild(temp);
		input.value = '';
		autosize();
		scrollDown();
		setTimeout(function () { if (busy) typing(true); }, 250);

		var started = Date.now();
		post(C.send, { token: token, message: text, after: lastId, page: location.href.indexOf(C.base) === 0 ? location.href.slice(C.base.length) : location.pathname })
			.then(function (r) {
				// a short pause feels more natural than an instant answer
				return new Promise(function (ok) { setTimeout(function () { ok(r); }, Math.max(0, 600 - (Date.now() - started))); });
			})
			.then(function (r) { temp.remove(); typing(false); handle(r); scrollDown(); })
			.catch(function (err) {
				typing(false);
				temp.classList.remove('oc-pending');
				temp.classList.add('oc-failed');
				temp.insertAdjacentHTML('beforeend', '<span class="oc-time">' + esc(err.message) + '</span>');
				input.value = text;
			})
			.then(function () { busy = false; sendBtn.disabled = false; if (isOpen) input.focus(); schedule(); });
	}

	function poll() {
		if (!token || polling || document.hidden) return schedule();
		polling = true;
		post(C.poll, { token: token, after: lastId, open: isOpen ? 1 : 0 })
			.then(function (r) {
				if (!r.token) { // conversation was deleted by the team: start fresh
					token = null;
					try { localStorage.removeItem(KEY); } catch (e) {}
					return;
				}
				handle(r);
			})
			.catch(function () {})
			.then(function () { polling = false; schedule(); });
	}

	function schedule() {
		clearTimeout(pollTimer);
		if (token) pollTimer = setTimeout(poll, isOpen ? 4000 : 20000);
	}

	/* ---------- open / close ---------- */
	function openChat() {
		isOpen = true;
		panel.hidden = false;
		root.classList.add('oc-open');
		launcher.setAttribute('aria-expanded', 'true');
		launcher.setAttribute('aria-label', 'Close chat');
		setBadge(0);
		scrollDown();
		if (window.matchMedia('(min-width: 768px)').matches) input.focus();
		if (token) poll();
	}
	function closeChat() {
		isOpen = false;
		root.classList.remove('oc-open');
		launcher.setAttribute('aria-expanded', 'false');
		launcher.setAttribute('aria-label', 'Chat with us');
		setTimeout(function () { if (!isOpen) panel.hidden = true; }, 200);
		schedule();
	}

	launcher.addEventListener('click', function () { isOpen ? closeChat() : openChat(); });
	root.querySelector('.oc-close').addEventListener('click', closeChat);
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && isOpen) closeChat(); });

	form.addEventListener('submit', function (e) { e.preventDefault(); send(input.value); });
	input.addEventListener('keydown', function (e) {
		if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(input.value); }
	});
	function autosize() {
		input.style.height = 'auto';
		input.style.height = Math.min(input.scrollHeight + 2, 110) + 'px';
		input.style.overflowY = input.scrollHeight > 110 ? 'auto' : 'hidden';
	}
	input.addEventListener('input', autosize);
	document.addEventListener('visibilitychange', function () { if (!document.hidden && token) poll(); });

	/* ---------- start ---------- */
	var greet = document.createElement('div');
	greet.className = 'oc-msg oc-bot oc-local';
	greet.innerHTML = '<div class="oc-bubble">' + fmt(C.welcome) + '</div>';
	body.appendChild(greet);
	renderQuick(true);
	if (token) poll();
})();
