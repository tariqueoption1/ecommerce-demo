<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb"><a href="<?= base_url() ?>">Home</a><span class="delimiter"><i class="fa fa-angle-right"></i></span>Shop</nav>

		<div id="primary" class="content-area">
			<main id="main" class="site-main">

				<?php if ( ! empty($product_details) && $initial['brand'] === '' && $initial['color'] === '' && $initial['q'] === ''): ?>
				<section class="section-product-cards-carousel">
					<header>
						<h2 class="h1">Special Offers</h2>
						<div class="owl-nav">
							<a href="#products-carousel-prev" data-target="#recommended-product" class="slider-prev"><i class="fa fa-angle-left"></i></a>
							<a href="#products-carousel-next" data-target="#recommended-product" class="slider-next"><i class="fa fa-angle-right"></i></a>
						</div>
					</header>
					<div id="recommended-product">
						<div class="woocommerce columns-4">
							<div class="products owl-carousel products-carousel columns-4 owl-loaded owl-drag">
								<?php foreach ($product_details as $p): ?>
									<div class="product">
										<div class="product-outer">
											<div class="product-inner">
												<span class="loop-product-categories"><a href="<?= base_url('welcome/shop?brand='.rawurlencode($p->brand)) ?>" rel="tag"><?= e($p->brand_name ?: $p->brand) ?></a></span>
												<a href="<?= base_url('welcome/single_product/'.$p->id) ?>">
													<h3><?= e($p->pdt_name) ?></h3>
													<div class="product-thumbnail"><img src="<?= product_image_url($p->pdt_image) ?>" class="img-responsive" alt="<?= e($p->pdt_name) ?>"></div>
												</a>
												<div class="price-add-to-cart">
													<span class="price"><span class="electro-price">
														<ins><span class="amount"><?= money($p->new_pdt_cost) ?></span></ins>
														<?php if (discount_percent($p->old_pdt_cost, $p->new_pdt_cost)): ?><del><span class="amount"><?= money($p->old_pdt_cost) ?></span></del><?php endif; ?>
													</span></span>
													<a rel="nofollow" href="#" class="button add_to_cart_button" data-productid="<?= (int) $p->id ?>">Add to cart</a>
												</div>
												<div class="hover-area"><div class="action-buttons">
													<a href="#" rel="nofollow" class="add_to_wishlist" data-productidwish="<?= (int) $p->id ?>">Wishlist</a>
													<a href="#" rel="nofollow" class="add_to_compare add-to-compare-link" data-productidcompare="<?= (int) $p->id ?>">Compare</a>
												</div></div>
											</div>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</section>
				<?php endif; ?>

				<header class="page-header">
					<h1 class="page-title" id="shop-title">All Products</h1>
				</header>

				<form class="shop-toolbar" id="shop-filters" onsubmit="return false">
					<input type="search" name="q" placeholder="Search in shop…" value="<?= e($initial['q']) ?>" aria-label="Search in shop">
					<select name="sort" aria-label="Sort by">
						<option value="">Newest first</option>
						<option value="price_asc" <?= $initial['sort'] === 'price_asc' ? 'selected' : '' ?>>Price: low to high</option>
						<option value="price_desc" <?= $initial['sort'] === 'price_desc' ? 'selected' : '' ?>>Price: high to low</option>
						<option value="name" <?= $initial['sort'] === 'name' ? 'selected' : '' ?>>Name A–Z</option>
					</select>
					<input type="hidden" name="brand" value="<?= e($initial['brand']) ?>">
					<input type="hidden" name="color" value="<?= e($initial['color']) ?>">
				</form>
				<div class="active-filters" id="active-filters"></div>

				<div id="allproducts"><div class="store-empty"><i class="fa fa-spinner fa-spin"></i>Loading products…</div></div>
			</main>
		</div>

		<div id="sidebar" class="sidebar" role="complementary">
			<aside class="widget widget_electro_products_filter">
				<h3 class="widget-title">Filters</h3>
				<aside class="widget woocommerce widget_layered_nav">
					<h3 class="widget-title">Brands</h3>
					<ul class="filter-list" data-filter="brand">
						<li><a href="#" data-value="">All brands</a></li>
						<?php foreach ($filter_by_brand as $f): ?>
							<li><a href="#" data-value="<?= e($f->value) ?>"><?= e($f->value) ?> <span class="count">(<?= (int) $f->total ?>)</span></a></li>
						<?php endforeach; ?>
					</ul>
				</aside>
				<aside class="widget woocommerce widget_layered_nav">
					<h3 class="widget-title">Colour</h3>
					<ul class="filter-list" data-filter="color">
						<li><a href="#" data-value="">All colours</a></li>
						<?php foreach ($filter_by_color as $f): ?>
							<li><a href="#" data-value="<?= e($f->value) ?>"><?= e($f->value) ?> <span class="count">(<?= (int) $f->total ?>)</span></a></li>
						<?php endforeach; ?>
					</ul>
				</aside>
			</aside>
			<aside class="widget widget_products">
				<h3 class="widget-title">Latest Products</h3>
				<ul class="product_list_widget">
					<?php foreach ($recently_added as $ra): ?>
						<li>
							<a href="<?= base_url('welcome/single_product/'.$ra->id) ?>" title="<?= e($ra->pdt_name) ?>">
								<img width="180" height="180" src="<?= product_image_url($ra->pdt_image) ?>" class="wp-post-image" alt="" loading="lazy"><span class="product-title"><?= e($ra->pdt_name) ?></span>
							</a>
							<span class="electro-price"><ins><span class="amount"><?= money($ra->new_pdt_cost) ?></span></ins>
								<?php if (discount_percent($ra->old_pdt_cost, $ra->new_pdt_cost)): ?><del><span class="amount"><?= money($ra->old_pdt_cost) ?></span></del><?php endif; ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</aside>
		</div>
	</div>
