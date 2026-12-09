<?php
$p        = $single_product;
$stock    = (int) $p->pdt_stk;
$off      = discount_percent($p->old_pdt_cost, $p->new_pdt_cost);
$low      = (int) $this->config->item('low_stock_at');
$specs    = spec_rows($p->pdt_specification);
$gallery  = array($p->pdt_image);
foreach ($multiple_images as $mi) { if ( ! in_array($mi->multi_pdt_image, $gallery, TRUE)) $gallery[] = $mi->multi_pdt_image; }
$brand_label = $p->brand_name ?: $p->brand;
?>
<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb">
			<a href="<?= base_url() ?>">Home</a>
			<span class="delimiter"><i class="fa fa-angle-right"></i></span>
			<a href="<?= base_url('welcome/shop?brand='.rawurlencode($p->brand)) ?>"><?= e($brand_label) ?></a>
			<span class="delimiter"><i class="fa fa-angle-right"></i></span><?= e($p->pdt_name) ?>
		</nav>

		<div id="primary" class="content-area">
			<main id="main" class="site-main">
				<div class="product">
					<div class="single-product-wrapper">
						<div class="product-images-wrapper">
							<?php if ($off): ?><span class="onsale">-<?= $off ?>%</span><?php endif; ?>
							<div class="main-image">
								<img id="gallery_image" src="<?= product_image_url($gallery[0]) ?>" data-zoom-image="<?= product_image_url($gallery[0]) ?>" alt="<?= e($p->pdt_name) ?>">
							</div>
							<?php if (count($gallery) > 1): ?>
								<div class="product-gallery-thumbs">
									<?php foreach ($gallery as $i => $img): ?>
										<a href="<?= product_image_url($img) ?>" class="<?= $i === 0 ? 'active' : '' ?>"><img src="<?= product_image_url($img) ?>" alt=""></a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

						<div class="summary entry-summary">
							<span class="loop-product-categories">
								<a href="<?= base_url('welcome/shop?brand='.rawurlencode($p->brand)) ?>" rel="tag"><?= e($brand_label) ?></a>
							</span>
							<h1 itemprop="name" class="product_title entry-title"><?= e($p->pdt_name) ?></h1>

							<div itemprop="description">
								<?php if ($specs): ?>
									<ul>
										<?php foreach (array_slice(array_filter($specs, function ($r) { return $r[1] !== ''; }), 0, 6) as $row): ?>
											<li><strong><?= e($row[0]) ?>:</strong> <?= e($row[1]) ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<p><strong>SKU</strong>: <?= e($p->pdt_sku) ?></p>
								<?php if ($colors): ?>
									<p><strong>Colour</strong>:</p>
									<div class="color-swatches"><?php foreach ($colors as $c): ?><span><?= e($c) ?></span><?php endforeach; ?></div>
								<?php endif; ?>
							</div>
						</div>

						<div class="product-actions-wrapper">
							<div class="product-actions">
								<div class="availability">
									Availability:
									<?php if ($stock <= 0): ?><span class="stock-badge stock-out">Out of stock</span>
									<?php elseif ($stock <= $low): ?><span class="stock-badge stock-low">Only <?= $stock ?> left</span>
									<?php else: ?><span class="stock-badge stock-in">In stock</span><?php endif; ?>
								</div>

								<div itemprop="offers">
									<p class="price">
										<span class="electro-price">
											<ins><span class="amount"><?= money($p->new_pdt_cost) ?></span></ins>
										</span>
									</p>
									<?php if ($off): ?>
										<div class="price-was">
											<span class="price-was-mrp">MRP <s><?= money($p->old_pdt_cost) ?></s></span>
											<span class="save-badge">Save <?= $off ?>%</span>
										</div>
									<?php endif; ?>
								</div>

								<?php if ($stock > 0): ?>
									<form class="cart" onsubmit="return false">
										<div class="qty-stepper" style="margin-bottom:12px">
											<button type="button" class="qty-step" data-step="-1" aria-label="Decrease">−</button>
											<input type="number" class="input-text qty text" name="quantity" value="1" min="1" max="<?= $stock ?>" step="1" aria-label="Quantity">
											<button type="button" class="qty-step" data-step="1" aria-label="Increase">+</button>
										</div>
										<button type="button" class="button single_add_to_cart_button" data-productid="<?= (int) $p->id ?>" style="width:100%">Add to cart</button>
									</form>
								<?php else: ?>
									<button type="button" class="button out-of-stock-button" disabled style="width:100%">Out of stock</button>
								<?php endif; ?>

								<div class="action-buttons">
									<a href="#" rel="nofollow" class="add_to_wishlist" data-productidwish="<?= (int) $p->id ?>">Wishlist</a>
									<a href="#" rel="nofollow" class="add_to_compare add-to-compare-link" data-productidcompare="<?= (int) $p->id ?>">Compare</a>
								</div>
							</div>
						</div>
					</div>

					<div class="electro-tabs electro-tabs-wrapper wc-tabs-wrapper">
						<?php if (trim((string) $p->pdt_desc) !== ''): ?>
						<div class="electro-tab" id="tab-description">
							<div class="container">
								<div class="tab-content">
									<ul class="ec-tabs">
										<li class="description_tab active"><a href="#tab-description">Description</a></li>
										<?php if ($specs): ?><li class="specification_tab"><a href="#tab-specification">Specification</a></li><?php endif; ?>
									</ul>
									<div class="electro-description product-description"><?= nl2br(e(trim($p->pdt_desc))) ?></div>
								</div>
							</div>
						</div>
						<?php endif; ?>

						<?php if ($specs): ?>
						<div class="electro-tab" id="tab-specification">
							<div class="container">
								<div class="tab-content">
									<ul class="ec-tabs">
										<?php if (trim((string) $p->pdt_desc) !== ''): ?><li class="description_tab"><a href="#tab-description">Description</a></li><?php endif; ?>
										<li class="specification_tab active"><a href="#tab-specification">Specification</a></li>
									</ul>
									<h3>Technical Specifications</h3>
									<table class="spec-table">
										<?php foreach ($specs as $row): ?>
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
							</div>
						</div>
						<?php endif; ?>
					</div>

					<?php if ( ! empty($related_pdts)): ?>
					<div class="related products">
						<h2>Related Products</h2>
						<ul class="products columns-5">
							<?php foreach ($related_pdts as $rp): ?>
								<?php $this->load->view('elements/product_card', array('p' => $rp)); ?>
							<?php endforeach; ?>
						</ul>
					</div>
					<?php endif; ?>
				</div>
			</main>
		</div>
	</div>
</div>

<script>
jQuery(function ($) {
	function zoom() {
		if ($.fn.elevateZoom && window.innerWidth > 991) {
			$('.zoomContainer').remove();
			$('#gallery_image').elevateZoom({ zoomType: 'inner', cursor: 'crosshair' });
		}
	}
	$('.product-gallery-thumbs').on('click', 'a', function (e) {
		e.preventDefault();
		var src = $(this).attr('href');
		$(this).addClass('active').siblings().removeClass('active');
		$('#gallery_image').attr('src', src).data('zoom-image', src).attr('data-zoom-image', src);
		zoom();
	});
	$('#gallery_image').on('load', zoom);
	zoom();
});
</script>
