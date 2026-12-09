<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb"><a href="<?= base_url() ?>">Home</a><span class="delimiter"><i class="fa fa-angle-right"></i></span>Compare</nav>
		<div class="content-area" id="primary">
			<main class="site-main" id="main">
				<article class="page type-page status-publish hentry">
					<header class="entry-header"><h1 class="entry-title">Compare Products</h1></header>

					<?php if (empty($compareItems)): ?>
						<div class="cart-empty-box">
							<i class="ec ec-compare"></i>
							<h3>Nothing to compare yet</h3>
							<p>Click "Compare" on up to 4 products to see them side by side.</p>
							<a href="<?= base_url('welcome/shop') ?>" class="button">Browse products</a>
						</div>
					<?php else: ?>
					<div class="table-responsive">
						<table class="table table-compare compare-list">
							<tbody>
								<tr>
									<th>Product</th>
									<?php foreach ($compareItems as $item): ?>
										<td>
											<a class="product" href="<?= base_url('welcome/single_product/'.(int) $item->pdt_id) ?>">
												<div class="product-image"><img width="200" alt="" src="<?= product_image_url($item->pdt_image) ?>" style="height:180px;object-fit:contain"></div>
												<div class="product-info"><h3 class="product-title"><?= e($item->pdt_name) ?></h3></div>
											</a>
										</td>
									<?php endforeach; ?>
								</tr>
								<tr>
									<th>Price</th>
									<?php foreach ($compareItems as $item): ?>
										<td><div class="product-price price"><span class="electro-price"><span class="amount"><?= money($item->pdt_cost) ?></span></span></div></td>
									<?php endforeach; ?>
								</tr>
								<tr>
									<th>Specification</th>
									<?php foreach ($compareItems as $item): ?>
										<td>
											<div class="spec-cell">
												<table class="spec-table">
													<?php foreach (array_slice(spec_rows($item->pdt_specification), 0, 30) as $row): ?>
														<?php if ($row[2] === 'heading'): ?>
															<tr class="spec-group"><th colspan="2"><?= e($row[0]) ?></th></tr>
														<?php elseif ($row[2] === 'note'): ?>
															<tr class="spec-note"><td colspan="2"><?= e($row[0]) ?></td></tr>
														<?php else: ?>
															<tr><th><?= e($row[0]) ?></th><td><?= e($row[1]) ?></td></tr>
														<?php endif; ?>
													<?php endforeach; ?>
												</table>
											</div>
										</td>
									<?php endforeach; ?>
								</tr>
								<tr>
									<th>Add to cart</th>
									<?php foreach ($compareItems as $item): ?>
										<td><a rel="nofollow" href="#" class="button add_to_cart_button" data-productid="<?= (int) $item->pdt_id ?>">Add to cart</a></td>
									<?php endforeach; ?>
								</tr>
								<tr>
									<th>&nbsp;</th>
									<?php foreach ($compareItems as $item): ?>
										<td class="text-center"><a href="<?= base_url('welcome/remove_compare/'.(int) $item->pdt_id) ?>" title="Remove" class="remove-icon"><i class="fa fa-times"></i> Remove</a></td>
									<?php endforeach; ?>
								</tr>
							</tbody>
						</table>
					</div>
					<?php endif; ?>
				</article>
			</main>
		</div>
	</div>
</div>
