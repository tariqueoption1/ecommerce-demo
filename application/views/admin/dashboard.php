<?php
$pay_pill  = array('succeeded' => 'pill-green', 'pending' => 'pill-amber', 'failed' => 'pill-red', 'refunded' => 'pill-gray');
$ship_pill = array('delivered' => 'pill-green', 'shipped' => 'pill-blue', 'processing' => 'pill-amber', 'cancelled' => 'pill-red');
?>
<div class="adm-stats">
	<a class="adm-stat" href="<?= site_url('admin/orders') ?>">
		<div class="ic ic-green"><i class="fa fa-inr"></i></div>
		<div><div class="num"><?= money($stats['revenue']) ?></div><div class="lbl">Total order value</div></div>
	</a>
	<a class="adm-stat" href="<?= site_url('admin/orders') ?>">
		<div class="ic ic-blue"><i class="fa fa-shopping-bag"></i></div>
		<div><div class="num"><?= (int) $stats['orders'] ?></div><div class="lbl">Orders</div></div>
	</a>
	<a class="adm-stat" href="<?= site_url('admin/orders') ?>">
		<div class="ic ic-amber"><i class="fa fa-clock-o"></i></div>
		<div><div class="num"><?= (int) $stats['pending'] ?></div><div class="lbl">Payment pending</div></div>
	</a>
	<a class="adm-stat" href="<?= site_url('admin/upload_products') ?>">
		<div class="ic ic-purple"><i class="fa fa-mobile"></i></div>
		<div><div class="num"><?= (int) $stats['products'] ?></div><div class="lbl">Active products</div></div>
	</a>
	<a class="adm-stat" href="<?= site_url('admin/upload_brands') ?>">
		<div class="ic ic-rose"><i class="fa fa-tags"></i></div>
		<div><div class="num"><?= (int) $stats['brands'] ?></div><div class="lbl">Active brands</div></div>
	</a>
	<a class="adm-stat" href="<?= site_url('admin/customers') ?>">
		<div class="ic ic-slate"><i class="fa fa-users"></i></div>
		<div><div class="num"><?= (int) $stats['customers'] ?></div><div class="lbl">Customers <span class="text-muted-sm">(<?= (int) $stats['registered'] ?> registered)</span></div></div>
	</a>
</div>

<div class="row">
	<div class="col-lg-8">
		<div class="adm-card">
			<div class="adm-card-head">
				<h3>Recent orders</h3>
				<a href="<?= site_url('admin/orders') ?>" class="btn btn-default btn-sm">View all</a>
			</div>
			<?php if (empty($recent_orders)): ?>
				<div class="empty"><i class="fa fa-inbox"></i>No orders yet.</div>
			<?php else: ?>
			<div class="table-responsive">
				<table class="table table-hover">
					<thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Payment</th><th>Shipment</th><th>Date</th></tr></thead>
					<tbody>
					<?php foreach ($recent_orders as $o): $ship = $o->shipment_status ?: 'processing'; ?>
						<tr>
							<td><a href="<?= site_url('admin/order/'.$o->id) ?>"><?= e($o->order_id) ?></a></td>
							<td><?= e($o->email) ?></td>
							<td><?= money($o->amount_payable) ?></td>
							<td><span class="pill <?= isset($pay_pill[$o->payment_status]) ? $pay_pill[$o->payment_status] : 'pill-gray' ?>"><?= e($o->payment_status) ?></span> <span class="text-muted-sm"><?= e(strtoupper($o->payment_mode)) ?></span></td>
							<td><span class="pill <?= isset($ship_pill[$ship]) ? $ship_pill[$ship] : 'pill-gray' ?>"><?= e($ship) ?></span></td>
							<td class="text-muted-sm"><?= e(date('d M Y', strtotime($o->created_at))) ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php endif; ?>
		</div>

		<div class="adm-card">
			<div class="adm-card-head">
				<h3>Recent customers</h3>
				<a href="<?= site_url('admin/customers') ?>" class="btn btn-default btn-sm">View all</a>
			</div>
			<?php if (empty($recent_customers)): ?>
				<div class="empty"><i class="fa fa-users"></i>No customers yet.</div>
			<?php else: ?>
			<div class="table-responsive">
				<table class="table table-hover">
					<thead><tr><th>Customer</th><th>Phone</th><th>Type</th><th class="text-center">Orders</th><th class="text-right">Order value</th><th>Last active</th></tr></thead>
					<tbody>
					<?php foreach ($recent_customers as $c): ?>
						<tr>
							<td>
								<div class="cust-cell">
									<span class="chat-avatar"><?= e(strtoupper(mb_substr($c->name, 0, 1))) ?></span>
									<div>
										<a href="<?= site_url('admin/customer/'.$c->key) ?>"><strong><?= e($c->name) ?></strong></a>
										<div class="text-muted-sm"><?= e($c->email) ?></div>
									</div>
								</div>
							</td>
							<td style="white-space:nowrap"><?= $c->phone !== '' ? e($c->phone) : '<span class="text-muted-sm">&ndash;</span>' ?></td>
							<td><?= $c->user ? '<span class="pill pill-blue">Registered</span>' : '<span class="pill pill-gray">Guest</span>' ?></td>
							<td class="text-center"><?= (int) $c->orders ?></td>
							<td class="text-right"><?= money($c->spent) ?></td>
							<td class="text-muted-sm" style="white-space:nowrap"><?= $c->last_seen_at ? e(date('d M Y', strtotime($c->last_seen_at))) : '&ndash;' ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="col-lg-4">
		<div class="adm-card">
			<div class="adm-card-head"><h3>Low stock <span class="text-muted-sm">(&le; <?= (int) $low_stock_at ?>)</span></h3></div>
			<?php if (empty($low_stock)): ?>
				<div class="empty"><i class="fa fa-check-circle"></i>All products are well stocked.</div>
			<?php else: ?>
				<table class="table">
					<tbody>
					<?php foreach ($low_stock as $p): ?>
						<tr>
							<td style="width:56px"><img class="thumb" src="<?= product_image_url($p->pdt_image) ?>" alt=""></td>
							<td><a href="<?= site_url('admin/product_form/'.$p->id) ?>"><?= e($p->pdt_name) ?></a></td>
							<td class="text-right"><span class="pill <?= $p->pdt_stk ? 'pill-amber' : 'pill-red' ?>"><?= (int) $p->pdt_stk ?> left</span></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>

		<div class="adm-card">
			<div class="adm-card-head"><h3>Quick actions</h3></div>
			<div class="adm-card-body">
				<a href="<?= site_url('admin/product_form') ?>" class="btn btn-accent btn-block"><i class="fa fa-plus"></i> Add product</a>
				<a href="<?= site_url('admin/upload_brands') ?>" class="btn btn-default btn-block"><i class="fa fa-tags"></i> Manage brands</a>
				<a href="<?= site_url('admin/multi_images') ?>" class="btn btn-default btn-block"><i class="fa fa-picture-o"></i> Upload product images</a>
			</div>
		</div>
	</div>
</div>
