<?php
$subtotal = 0;
foreach ($orders as $item) { $subtotal += $item['qty'] * $item['price']; }
$posted = $this->input->method() === 'post';
$v = function ($field) use ($posted, $prefill) {
	if ($posted) return e($this->input->post($field));
	return isset($prefill[$field]) ? e($prefill[$field]) : '';
};
$method = $posted ? $this->input->post('payment_method') : 'cod';
$payment_help = array(
	'cod'    => 'Pay with cash when your order is delivered.',
	'bank'   => 'Transfer the total to our bank account using your Order ID as the reference. Your order ships once the payment clears.',
	'cheque' => 'Send a cheque to our store address. Your order ships once the cheque clears.',
);
$errors = function_exists('validation_errors') ? validation_errors() : '';
?>
<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb"><a href="<?= base_url() ?>">Home</a><span class="delimiter"><i class="fa fa-angle-right"></i></span><a href="<?= base_url('welcome/cart') ?>">Cart</a><span class="delimiter"><i class="fa fa-angle-right"></i></span>Checkout</nav>

		<div id="primary" class="content-area">
			<main id="main" class="site-main">
				<article class="page type-page status-publish hentry">
					<header class="entry-header"><h1 itemprop="name" class="entry-title">Checkout</h1></header>

					<?php if ( ! $this->session->userdata('id')): ?>
						<div class="store-alert store-alert-info">Returning customer? <a href="<?= base_url('welcome/signIn') ?>">Sign in</a> to fill in your details automatically.</div>
					<?php endif; ?>
					<?php if ($errors || ! empty($checkout_error)): ?>
						<div class="store-alert store-alert-danger">
							<strong>Please fix the following:</strong>
							<ul class="form-errors"><?= $errors ?><?= ! empty($checkout_error) ? '<li>'.e($checkout_error).'</li>' : '' ?></ul>
						</div>
					<?php endif; ?>

					<form action="<?= base_url('welcome/checkout') ?>" class="checkout woocommerce-checkout" method="post" name="checkout" novalidate>
						<div id="customer_details" class="col2-set">
							<div class="col-1">
								<div class="woocommerce-billing-fields">
									<h3>Billing &amp; Shipping Details</h3>

									<p class="form-row form-row-first validate-required"><label for="billing_first_name">First Name <abbr class="required" title="required">*</abbr></label><input type="text" value="<?= $v('billing_first_name') ?>" id="billing_first_name" name="billing_first_name" class="input-text" required autocomplete="given-name"></p>
									<p class="form-row form-row-last validate-required"><label for="billing_last_name">Last Name <abbr class="required" title="required">*</abbr></label><input type="text" value="<?= $v('billing_last_name') ?>" id="billing_last_name" name="billing_last_name" class="input-text" required autocomplete="family-name"></p>
									<div class="clear"></div>

									<p class="form-row form-row-first validate-required validate-email"><label for="billing_email">Email Address <abbr class="required" title="required">*</abbr></label><input type="email" value="<?= $v('billing_email') ?>" id="billing_email" name="billing_email" class="input-text" required autocomplete="email"></p>
									<p class="form-row form-row-last validate-required validate-phone"><label for="billing_phone">Phone <abbr class="required" title="required">*</abbr></label><input type="tel" value="<?= $v('billing_phone') ?>" id="billing_phone" name="billing_phone" class="input-text" required autocomplete="tel"></p>
									<div class="clear"></div>

									<p class="form-row form-row-wide address-field validate-required"><label for="billing_address_1">Address <abbr class="required" title="required">*</abbr></label><input type="text" value="<?= $v('billing_address_1') ?>" placeholder="House number and street name" id="billing_address_1" name="billing_address_1" class="input-text" required autocomplete="address-line1"></p>
									<p class="form-row form-row-wide address-field"><input type="text" value="<?= $v('billing_address_2') ?>" placeholder="Apartment, suite, unit etc. (optional)" id="billing_address_2" name="billing_address_2" class="input-text" autocomplete="address-line2"></p>
									<p class="form-row form-row-wide address-field validate-required"><label for="billing_city">Town / City <abbr class="required" title="required">*</abbr></label><input type="text" value="<?= $v('billing_city') ?>" id="billing_city" name="billing_city" class="input-text" required autocomplete="address-level2"></p>
									<p class="form-row form-row-first validate-required"><label for="billing_state">State <abbr class="required" title="required">*</abbr></label><input type="text" value="<?= $v('billing_state') ?>" id="billing_state" name="billing_state" class="input-text" required autocomplete="address-level1"></p>
									<p class="form-row form-row-last validate-required"><label for="billing_postcode">PIN Code <abbr class="required" title="required">*</abbr></label><input type="text" value="<?= $v('billing_postcode') ?>" id="billing_postcode" name="billing_postcode" class="input-text" required autocomplete="postal-code"></p>
									<div class="clear"></div>
								</div>
							</div>

							<div class="col-2">
								<h3>Additional Information</h3>
								<p class="form-row notes"><label for="order_comments">Order Notes</label><textarea rows="4" placeholder="Notes about your order, e.g. special notes for delivery." id="order_comments" class="input-text" name="note" maxlength="255"><?= $v('note') ?></textarea></p>
							</div>
						</div>

						<h3 id="order_review_heading">Your order</h3>
						<div class="woocommerce-checkout-review-order" id="order_review">
							<table class="shop_table woocommerce-checkout-review-order-table">
								<thead><tr><th class="product-name">Product</th><th class="product-total">Total</th></tr></thead>
								<tbody>
								<?php foreach ($orders as $item): ?>
									<tr class="cart_item">
										<td class="product-name"><?= e($item['name']) ?>&nbsp;<strong class="product-quantity">× <?= (int) $item['qty'] ?></strong></td>
										<td class="product-total"><span class="amount"><?= money($item['qty'] * $item['price']) ?></span></td>
									</tr>
								<?php endforeach; ?>
								</tbody>
								<tfoot>
									<tr class="cart-subtotal"><th>Subtotal</th><td><span class="amount"><?= money($subtotal) ?></span></td></tr>
									<tr class="shipping"><th>Shipping</th><td>Flat rate: <span class="amount"><?= money($shipping) ?></span></td></tr>
									<tr class="order-total"><th>Total</th><td><strong><span class="amount"><?= money($subtotal + $shipping) ?></span></strong></td></tr>
								</tfoot>
							</table>

							<div class="woocommerce-checkout-payment" id="payment">
								<h3>Payment method</h3>
								<?php foreach ($payment_methods as $key => $label): ?>
									<label class="payment-option">
										<input type="radio" name="payment_method" value="<?= e($key) ?>" <?= $method === $key ? 'checked' : '' ?> required>
										<strong><?= e($label) ?></strong>
										<span class="desc"><?= e($payment_help[$key]) ?></span>
									</label>
								<?php endforeach; ?>
								<div class="form-row place-order">
									<button type="submit" class="button alt" id="place_order">Place order &mdash; <?= money($subtotal + $shipping) ?></button>
								</div>
							</div>
						</div>
					</form>
				</article>
			</main>
		</div>
	</div>
</div>
<script>
jQuery(function ($) {
	$('form.checkout').on('submit', function () {
		var form = this;
		if (form.checkValidity && !form.checkValidity()) { form.reportValidity(); return false; }
		$('#place_order').prop('disabled', true).text('Placing order…');
	});
});
</script>
