<?php $items_total = 0; foreach ($items as $it) $items_total += $it->subtotal; ?>
<p><a href="<?= site_url('admin/orders') ?>">&larr; All orders</a></p>
<div class="row">
	<div class="col-lg-8">
		<div class="adm-card">
			<div class="adm-card-head">
				<h3>Items</h3>
				<span class="text-muted-sm">Placed <?= e(date('d M Y, H:i', strtotime($order->created_at))) ?></span>
			</div>
			<table class="table">
				<thead><tr><th></th><th>Product</th><th class="text-right">Price</th><th class="text-center">Qty</th><th class="text-right">Subtotal</th></tr></thead>
				<tbody>
				<?php foreach ($items as $it): ?>
					<tr>
						<td style="width:60px"><img class="thumb" src="<?= product_image_url($it->image) ?>" alt=""></td>
						<td><a href="<?= site_url('admin/product_form/'.$it->id) ?>"><?= e($it->name) ?></a></td>
						<td class="text-right"><?= money($it->price) ?></td>
						<td class="text-center"><?= (int) $it->qty ?></td>
						<td class="text-right"><?= money($it->subtotal) ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
				<tfoot>
					<tr><td colspan="4" class="text-right">Items</td><td class="text-right"><?= money($items_total) ?></td></tr>
					<tr><td colspan="4" class="text-right">Shipping</td><td class="text-right"><?= money(max(0, to_price($order->amount_payable) - $items_total)) ?></td></tr>
					<tr><td colspan="4" class="text-right"><strong>Total payable</strong></td><td class="text-right"><strong><?= money($order->amount_payable) ?></strong></td></tr>
				</tfoot>
			</table>
		</div>

		<?php if ($order->note): ?>
		<div class="adm-card">
			<div class="adm-card-head"><h3>Customer note</h3></div>
			<div class="adm-card-body"><?= nl2br(e($order->note)) ?></div>
		</div>
		<?php endif; ?>
	</div>

	<div class="col-lg-4">
		<div class="adm-card">
			<div class="adm-card-head"><h3>Status</h3></div>
			<div class="adm-card-body">
				<form method="post" action="<?= site_url('admin/order/'.$order->id) ?>">
					<?= csrf_field() ?>
					<div class="form-group">
						<label>Payment (<?= e(strtoupper($order->payment_mode)) ?>)</label>
						<select name="payment_status" class="form-control">
							<?php foreach ($payment_statuses as $s): ?>
								<option value="<?= $s ?>" <?= $order->payment_status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="form-group">
						<label>Shipment</label>
						<select name="shipment_status" class="form-control">
							<?php foreach ($shipment_statuses as $s): ?>
								<option value="<?= $s ?>" <?= ($order->shipment_status ?: 'processing') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<button type="submit" class="btn btn-accent btn-block"><i class="fa fa-save"></i> Update status</button>
				</form>
			</div>
		</div>

		<div class="adm-card">
			<div class="adm-card-head">
				<h3>Customer</h3>
				<a href="<?= site_url('admin/customer/'.$customer_key) ?>" class="btn btn-default btn-sm"><i class="fa fa-user"></i> View customer</a>
			</div>
			<div class="adm-card-body">
				<?php if ($customer): ?>
					<strong><?= e(trim($customer->first_name.' '.$customer->last_name)) ?></strong><br>
					<?= e($customer->addressline1) ?><br>
					<?php if ($customer->addressline2): ?><?= e($customer->addressline2) ?><br><?php endif; ?>
					<?= e($customer->city) ?>, <?= e($customer->state) ?> <?= e($customer->zipcode) ?><br>
				<?php endif; ?>
				<i class="fa fa-envelope-o fa-fw"></i> <a href="mailto:<?= e($order->email) ?>"><?= e($order->email) ?></a><br>
				<i class="fa fa-phone fa-fw"></i> <a href="tel:<?= e($order->phone) ?>"><?= e($order->phone) ?></a>
			</div>
		</div>
	</div>
</div>
