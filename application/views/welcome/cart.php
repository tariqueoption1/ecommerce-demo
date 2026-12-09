<?php
$subtotal = 0;
foreach ($cartItems as $item) { $subtotal += $item['qty'] * $item['price']; }
$stock = array();
if ($cartItems)
{
	$ids = array_map(function ($i) { return (int) $i['id']; }, array_values($cartItems));
	foreach ($this->db->select('id, pdt_stk')->where_in('id', $ids)->get('products')->result() as $row) $stock[$row->id] = (int) $row->pdt_stk;
}
?>
<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb"><a href="<?= base_url() ?>">Home</a><span class="delimiter"><i class="fa fa-angle-right"></i></span>Cart</nav>

		<div id="primary" class="content-area">
			<main id="main" class="site-main">
				<article class="page type-page status-publish hentry">
					<header class="entry-header"><h1 itemprop="name" class="entry-title">Cart</h1></header>

					<?php if (empty($cartItems)): ?>
						<div class="cart-empty-box">
							<i class="ec ec-shopping-bag"></i>
							<h3>Your cart is empty</h3>
							<p>Looks like you haven't added anything yet.</p>
							<a href="<?= base_url('welcome/shop') ?>" class="button">Start shopping</a>
						</div>
					<?php else: ?>

					<form method="post" action="<?= base_url('welcome/order') ?>">
						<table class="shop_table shop_table_responsive cart">
							<thead>
								<tr>
									<th class="product-remove">&nbsp;</th>
									<th class="product-thumbnail">&nbsp;</th>
									<th class="product-name">Product</th>
									<th class="product-price">Price</th>
									<th class="product-quantity">Quantity</th>
									<th class="product-subtotal">Total</th>
								</tr>
							</thead>
							<tbody>
							<?php foreach ($cartItems as $item):
								$max = isset($stock[$item['id']]) ? max(1, $stock[$item['id']]) : 30; ?>
								<tr class="cart_item">
									<td class="product-remove">
										<a class="remove" href="<?= base_url('welcome/removeCartItem/'.$item['rowid']) ?>" title="Remove this item" onclick="return confirm('Remove this item from your cart?')">×</a>
										<input type="hidden" name="rowid[]" value="<?= e($item['rowid']) ?>">
									</td>
									<td class="product-thumbnail">
										<a href="<?= base_url('welcome/single_product/'.(int) $item['id']) ?>"><img src="<?= product_image_url($item['image']) ?>" alt=""></a>
									</td>
									<td data-title="Product" class="product-name">
										<a href="<?= base_url('welcome/single_product/'.(int) $item['id']) ?>"><?= e($item['name']) ?></a>
									</td>
									<td data-title="Price" class="product-price">
										<span class="amount" data-price="<?= (float) $item['price'] ?>"><?= money($item['price']) ?></span>
									</td>
									<td data-title="Quantity" class="product-quantity">
										<div class="qty-stepper">
											<button type="button" class="qty-step" data-step="-1" aria-label="Decrease">−</button>
											<input type="number" class="input-text qty text" name="pdt_qty[]" value="<?= (int) $item['qty'] ?>" min="1" max="<?= $max ?>" step="1" required aria-label="Quantity">
											<button type="button" class="qty-step" data-step="1" aria-label="Increase">+</button>
										</div>
									</td>
									<td data-title="Total" class="product-subtotal">
										<span class="amount line-total"><?= money($item['qty'] * $item['price']) ?></span>
									</td>
								</tr>
							<?php endforeach; ?>
								<tr>
									<td class="actions" colspan="6">
										<a href="<?= base_url('welcome/shop') ?>" class="button">Continue Shopping</a>
										<button type="submit" name="update_cart" value="1" class="button">Update cart</button>
									</td>
								</tr>
							</tbody>
						</table>

						<div class="cart-collaterals">
							<div class="cart_totals">
								<h2>Cart Totals</h2>
								<table class="shop_table shop_table_responsive">
									<tbody>
										<tr class="cart-subtotal">
											<th>Subtotal</th>
											<td data-title="Subtotal"><span class="amount js-subtotal"><?= money($subtotal) ?></span></td>
										</tr>
										<tr class="shipping">
											<th>Shipping</th>
											<td data-title="Shipping">Flat rate: <span class="amount"><?= money($shipping) ?></span></td>
										</tr>
										<tr class="order-total">
											<th>Total</th>
											<td data-title="Total"><strong><span class="amount js-grand-total"><?= money($subtotal + $shipping) ?></span></strong></td>
										</tr>
									</tbody>
								</table>
								<div class="cart-checkout-wrap">
									<button type="submit" name="checkout" value="1" class="button alt cart-checkout-btn">Proceed to Checkout &rarr;</button>
								</div>
							</div>
						</div>
					</form>
					<?php endif; ?>
				</article>
			</main>
		</div>
	</div>
</div>

<script>
jQuery(function ($) {
	var shipping = <?= json_encode((float) $shipping) ?>;
	function fmt(n) { return (window.STORE.currency || '₹') + Number(n).toLocaleString('en-IN', { maximumFractionDigits: 2 }); }
	function recalc() {
		var sub = 0;
		$('tr.cart_item').each(function () {
			var price = parseFloat($(this).find('.product-price .amount').data('price')) || 0;
			var qty = Math.max(1, parseInt($(this).find('input.qty').val(), 10) || 1);
			$(this).find('.line-total').text(fmt(price * qty));
			sub += price * qty;
		});
		$('.js-subtotal').text(fmt(sub));
		$('.js-grand-total').text(fmt(sub + shipping));
	}
	$(document).on('change input', 'tr.cart_item input.qty', recalc);
});
</script>
