<?php
$pay_pill  = array('succeeded' => 'pill-green', 'pending' => 'pill-amber', 'failed' => 'pill-red', 'refunded' => 'pill-gray');
$ship_pill = array('delivered' => 'pill-green', 'shipped' => 'pill-blue', 'processing' => 'pill-amber', 'cancelled' => 'pill-red');
?>
<div class="adm-card">
	<div class="adm-card-head">
		<h3><?= count($orders) ?> orders</h3>
		<input type="search" class="form-control input-sm" style="max-width:260px" placeholder="Search order ID, email, phone..." data-filter="#orders-table">
	</div>
	<?php if (empty($orders)): ?>
		<div class="empty"><i class="fa fa-inbox"></i>No orders yet.</div>
	<?php else: ?>
	<div class="table-responsive">
		<table class="table table-hover" id="orders-table">
			<thead><tr><th>Order ID</th><th>Date</th><th>Customer</th><th class="text-center">Items</th><th class="text-right">Total</th><th>Payment</th><th>Shipment</th><th></th></tr></thead>
			<tbody>
			<?php foreach ($orders as $o):
				$ship  = $o->shipment_status ?: 'processing';
				$count = array_sum(array_map('intval', explode(',', (string) $o->qty))); ?>
				<tr>
					<td><a href="<?= site_url('admin/order/'.$o->id) ?>"><strong><?= e($o->order_id) ?></strong></a></td>
					<td class="text-muted-sm" style="white-space:nowrap"><?= e(date('d M Y, H:i', strtotime($o->created_at))) ?></td>
					<td><?= e($o->email) ?><div class="text-muted-sm"><?= e($o->phone) ?></div></td>
					<td class="text-center"><?= (int) $count ?></td>
					<td class="text-right"><strong><?= money($o->amount_payable) ?></strong></td>
					<td><span class="pill <?= isset($pay_pill[$o->payment_status]) ? $pay_pill[$o->payment_status] : 'pill-gray' ?>"><?= e($o->payment_status) ?></span>
						<div class="text-muted-sm"><?= e(strtoupper($o->payment_mode)) ?></div></td>
					<td><span class="pill <?= isset($ship_pill[$ship]) ? $ship_pill[$ship] : 'pill-gray' ?>"><?= e($ship) ?></span></td>
					<td class="text-right"><a href="<?= site_url('admin/order/'.$o->id) ?>" class="btn btn-default btn-xs">View</a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php endif; ?>
</div>
