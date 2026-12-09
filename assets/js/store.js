/* Storefront interactions: cart, wishlist, compare, toasts. */
(function ($) {
	'use strict';

	var BASE = (window.STORE && window.STORE.baseUrl) || '/';

	/* ---------- toast notifications ---------- */
	function toast(message, type) {
		var $wrap = $('#store-toasts');
		if (!$wrap.length) { $wrap = $('<div id="store-toasts" aria-live="polite"></div>').appendTo('body'); }
		var $t = $('<div class="store-toast"></div>').addClass('store-toast-' + (type || 'success')).text(message);
		$wrap.append($t);
		setTimeout(function () { $t.addClass('show'); }, 10);
		setTimeout(function () { $t.removeClass('show'); setTimeout(function () { $t.remove(); }, 300); }, 3200);
	}
	window.storeToast = toast;

	function productId($el, key) {
		return $el.data(key) || $el.data('productid') || $el.data('productidwish') || $el.data('productidcompare');
	}

	function post(url, data, $btn) {
		if ($btn) { $btn.addClass('is-loading').attr('aria-busy', 'true'); }
		return $.ajax({ url: BASE + url, type: 'POST', data: data, dataType: 'json' })
			.always(function () { if ($btn) { $btn.removeClass('is-loading').removeAttr('aria-busy'); } })
			.fail(function () { toast('Something went wrong. Please try again.', 'error'); });
	}

	function handle(res, reloadOnSuccess) {
		if (res && res.login) { window.location.href = res.login; return; }
		if (!res) { return; }
		toast(res.message || (res.ok ? 'Done' : 'Something went wrong'), res.ok ? 'success' : 'error');
		if (res.ok && reloadOnSuccess) { setTimeout(function () { window.location.reload(); }, 900); }
	}

	/* ---------- add to cart (listing cards, compare page, single product) ---------- */
	$(document).on('click', '.add_to_cart_button, .single_add_to_cart_button', function (e) {
		e.preventDefault();
		var $btn = $(this);
		if ($btn.hasClass('is-loading')) { return; }
		var qty = 1;
		var $qty = $btn.closest('form, .product-actions').find('input.qty');
		if ($qty.length) { qty = Math.max(1, parseInt($qty.val(), 10) || 1); }
		post('welcome/addToCart', { product_id: productId($btn, 'productid'), quantity: qty }, $btn)
			.done(function (res) { handle(res, true); });
	});

	/* ---------- wishlist ---------- */
	$(document).on('click', '.add_to_wishlist', function (e) {
		e.preventDefault();
		var $btn = $(this);
		post('welcome/addWishlist', { product_id: productId($btn, 'productidwish') }, $btn)
			.done(function (res) { handle(res, true); });
	});

	/* ---------- compare ---------- */
	$(document).on('click', '.add_to_compare', function (e) {
		e.preventDefault();
		var $btn = $(this);
		post('welcome/compare', { product_id: productId($btn, 'productidcompare') }, $btn)
			.done(function (res) { handle(res, true); });
	});

	/* ---------- mini cart: remove item ---------- */
	$(document).on('click', '.remove_pdt', function (e) {
		e.preventDefault();
		var $a = $(this);
		$.ajax({ url: BASE + 'welcome/removeCartItem/' + encodeURIComponent($a.data('id')), type: 'GET', dataType: 'json',
			headers: { 'X-Requested-With': 'XMLHttpRequest' } })
			.done(function (res) {
				$a.closest('li').remove();
				$('.js-cart-count').text(res.cart_count || '');
				$('.js-cart-total').text((window.STORE.currency || '₹') + Number(res.cart_total || 0).toLocaleString('en-IN'));
				if (!res.cart_count) { $('.mini-cart-empty').show(); }
				toast('Item removed from cart.');
			});
	});

	/* ---------- quantity steppers (cart + product page) ---------- */
	$(document).on('click', '.qty-step', function (e) {
		e.preventDefault();
		var $input = $(this).siblings('input.qty');
		var min = parseInt($input.attr('min'), 10) || 0;
		var max = parseInt($input.attr('max'), 10) || 999;
		var val = (parseInt($input.val(), 10) || 0) + ($(this).data('step') === -1 ? -1 : 1);
		$input.val(Math.min(max, Math.max(min, val))).trigger('change');
	});

	/* ---------- broken image fallback (error events don't bubble, so use capture) ---------- */
	document.addEventListener('error', function (ev) {
		var img = ev.target;
		if (img.tagName !== 'IMG' || img.dataset.fallbackDone) { return; }
		img.dataset.fallbackDone = '1';
		img.src = BASE + 'assets/images/blank.gif';
		img.classList.add('img-missing');
	}, true);
})(jQuery);
