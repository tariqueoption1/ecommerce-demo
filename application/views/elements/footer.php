<?php
$shop_name  = $this->config->item('shop_name');
$nav_brands = isset($brands) ? $brands : array();
?>
<footer id="colophon" class="site-footer">
	<div class="footer-bottom-widgets">
		<div class="container">
			<div class="row">
				<div class="col-xs-12 col-sm-12 col-md-7 col-md-push-5">
					<div class="columns">
						<aside class="widget clearfix widget_nav_menu">
							<div class="body">
								<h4 class="widget-title">Shop by Brand</h4>
								<ul class="menu">
									<?php foreach (array_slice($nav_brands, 0, 8) as $b): ?>
										<li class="menu-item"><a href="<?= base_url('welcome/shop?brand='.rawurlencode($b->brand_name)) ?>"><?= e($b->brand_name) ?></a></li>
									<?php endforeach; ?>
									<li class="menu-item"><a href="<?= base_url('welcome/shop') ?>">All products</a></li>
								</ul>
							</div>
						</aside>
					</div>

					<div class="columns">
						<aside class="widget clearfix widget_nav_menu">
							<div class="body">
								<h4 class="widget-title">Quick Links</h4>
								<ul class="menu">
									<li class="menu-item"><a href="<?= base_url() ?>">Home</a></li>
									<li class="menu-item"><a href="<?= base_url('welcome/shop?sort=price_asc') ?>">Deals</a></li>
									<li class="menu-item"><a href="<?= base_url('welcome/compare') ?>">Compare products</a></li>
									<li class="menu-item"><a href="<?= base_url('welcome/cart') ?>">Cart</a></li>
								</ul>
							</div>
						</aside>
					</div>

					<div class="columns">
						<aside class="widget clearfix widget_nav_menu">
							<div class="body">
								<h4 class="widget-title">Customer Care</h4>
								<ul class="menu">
									<li class="menu-item"><a href="<?= base_url('welcome/user_account') ?>">My Account</a></li>
									<li class="menu-item"><a href="<?= base_url('welcome/track_order') ?>">Track your Order</a></li>
									<li class="menu-item"><a href="<?= base_url('welcome/wishlist') ?>">Wishlist</a></li>
									<li class="menu-item"><a href="tel:<?= e(preg_replace('/\s+/', '', $this->config->item('shop_phone'))) ?>">Call us</a></li>
								</ul>
							</div>
						</aside>
					</div>
				</div>

				<div class="footer-contact col-xs-12 col-sm-12 col-md-5 col-md-pull-7">
					<div class="footer-logo">
						<img src="<?= asset_url() ?>images/it_logo.png" alt="<?= e($shop_name) ?>">
					</div>

					<div class="footer-call-us">
						<div class="media">
							<span class="media-left call-us-icon media-middle"><i class="ec ec-support"></i></span>
							<div class="media-body">
								<span class="call-us-text">Got Questions? Call us 24/7!</span>
								<span class="call-us-number"><a href="tel:<?= e(preg_replace('/\s+/', '', $this->config->item('shop_phone'))) ?>"><?= e($this->config->item('shop_phone')) ?></a></span>
							</div>
						</div>
					</div>

					<div class="footer-address">
						<strong class="footer-address-title">Contact Info</strong>
						<address><?= e($this->config->item('shop_address')) ?></address>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="copyright-bar">
		<div class="container">
			<div class="pull-left flip copyright">&copy; <?= date('Y') ?> <a href="<?= base_url() ?>"><?= e($shop_name) ?></a> - All Rights Reserved</div>
			<div class="pull-right flip payment">
				<div class="footer-payment-logo">
					<ul class="cash-card card-inline">
						<?php for ($i = 1; $i <= 5; $i++): ?>
							<li class="card-item"><img src="<?= asset_url() ?>images/footer/payment-icon/<?= $i ?>.png" alt="" width="52"></li>
						<?php endfor; ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</footer>
<script src="<?= asset_url() ?>js/store.js?v=2"></script>
</body>
</html>
