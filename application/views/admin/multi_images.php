<div class="row">
	<div class="col-lg-4">
		<div class="adm-card">
			<div class="adm-card-head"><h3>Upload gallery images</h3></div>
			<div class="adm-card-body">
				<form method="post" enctype="multipart/form-data" action="<?= site_url('admin/multi_images') ?>">
					<?= csrf_field() ?>
					<div class="form-group">
						<label for="product">Product *</label>
						<select class="form-control" id="product" name="product" required>
							<option value="">Choose a product</option>
							<?php foreach ($products as $p): ?>
								<option value="<?= (int) $p->id ?>" data-color="<?= e($p->pdt_color) ?>" <?= $selected == $p->id ? 'selected' : '' ?>>
									<?= e($p->pdt_name) ?><?= $p->is_active ? '' : ' (inactive)' ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="form-group">
						<label for="color">Colour</label>
						<input type="text" class="form-control" id="color" name="color" placeholder="Defaults to the product colour">
					</div>
					<div class="form-group">
						<label for="files">Images *</label>
						<input type="file" class="form-control" id="files" name="files[]" accept="image/*" multiple required>
						<span class="help-block text-muted-sm">You can select several images at once. Max 5&nbsp;MB each.</span>
					</div>
					<button type="submit" class="btn btn-accent"><i class="fa fa-upload"></i> Upload</button>
				</form>
			</div>
		</div>
	</div>

	<div class="col-lg-8">
		<div class="adm-card">
			<div class="adm-card-head">
				<h3><?= count($images) ?> gallery image<?= count($images) == 1 ? '' : 's' ?></h3>
				<form method="get" action="<?= site_url('admin/multi_images') ?>" class="form-inline">
					<select name="product" class="form-control input-sm" onchange="this.form.submit()">
						<option value="">All products</option>
						<?php foreach ($products as $p): ?>
							<option value="<?= (int) $p->id ?>" <?= $selected == $p->id ? 'selected' : '' ?>><?= e($p->pdt_name) ?></option>
						<?php endforeach; ?>
					</select>
				</form>
			</div>
			<div class="adm-card-body">
				<?php if (empty($images)): ?>
					<div class="empty"><i class="fa fa-picture-o"></i>No gallery images<?= $selected ? ' for this product' : '' ?> yet.</div>
				<?php else: ?>
				<div class="gallery">
					<?php foreach ($images as $img): ?>
						<div class="gallery-item">
							<a href="<?= product_image_url($img->multi_pdt_image) ?>" target="_blank"><img src="<?= product_image_url($img->multi_pdt_image) ?>" alt="" loading="lazy"></a>
							<div class="meta">
								<div class="name" title="<?= e($img->pdt_name) ?>"><?= e($img->pdt_name ?: 'Product #'.$img->pdt_id) ?></div>
								<div class="text-muted-sm"><?= e($img->pdt_color) ?></div>
								<form method="post" action="<?= site_url('admin/delete_image/'.$img->id) ?>" data-confirm="Delete this image?" style="margin-top:6px">
									<?= csrf_field() ?>
									<input type="hidden" name="product" value="<?= (int) $selected ?>">
									<button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</button>
								</form>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
<script>
	// pre-fill colour from the selected product
	$('#product').on('change', function () {
		var c = $(this).find(':selected').data('color') || '';
		$('#color').attr('placeholder', c ? c + ' (product colour)' : 'Colour');
	}).trigger('change');
</script>
