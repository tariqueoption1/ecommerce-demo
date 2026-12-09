<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb">
			<a href="<?= base_url() ?>">Home</a>
			<span class="delimiter"><i class="fa fa-angle-right"></i></span>Track your Order
		</nav>
		<div id="primary" class="content-area">
			<main id="main" class="site-main">

			<?php if (empty($orders)): ?>
				<article class="page type-page status-publish hentry">
					<header class="entry-header"><h1 class="entry-title" itemprop="name">Track your Order</h1></header>
					<div class="entry-content">
						<?php if ( ! empty($searched)): ?>
							<div class="store-alert store-alert-danger">We couldn't find an order with ID "<?= e($searched_id) ?>". Please check the ID and try again.</div>
						<?php endif; ?>
						<form action="<?= base_url('welcome/track_order') ?>" method="get" class="track_order">
							<p>Enter your Order ID below to see its status. You'll find it on your order confirmation page and email.</p>
							<p class="form-row form-row-first">
								<label for="orderid">Order ID</label>
								<input class="input-text" type="text" name="orderid" id="orderid" value="<?= e(isset($searched_id) ? $searched_id : '') ?>" placeholder="e.g. OM2612091530A1B2C3" required>
							</p>
							<div class="clear"></div>
							<p class="form-row"><button type="submit" class="button">Track</button></p>
						</form>
					</div>
				</article>
			<?php else:
				$o       = $orders;
				$ship    = $o->shipment_status ?: 'processing';
				$paid    = $o->payment_status === 'succeeded';
				$steps   = array('placed' => 'Order placed', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered');
				$reached = array('placed' => TRUE, 'processing' => TRUE,
				                 'shipped' => in_array($ship, array('shipped', 'delivered'), TRUE),
				                 'delivered' => $ship === 'delivered');
				$items_total = 0; foreach ($items as $it) $items_total += $it->subtotal;
			?>
				<article class="page type-page status-publish hentry">
					<?php if ( ! empty($just_placed)): ?>
						<div class="order-success">
							<i class="fa fa-check-circle"></i>
							<h2>Thank you<?= $customers ? ', '.e($customers->first_name) : '' ?>! Your order has been placed.</h2>
							<p>Please keep your Order ID <strong><?= e($o->order_id) ?></strong> to track your order.</p>
						</div>
					<?php else: ?>
						<header class="entry-header"><h1 class="entry-title">Order <?= e($o->order_id) ?></h1></header>
					<?php endif; ?>

					<?php if ($ship === 'cancelled'): ?>
						<div class="store-alert store-alert-danger">This order has been cancelled. Please contact us if you have any questions.</div>
					<?php else: ?>
						<div class="order-status-steps">
							<?php foreach ($steps as $key => $label): ?>
								<div class="step <?= $reached[$key] ? 'done' : '' ?>">
									<span class="dot"><i class="fa fa-check"></i></span><br><?= $label ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div class="row">
						<div class="col-md-8">
							<table class="shop_table">
								<thead><tr><th>Product</th><th class="text-center">Qty</th><th class="text-right">Total</th></tr></thead>
								<tbody>
								<?php foreach ($items as $it): ?>
									<tr>
										<td><a href="<?= base_url('welcome/single_product/'.$it->id) ?>"><?= e($it->name) ?></a></td>
										<td class="text-center"><?= (int) $it->qty ?></td>
										<td class="text-right"><?= money($it->subtotal) ?></td>
									</tr>
								<?php endforeach; ?>
								</tbody>
								<tfoot>
									<tr><th colspan="2" class="text-right">Subtotal</th><td class="text-right"><?= money($items_total) ?></td></tr>
									<tr><th colspan="2" class="text-right">Shipping</th><td class="text-right"><?= money(max(0, to_price($o->amount_payable) - $items_total)) ?></td></tr>
									<tr><th colspan="2" class="text-right">Total</th><td class="text-right"><strong><?= money($o->amount_payable) ?></strong></td></tr>
								</tfoot>
							</table>
						</div>
						<div class="col-md-4">
							<div class="order-summary">
								<p><strong>Order date</strong><br><?= e(date('d M Y, h:i A', strtotime($o->created_at))) ?></p>
								<p><strong>Payment</strong><br><?= e($payment_label) ?> &mdash;
									<?= $paid ? '<span class="stock-badge stock-in">Paid</span>' : '<span class="stock-badge stock-low">'.e(ucfirst($o->payment_status)).'</span>' ?></p>
								<?php if ( ! $paid && $o->payment_mode === 'bank'): ?>
									<p class="text-muted">Please use <strong><?= e($o->order_id) ?></strong> as the payment reference.</p>
								<?php endif; ?>
								<?php if ($customers): ?>
									<p><strong>Shipping to</strong><br>
										<?= e($customers->first_name.' '.$customers->last_name) ?><br>
										<?= e($customers->addressline1) ?><?= $customers->addressline2 ? ', '.e($customers->addressline2) : '' ?><br>
										<?= e($customers->city) ?>, <?= e($customers->state) ?> <?= e($customers->zipcode) ?></p>
								<?php endif; ?>
								<p style="margin:0"><a href="<?= base_url('welcome/shop') ?>" class="button">Continue shopping</a></p>
							</div>
						</div>
					</div>
				</article>
			<?php endif; ?>
			</main>
		</div>
	</div>
</div>
