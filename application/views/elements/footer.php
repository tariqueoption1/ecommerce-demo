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
					<ul class="payment-methods">
						<li><i class="fa fa-money"></i> Cash on Delivery</li>
						<li><i class="fa fa-university"></i> Bank Transfer</li>
						<li><i class="fa fa-file-text-o"></i> Cheque</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</footer>
<script src="<?= asset_url() ?>js/store.js?v=2"></script>
<?php
// store chatbot (settings in Admin > Chatbot)
$CI =& get_instance();
$CI->load->model('chat_model');
$chat_model = $CI->chat_model;
$chat = $chat_model->settings();
if ($chat['enabled'] === '1'):
	$chat_config = array(
		'base'         => base_url(),
		'send'         => site_url('chat/send'),
		'poll'         => site_url('chat/poll'),
		'contact'      => site_url('chat/contact'),
		'botName'      => $chat['bot_name'],
		'subtitle'     => $chat['subtitle'],
		'welcome'      => $chat['welcome_message'],
		'quickReplies' => $chat_model->quick_replies(),
		'color'        => $chat['primary_color'],
		'textColor'    => $chat['text_color'],
		'position'     => $chat['position'],
		'avatar'       => asset_url().'images/it_logo.png',
	);
?>
<link rel="stylesheet" href="<?= asset_url() ?>css/chat-widget.css?v=2">
<script>window.STORE_CHAT = <?= json_encode($chat_config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="<?= asset_url() ?>js/chat-widget.js?v=2"></script>
<?php endif; ?>
</body>
</html>
