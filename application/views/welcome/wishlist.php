<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb"><a href="<?= base_url() ?>">Home</a><span class="delimiter"><i class="fa fa-angle-right"></i></span>Wishlist</nav>
		<div class="content-area" id="primary">
			<main class="site-main" id="main">
				<article class="page type-page status-publish hentry">
					<header class="entry-header"><h1 class="entry-title">My Wishlist</h1></header>

					<?php if (empty($wishItems)): ?>
						<div class="cart-empty-box">
							<i class="ec ec-favorites"></i>
							<h3>Your wishlist is empty</h3>
							<p>Tap "Wishlist" on any product to save it for later.</p>
							<a href="<?= base_url('welcome/shop') ?>" class="button">Browse products</a>
						</div>
					<?php else: ?>
					<table class="shop_table cart wishlist_table">
						<thead>
							<tr>
								<th class="product-remove"></th>
								<th class="product-thumbnail"></th>
								<th class="product-name">Product</th>
								<th class="product-price">Price</th>
								<th class="product-add-to-cart"></th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ($wishItems as $wi): $url = base_url('welcome/single_product/'.(int) $wi->pdt_id); ?>
							<tr>
								<td class="product-remove"><a title="Remove" class="remove" href="<?= base_url('welcome/remove_wishlist/'.(int) $wi->pdt_id) ?>">×</a></td>
								<td class="product-thumbnail"><a href="<?= $url ?>"><img src="<?= product_image_url($wi->pdt_image) ?>" alt=""></a></td>
								<td class="product-name"><a href="<?= $url ?>"><?= e($wi->pdt_name) ?></a></td>
								<td class="product-price"><span class="electro-price"><span class="amount"><?= money($wi->pdt_cost) ?></span></span></td>
								<td class="product-add-to-cart"><a href="<?= base_url('welcome/addToCart_wishItems/'.(int) $wi->pdt_id) ?>" class="button">Move to cart</a></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
					<?php endif; ?>
				</article>
			</main>
		</div>
	</div>
</div>
