<?php
/** @var object $p  product row (brand_name optional) */
$brand_label = ! empty($p->brand_name) ? $p->brand_name : $p->brand;
$off         = discount_percent($p->old_pdt_cost, $p->new_pdt_cost);
$in_stock    = (int) $p->pdt_stk > 0;
$url         = base_url('welcome/single_product/'.$p->id);
?>
<li class="product">
	<div class="product-outer">
		<div class="product-inner">
			<span class="loop-product-categories"><a href="<?= base_url('welcome/shop?brand='.rawurlencode($p->brand)) ?>" rel="tag"><?= e($brand_label) ?></a></span>
			<a href="<?= $url ?>">
				<h3><?= e($p->pdt_name) ?></h3>
				<div class="product-thumbnail">
					<?php if ($off): ?><span class="sale-badge">-<?= $off ?>%</span><?php endif; ?>
					<img src="<?= product_image_url($p->pdt_image) ?>" class="img-responsive" alt="<?= e($p->pdt_name) ?>" loading="lazy">
				</div>
			</a>
			<div class="price-add-to-cart">
				<span class="price">
					<span class="electro-price">
						<ins><span class="amount"><?= money($p->new_pdt_cost) ?></span></ins>
						<?php if ($off): ?><del><span class="amount"><?= money($p->old_pdt_cost) ?></span></del><?php endif; ?>
					</span>
				</span>
				<?php if ($in_stock): ?>
					<a rel="nofollow" href="<?= $url ?>" class="button add_to_cart_button" data-productid="<?= (int) $p->id ?>">Add to cart</a>
				<?php else: ?>
					<span class="button out-of-stock-button" title="Out of stock">Sold out</span>
				<?php endif; ?>
			</div>
			<div class="hover-area">
				<div class="action-buttons">
					<a href="#" rel="nofollow" class="add_to_wishlist" data-productidwish="<?= (int) $p->id ?>">Wishlist</a>
					<a href="#" rel="nofollow" class="add_to_compare add-to-compare-link" data-productidcompare="<?= (int) $p->id ?>">Compare</a>
				</div>
			</div>
		</div>
	</div>
</li>
