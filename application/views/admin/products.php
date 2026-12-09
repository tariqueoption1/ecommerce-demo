<div class="adm-card">
	<div class="adm-card-head">
		<h3><?= count($products) ?> products</h3>
		<input type="search" class="form-control input-sm" style="max-width:260px" placeholder="Search name, SKU, brand..." data-filter="#products-table">
		<a href="<?= site_url('admin/product_form') ?>" class="btn btn-accent btn-sm"><i class="fa fa-plus"></i> Add product</a>
	</div>

	<?php if (empty($products)): ?>
		<div class="empty"><i class="fa fa-mobile"></i>No products yet. <a href="<?= site_url('admin/product_form') ?>">Add your first product</a>.</div>
	<?php else: ?>
	<div class="table-responsive">
		<table class="table table-hover" id="products-table">
			<thead>
				<tr>
					<th></th>
					<th>Product</th>
					<th>Brand</th>
					<th class="text-right">Price</th>
					<th class="text-right">Stock</th>
					<th>Show on store <span class="text-muted-sm" style="text-transform:none">(click to toggle)</span></th>
					<th></th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ($products as $p): ?>
				<tr class="<?= $p->is_active ? '' : 'text-muted' ?>">
					<td style="width:60px"><img class="thumb" src="<?= product_image_url($p->pdt_image) ?>" alt="" loading="lazy"></td>
					<td>
						<a href="<?= site_url('admin/product_form/'.$p->id) ?>"><strong><?= e($p->pdt_name) ?></strong></a>
						<div class="text-muted-sm">SKU <?= e($p->pdt_sku) ?> &middot; <?= e($p->pdt_color) ?> &middot; #<?= (int) $p->id ?></div>
					</td>
					<td><?= e($p->brand_name ?: $p->brand) ?></td>
					<td class="text-right" style="white-space:nowrap">
						<strong><?= money($p->new_pdt_cost) ?></strong>
						<?php if (discount_percent($p->old_pdt_cost, $p->new_pdt_cost)): ?>
							<div class="text-muted-sm"><s><?= money($p->old_pdt_cost) ?></s></div>
						<?php endif; ?>
					</td>
					<td class="text-right">
						<span class="pill <?= $p->pdt_stk > $this->config->item('low_stock_at') ? 'pill-green' : ($p->pdt_stk > 0 ? 'pill-amber' : 'pill-red') ?>"><?= (int) $p->pdt_stk ?></span>
					</td>
					<td style="min-width:260px">
						<?php foreach ($flags as $flag => $label):
							$on = $flag === 'is_active' ? (bool) $p->is_active : ($p->$flag === 'yes'); ?>
							<form class="inline-form" method="post" action="<?= site_url('admin/product_toggle/'.$p->id.'/'.$flag) ?>">
								<?= csrf_field() ?>
								<button type="submit" class="flag-btn <?= $on ? 'on' : '' ?>" title="<?= $on ? 'Turn off' : 'Turn on' ?>">
									<?= $on ? '<i class="fa fa-check"></i>' : '' ?> <?= e($label) ?>
								</button>
							</form>
						<?php endforeach; ?>
					</td>
					<td class="text-right"><a href="<?= site_url('admin/product_form/'.$p->id) ?>" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i> Edit</a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php endif; ?>
</div>
