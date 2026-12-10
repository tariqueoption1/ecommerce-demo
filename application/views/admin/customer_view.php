<?php
$c         = $customer;
$pay_pill  = array('succeeded' => 'pill-green', 'pending' => 'pill-amber', 'failed' => 'pill-red', 'refunded' => 'pill-gray');
$ship_pill = array('delivered' => 'pill-green', 'shipped' => 'pill-blue', 'processing' => 'pill-amber', 'cancelled' => 'pill-red');
$avg       = $c->orders ? $c->spent / $c->orders : 0;
?>
<p><a href="<?= site_url('admin/customers') ?>" class="text-muted-sm"><i class="fa fa-arrow-left"></i> All customers</a></p>

<div class="row">
	<div class="col-lg-4">
		<div class="adm-card">
			<div class="profile-card">
				<span class="profile-pic adm-avatar-initial"><?= e(strtoupper(mb_substr($c->name, 0, 1))) ?></span>
				<h4><?= e($c->name) ?></h4>
				<div>
					<?php if ($c->user): ?>
						<span class="pill pill-blue">Registered</span>
						<?= $c->is_active ? '<span class="pill pill-green">Active</span>' : '<span class="pill pill-red">Disabled</span>' ?>
					<?php else: ?>
						<span class="pill pill-gray">Guest checkout</span>
					<?php endif; ?>
				</div>

				<ul class="profile-meta">
					<li><span>E-mail</span><span><a href="mailto:<?= e($c->email) ?>"><?= e($c->email) ?></a></span></li>
					<li><span>Phone</span><span><?= $c->phone !== '' ? '<a href="tel:'.e(preg_replace('/[^\d+]/', '', $c->phone)).'">'.e($c->phone).'</a>' : '<em class="text-muted-sm">not given</em>' ?></span></li>
					<li><span>City</span><span><?= $c->city !== '' ? e($c->city) : '&ndash;' ?></span></li>
					<li><span><?= $c->user ? 'Account created' : 'First seen' ?></span><span><?= $c->joined_at ? e(date('d M Y', strtotime($c->joined_at))) : '&ndash;' ?></span></li>
					<li><span>Last order</span><span><?= $c->last_order_at ? e(date('d M Y, H:i', strtotime($c->last_order_at))) : '&ndash;' ?></span></li>
				</ul>

				<?php if ($c->user): ?>
					<form method="post" action="<?= site_url('admin/customer_toggle/'.$c->user->id) ?>" style="margin-top:16px"
					      data-confirm="<?= $c->is_active ? 'Deactivate this account? The customer will not be able to sign in.' : 'Reactivate this account?' ?>">
						<?= csrf_field() ?>
						<?php if ($c->is_active): ?>
							<button type="submit" class="btn btn-default btn-block"><i class="fa fa-ban"></i> Deactivate account</button>
						<?php else: ?>
							<button type="submit" class="btn btn-accent btn-block"><i class="fa fa-check"></i> Reactivate account</button>
						<?php endif; ?>
					</form>
				<?php endif; ?>
			</div>
		</div>

		<div class="adm-card">
			<div class="adm-card-head"><h3><i class="fa fa-map-marker"></i> Addresses</h3></div>
			<?php if (empty($c->addresses)): ?>
				<div class="empty"><i class="fa fa-map-o"></i>No address yet. It is saved when the customer checks out.</div>
			<?php else: ?>
				<div class="adm-card-body">
					<?php foreach ($c->addresses as $i => $a): ?>
						<address class="cust-address">
							<strong><?= e(trim($a->first_name.' '.$a->last_name)) ?></strong><?= $i === 0 ? ' <span class="pill pill-green">Latest</span>' : '' ?><br>
							<?= e($a->addressline1) ?><br>
							<?php if ((string) $a->addressline2 !== ''): ?><?= e($a->addressline2) ?><br><?php endif; ?>
							<?= e($a->city) ?>, <?= e($a->state) ?> <?= e($a->zipcode) ?><br>
							<span class="text-muted-sm"><i class="fa fa-phone"></i> <?= e($a->phone) ?></span>
						</address>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="col-lg-8">
		<div class="adm-stats">
			<div class="adm-stat">
				<div class="ic ic-blue"><i class="fa fa-shopping-bag"></i></div>
				<div><div class="num"><?= (int) $c->orders ?></div><div class="lbl">Orders</div></div>
			</div>
			<div class="adm-stat">
				<div class="ic ic-green"><i class="fa fa-inr"></i></div>
				<div><div class="num"><?= money($c->spent) ?></div><div class="lbl">Order value</div></div>
			</div>
			<div class="adm-stat">
				<div class="ic ic-purple"><i class="fa fa-line-chart"></i></div>
				<div><div class="num"><?= money($avg) ?></div><div class="lbl">Average order</div></div>
			</div>
		</div>

		<div class="adm-card">
			<div class="adm-card-head"><h3>Order history</h3></div>
			<?php if (empty($c->orders_list)): ?>
				<div class="empty"><i class="fa fa-inbox"></i>No orders yet.</div>
			<?php else: ?>
			<div class="table-responsive">
				<table class="table table-hover">
					<thead><tr><th>Order ID</th><th>Date</th><th class="text-center">Items</th><th class="text-right">Total</th><th>Payment</th><th>Shipment</th><th></th></tr></thead>
					<tbody>
					<?php foreach ($c->orders_list as $o):
						$ship  = $o->shipment_status ?: 'processing';
						$count = array_sum(array_map('intval', explode(',', (string) $o->qty))); ?>
						<tr>
							<td><a href="<?= site_url('admin/order/'.$o->id) ?>"><strong><?= e($o->order_id) ?></strong></a></td>
							<td class="text-muted-sm" style="white-space:nowrap"><?= e(date('d M Y, H:i', strtotime($o->created_at))) ?></td>
							<td class="text-center"><?= (int) $count ?></td>
							<td class="text-right"><strong><?= money($o->amount_payable) ?></strong></td>
							<td><span class="pill <?= isset($pay_pill[$o->payment_status]) ? $pay_pill[$o->payment_status] : 'pill-gray' ?>"><?= e($o->payment_status) ?></span>
								<span class="text-muted-sm"><?= e(strtoupper($o->payment_mode)) ?></span></td>
							<td><span class="pill <?= isset($ship_pill[$ship]) ? $ship_pill[$ship] : 'pill-gray' ?>"><?= e($ship) ?></span></td>
							<td class="text-right"><a href="<?= site_url('admin/order/'.$o->id) ?>" class="btn btn-default btn-xs">View</a></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php endif; ?>
		</div>

		<?php if ($c->user): ?>
		<div class="adm-card">
			<div class="adm-card-head"><h3><i class="fa fa-heart-o"></i> Wishlist <span class="text-muted-sm">(<?= count($c->wishlist) ?>)</span></h3></div>
			<?php if (empty($c->wishlist)): ?>
				<div class="empty"><i class="fa fa-heart-o"></i>Nothing in the wishlist.</div>
			<?php else: ?>
				<table class="table">
					<tbody>
					<?php foreach ($c->wishlist as $w): ?>
						<tr>
							<td style="width:56px"><img class="thumb" src="<?= product_image_url($w->pdt_image) ?>" alt=""></td>
							<td><a href="<?= site_url('admin/product_form/'.(int) $w->pdt_id) ?>"><?= e($w->pdt_name) ?></a></td>
							<td class="text-right"><?= money($w->pdt_cost) ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
		<?php endif; ?>
	</div>
</div>