</div>

<script>
jQuery(function ($) {
	var $form = $('#shop-filters'), timer = null, xhr = null;

	function state() {
		return { q: $.trim($form.find('[name=q]').val()), sort: $form.find('[name=sort]').val(),
		         brand: $form.find('[name=brand]').val(), color: $form.find('[name=color]').val() };
	}

	function render() {
		var s = state();
		// sidebar highlight
		$('.filter-list').each(function () {
			var key = $(this).data('filter');
			$(this).find('a').each(function () { $(this).toggleClass('active', String($(this).data('value')) === s[key]); });
		});
		// active filter chips
		var chips = [];
		if (s.brand) chips.push('<span class="chip" data-clear="brand">Brand: ' + $('<i>').text(s.brand).html() + ' ✕</span>');
		if (s.color) chips.push('<span class="chip" data-clear="color">Colour: ' + $('<i>').text(s.color).html() + ' ✕</span>');
		if (s.q)     chips.push('<span class="chip" data-clear="q">“' + $('<i>').text(s.q).html() + '” ✕</span>');
		$('#active-filters').html(chips.join(''));
		$('#shop-title').text(s.brand ? s.brand : 'All Products');

		// keep the URL shareable
		var params = $.param($.map(s, function (v, k) { return v ? k : null; }).reduce(function (o, k) { o[k] = s[k]; return o; }, {}));
		if (window.history && history.replaceState) history.replaceState(null, '', location.pathname + (params ? '?' + params : ''));

		if (xhr) xhr.abort();
		$('#allproducts').css('opacity', .5);
		xhr = $.post(window.STORE.baseUrl + 'welcome/fetch', s).done(function (html) {
			$('#allproducts').html(html).css('opacity', 1);
		});
	}

	$('.filter-list').on('click', 'a', function (e) {
		e.preventDefault();
		$form.find('[name=' + $(this).closest('.filter-list').data('filter') + ']').val($(this).data('value'));
		render();
	});
	$('#active-filters').on('click', '.chip', function () { $form.find('[name=' + $(this).data('clear') + ']').val(''); render(); });
	$form.find('[name=sort]').on('change', render);
	$form.find('[name=q]').on('input', function () { clearTimeout(timer); timer = setTimeout(render, 300); });

	render();
});
</script>
