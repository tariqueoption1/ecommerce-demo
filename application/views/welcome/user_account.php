<?php
$errors = validation_errors();
$posted = $this->input->method() === 'post';
$val = function ($field, $stored) use ($posted) { return e($posted ? $this->input->post($field) : $stored); };
?>
<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb"><a href="<?= base_url() ?>">Home</a><span class="delimiter"><i class="fa fa-angle-right"></i></span>My Account</nav>
		<div id="primary" class="content-area">
			<main id="main" class="site-main">
				<header class="entry-header"><h1 class="entry-title">My Account</h1></header>
				<div class="row">
					<div class="col-md-5">
						<h3>Profile</h3>
						<?php if ($errors): ?>
							<div class="store-alert store-alert-danger"><ul class="form-errors"><?= $errors ?></ul></div>
						<?php endif; ?>
						<form action="<?= base_url('welcome/user_account') ?>" method="post">
							<div class="row">
								<p class="form-row col-sm-6">
									<label for="first_name">First name *</label>
									<input type="text" id="first_name" name="first_name" class="input-text" value="<?= $val('first_name', $user->first_name) ?>" required>
								</p>
								<p class="form-row col-sm-6">
									<label for="last_name">Last name *</label>
									<input type="text" id="last_name" name="last_name" class="input-text" value="<?= $val('last_name', $user->last_name) ?>" required>
								</p>
							</div>
							<p class="form-row">
								<label for="email">Email *</label>
								<input type="email" id="email" name="email" class="input-text" value="<?= $val('email', $user->email_id) ?>" required style="width:100%">
							</p>
							<p class="form-row">
								<label for="password">New password</label>
								<input type="password" id="password" name="password" class="input-text" minlength="6" autocomplete="new-password" placeholder="Leave blank to keep your current password" style="width:100%">
							</p>
							<p class="form-row"><button type="submit" class="button">Save changes</button></p>
						</form>
					</div>

					<div class="col-md-7">
						<h3>My Orders</h3>
						<?php if (empty($orders)): ?>
							<p>You haven't placed any orders with <strong><?= e($user->email_id) ?></strong> yet.</p>
							<a href="<?= base_url('welcome/shop') ?>" class="button">Start shopping</a>
						<?php else: ?>
							<table class="shop_table">
								<thead><tr><th>Order</th><th>Date</th><th>Status</th><th class="text-right">Total</th></tr></thead>
								<tbody>
								<?php foreach ($orders as $o): $ship = $o->shipment_status ?: 'processing'; ?>
									<tr>
										<td><a href="<?= base_url('welcome/track_order?orderid='.rawurlencode($o->order_id)) ?>"><?= e($o->order_id) ?></a></td>
										<td><?= e(date('d M Y', strtotime($o->created_at))) ?></td>
										<td><span class="stock-badge <?= $ship === 'delivered' ? 'stock-in' : ($ship === 'cancelled' ? 'stock-out' : 'stock-low') ?>"><?= e(ucfirst($ship)) ?></span></td>
										<td class="text-right"><?= money($o->amount_payable) ?></td>
									</tr>
								<?php endforeach; ?>
								</tbody>
							</table>
						<?php endif; ?>
					</div>
				</div>
			</main>
		</div>
	</div>
</div>
