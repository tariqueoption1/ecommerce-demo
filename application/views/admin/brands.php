<div class="row">
	<div class="col-lg-4">
		<div class="adm-card">
			<div class="adm-card-head"><h3><?= $edit ? 'Edit brand' : 'Add a brand' ?></h3></div>
			<div class="adm-card-body">
				<form method="post" enctype="multipart/form-data" action="<?= site_url('admin/upload_brands'.($edit ? '/'.$edit->id : '')) ?>">
					<?= csrf_field() ?>
					<div class="form-group">
						<label for="brand_name">Brand name *</label>
						<input type="text" class="form-control" id="brand_name" name="brand_name" required maxlength="255"
						       value="<?= e($this->input->method() === 'post' ? $this->input->post('brand_name') : ($edit ? $edit->brand_name : '')) ?>">
					</div>
					<div class="form-group">
						<label>Logo <?= $edit ? '' : '*' ?></label>
						<div style="margin-bottom:8px">
							<img id="brand-preview" class="thumb-lg" src="<?= $edit ? brand_image_url($edit->brand_image) : '' ?>" alt="" style="<?= $edit ? '' : 'display:none' ?>">
						</div>
						<input type="file" name="brand_image" accept="image/*" class="form-control" data-preview="#brand-preview" <?= $edit ? '' : 'required' ?>>
						<span class="help-block text-muted-sm">JPG, PNG, GIF or WEBP, max 5&nbsp;MB.<?= $edit ? ' Leave empty to keep the current logo.' : '' ?></span>
					</div>
					<button type="submit" class="btn btn-accent"><i class="fa fa-save"></i> <?= $edit ? 'Save changes' : 'Add brand' ?></button>
					<?php if ($edit): ?>
						<a href="<?= site_url('admin/upload_brands') ?>" class="btn btn-link">Cancel</a>
					<?php endif; ?>
				</form>
			</div>
		</div>
	</div>

	<div class="col-lg-8">
		<div class="adm-card">
			<div class="adm-card-head"><h3><?= count($brands) ?> brands</h3></div>
			<?php if (empty($brands)): ?>
				<div class="empty"><i class="fa fa-tags"></i>No brands yet.</div>
			<?php else: ?>
			<table class="table table-hover">
				<thead><tr><th></th><th>Brand</th><th class="text-center">Active products</th><th>Status</th><th></th></tr></thead>
				<tbody>
				<?php foreach ($brands as $b): ?>
					<tr class="<?= $b->is_active ? '' : 'text-muted' ?>">
						<td style="width:60px"><img class="thumb" src="<?= brand_image_url($b->brand_image) ?>" alt="" onerror="this.style.visibility='hidden'"></td>
						<td><strong><?= e($b->brand_name) ?></strong></td>
						<td class="text-center"><?= (int) $b->product_count ?></td>
						<td><span class="pill <?= $b->is_active ? 'pill-green' : 'pill-gray' ?>"><?= $b->is_active ? 'Active' : 'Inactive' ?></span></td>
						<td class="text-right" style="white-space:nowrap">
							<a href="<?= site_url('admin/upload_brands/'.$b->id) ?>" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i> Edit</a>
							<form class="inline-form" method="post" action="<?= site_url('admin/brand_toggle/'.$b->id) ?>"
							      <?= $b->is_active ? 'data-confirm="Hide the brand &quot;'.e($b->brand_name).'&quot; from the store?"' : '' ?>>
								<?= csrf_field() ?>
								<button type="submit" class="btn btn-xs <?= $b->is_active ? 'btn-danger' : 'btn-success' ?>">
									<?= $b->is_active ? '<i class="fa fa-eye-slash"></i> Deactivate' : '<i class="fa fa-eye"></i> Activate' ?>
								</button>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<?php endif; ?>
		</div>
	</div>
</div>
