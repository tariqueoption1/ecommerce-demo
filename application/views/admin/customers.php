<div class="adm-stats">
	<div class="adm-stat">
		<div class="ic ic-slate"><i class="fa fa-users"></i></div>
		<div><div class="num"><?= (int) $totals['all'] ?></div><div class="lbl">Customers</div></div>
	</div>
	<div class="adm-stat">
		<div class="ic ic-blue"><i class="fa fa-user"></i></div>
		<div><div class="num"><?= (int) $totals['registered'] ?></div><div class="lbl">Registered accounts</div></div>
	</div>
	<div class="adm-stat">
		<div class="ic ic-amber"><i class="fa fa-user-secret"></i></div>
		<div><div class="num"><?= (int) $totals['guests'] ?></div><div class="lbl">Guest checkouts</div></div>
	</div>
	<div class="adm-stat">
		<div class="ic ic-green"><i class="fa fa-shopping-bag"></i></div>
		<div><div class="num"><?= (int) $totals['buyers'] ?></div><div class="lbl">Have placed orders</div></div>
	</div>
</div>

<div class="adm-card">
	<div class="adm-card-head">
		<h3><?= count($customers) ?> customers</h3>
		<input type="search" class="form-control input-sm" style="max-width:280px" placeholder="Search name, e-mail, phone, city..." data-filter="#customers-table">
	</div>
	<?php if (empty($customers)): ?>
		<div class="empty"><i class="fa fa-users"></i>No customers yet.</div>
	<?php else: ?>
	<div class="table-responsive">
		<table class="table table-hover" id="customers-table">
			<thead><tr><th>Customer</th><th>Phone</th><th>City</th><th>Type</th><th class="text-center">Orders</th><th class="text-right">Order value</th><th>Last order</th><th>Since</th><th></th></tr></thead>
			<tbody>
			<?php foreach ($customers as $c): ?>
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
					<td><?= $c->city !== '' ? e($c->city) : '<span class="text-muted-sm">&ndash;</span>' ?></td>
					<td>
						<?php if ($c->user): ?>
							<span class="pill pill-blue">Registered</span>
							<?php if ( ! $c->is_active): ?><span class="pill pill-red">Disabled</span><?php endif; ?>
						<?php else: ?>
							<span class="pill pill-gray">Guest</span>
						<?php endif; ?>
					</td>
					<td class="text-center"><?= (int) $c->orders ?></td>
					<td class="text-right"><strong><?= money($c->spent) ?></strong></td>
					<td class="text-muted-sm" style="white-space:nowrap"><?= $c->last_order_at ? e(date('d M Y', strtotime($c->last_order_at))) : '&ndash;' ?></td>
					<td class="text-muted-sm" style="white-space:nowrap"><?= $c->joined_at ? e(date('d M Y', strtotime($c->joined_at))) : '&ndash;' ?></td>
					<td class="text-right"><a href="<?= site_url('admin/customer/'.$c->key) ?>" class="btn btn-default btn-xs">View</a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php endif; ?>
</div>
<p class="text-muted-sm">Customers are grouped by e-mail address. "Order value" leaves out failed and refunded payments.</p>
