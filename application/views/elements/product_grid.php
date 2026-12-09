<?php $columns = isset($columns) ? (int) $columns : 4; ?>
<?php if (empty($products)): ?>
	<div class="store-empty">
		<i class="fa fa-search"></i>
		<p>No products match your selection.</p>
	</div>
<?php else: ?>
	<p class="woocommerce-result-count"><?= count($products) ?> product<?= count($products) == 1 ? '' : 's' ?></p>
	<ul class="products columns-<?= $columns ?>">
		<?php foreach ($products as $p): ?>
			<?php $this->load->view('elements/product_card', array('p' => $p)); ?>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>
