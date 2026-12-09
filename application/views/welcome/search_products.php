<?php
if ($keyword !== '' && $category)   $heading = 'Results for "'.$keyword.'" in '.$category->brand_name;
elseif ($keyword !== '')            $heading = 'Results for "'.$keyword.'"';
elseif ($category)                  $heading = $category->brand_name;
else                                $heading = 'All products';
?>
<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb"><a href="<?= base_url() ?>">Home</a><span class="delimiter"><i class="fa fa-angle-right"></i></span>Search</nav>
		<div id="primary" class="content-area" style="width:100%;left:0">
			<main id="main" class="site-main">
				<header class="page-header">
					<h1 class="page-title"><?= e($heading) ?></h1>
				</header>
				<?php $this->load->view('elements/product_grid', array('products' => $products, 'columns' => 4)); ?>
				<?php if (empty($products)): ?>
					<p class="text-center"><a href="<?= base_url('welcome/shop') ?>" class="button">Browse all products</a></p>
				<?php endif; ?>
			</main>
		</div>
	</div>
</div>
