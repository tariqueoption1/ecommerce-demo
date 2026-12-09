<?php
$posted = $this->input->method() === 'post';
/** Current value: posted value after a failed submit, else the stored value. */
$val = function ($field, $default = '') use ($product, $posted) {
	if ($posted) return (string) $this->input->post($field);
	return $product ? (string) $product->$field : $default;
};
$flag_on = function ($flag) use ($product, $posted) {
	if ($posted) return (bool) $this->input->post($flag);
	if ( ! $product) return $flag === 'is_active';
	return $flag === 'is_active' ? (bool) $product->is_active : $product->$flag === 'yes';
};
?>
<form method="post" enctype="multipart/form-data" action="<?= site_url('admin/product_form'.($product ? '/'.$product->id : '')) ?>">
	<?= csrf_field() ?>
	<div class="row">
		<div class="col-lg-8">
			<div class="adm-card">
				<div class="adm-card-head"><h3>Product details</h3></div>
				<div class="adm-card-body">
					<div class="form-group">
						<label for="pdt_name">Product name *</label>
						<input type="text" class="form-control" id="pdt_name" name="pdt_name" value="<?= e($val('pdt_name')) ?>" required maxlength="255">
					</div>
					<div class="row">
						<div class="col-sm-6 form-group">
							<label for="brand_id">Brand *</label>
							<select class="form-control" id="brand_id" name="brand_id" required>
								<option value="">Choose a brand</option>
								<?php foreach ($brands as $b): ?>
									<option value="<?= (int) $b->id ?>" <?= $val('brand_id') == $b->id ? 'selected' : '' ?>>
										<?= e($b->brand_name) ?><?= $b->is_active ? '' : ' (inactive)' ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-sm-6 form-group">
							<label for="pdt_sku">SKU *</label>
							<input type="text" class="form-control" id="pdt_sku" name="pdt_sku" value="<?= e($val('pdt_sku')) ?>" required>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-3 form-group">
							<label for="new_pdt_cost">Selling price (₹) *</label>
							<input type="number" step="0.01" min="0" class="form-control" id="new_pdt_cost" name="new_pdt_cost" value="<?= e(trim($val('new_pdt_cost'))) ?>" required>
						</div>
						<div class="col-sm-3 form-group">
							<label for="old_pdt_cost">MRP (₹)</label>
							<input type="number" step="0.01" min="0" class="form-control" id="old_pdt_cost" name="old_pdt_cost" value="<?= e(trim($val('old_pdt_cost'))) ?>">
							<span class="help-block text-muted-sm">Shown struck-through when higher than the selling price.</span>
						</div>
						<div class="col-sm-3 form-group">
							<label for="pdt_stk">Stock *</label>
							<input type="number" min="0" step="1" class="form-control" id="pdt_stk" name="pdt_stk" value="<?= e($val('pdt_stk', '0')) ?>" required>
						</div>
						<div class="col-sm-3 form-group">
							<label for="pdt_color">Colour</label>
							<input type="text" class="form-control" id="pdt_color" name="pdt_color" value="<?= e($val('pdt_color')) ?>">
						</div>
					</div>
					<div class="form-group">
						<label for="pdt_desc">Description</label>
						<textarea class="form-control" id="pdt_desc" name="pdt_desc" rows="6"><?= e($val('pdt_desc')) ?></textarea>
					</div>
					<div class="form-group">
						<label for="pdt_specification">Specification</label>
						<textarea class="form-control" id="pdt_specification" name="pdt_specification" rows="8" style="font-family:monospace;font-size:12px"><?= e($val('pdt_specification')) ?></textarea>
						<span class="help-block text-muted-sm">One feature per line, e.g. <code>Battery capacity (mAh)&nbsp;&nbsp;&nbsp;3500</code> (separate label and value with a tab or 2+ spaces). Shown as a table on the product page.</span>
					</div>
				</div>
			</div>
		</div>

		<div class="col-lg-4">
			<div class="adm-card">
				<div class="adm-card-head"><h3>Image <?= $product ? '' : '*' ?></h3></div>
				<div class="adm-card-body text-center">
					<img id="img-preview" class="thumb-lg" src="<?= $product ? product_image_url($product->pdt_image) : '' ?>" alt="" style="<?= $product ? '' : 'display:none' ?>;margin-bottom:12px">
					<input type="file" name="pdt_image" accept="image/*" data-preview="#img-preview" <?= $product ? '' : 'required' ?> class="form-control">
					<span class="help-block text-muted-sm">JPG, PNG, GIF or WEBP, max 5&nbsp;MB.<?= $product ? ' Leave empty to keep the current image.' : '' ?></span>
					<?php if ($product): ?>
						<a href="<?= site_url('admin/multi_images?product='.$product->id) ?>" class="btn btn-default btn-sm"><i class="fa fa-picture-o"></i> Gallery images</a>
					<?php endif; ?>
				</div>
			</div>

			<div class="adm-card">
				<div class="adm-card-head"><h3>Visibility</h3></div>
				<div class="adm-card-body">
					<?php foreach ($flags as $flag => $label): ?>
						<div class="checkbox" style="margin-top:0">
							<label><input type="checkbox" name="<?= $flag ?>" value="1" <?= $flag_on($flag) ? 'checked' : '' ?>>
								<?= $flag === 'is_active' ? '<strong>Active</strong> (visible in store)' : e($label).' section' ?>
							</label>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<button type="submit" class="btn btn-accent btn-lg btn-block"><i class="fa fa-save"></i> <?= $product ? 'Save changes' : 'Add product' ?></button>
			<a href="<?= site_url('admin/upload_products') ?>" class="btn btn-link btn-block">Cancel</a>
			<?php if ($product): ?>
				<p class="text-center text-muted-sm">
					Added <?= e($product->created_at) ?>
					&middot; <a href="<?= base_url('welcome/single_product/'.$product->id) ?>" target="_blank">View in store <i class="fa fa-external-link"></i></a>
				</p>
			<?php endif; ?>
		</div>
	</div>
</form>
