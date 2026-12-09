<?php
$cartItems    = isset($cartItems) ? $cartItems : array();
$wishItems    = isset($wishItems) ? $wishItems : array();
$compareItems = isset($compareItems) ? $compareItems : array();
$nav_brands   = isset($brands) ? $brands : array();
$shop_name    = $this->config->item('shop_name');
$first_name   = $this->session->userdata('first_name');

$cart_count = 0; $cart_total = 0;
foreach ($cartItems as $ci) { $cart_count += $ci['qty']; $cart_total += $ci['qty'] * $ci['price']; }

$page        = $this->uri->segment(2);
$active_brand = (string) $this->input->get('brand');
$messages    = (array) $this->session->flashdata('store_messages');
?><!DOCTYPE html>
<html lang="en-US" itemscope="itemscope" itemtype="http://schema.org/WebPage">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?= isset($page_title) ? e($page_title).' | ' : '' ?><?= e($shop_name) ?> - Mobiles, Tablets &amp; Accessories</title>
      <meta name="description" content="<?= e($shop_name) ?> - buy the latest smartphones, tablets and accessories at the best prices.">
      <script>window.STORE = { baseUrl: <?= json_encode(base_url()) ?>, currency: <?= json_encode($this->config->item('currency')) ?> };</script>
      <script type="text/javascript" src="<?= asset_url() ?>js/jquery.min.js"></script>
      <script type="text/javascript" src="<?= asset_url() ?>js/tether.min.js"></script>
      <script type="text/javascript" src="<?= asset_url() ?>js/bootstrap.min.js"></script>
      <script type="text/javascript" src="<?= asset_url() ?>js/bootstrap-hover-dropdown.min.js"></script>
      <script type="text/javascript" src="<?= asset_url() ?>js/owl.carousel.min.js"></script>
      <script type="text/javascript" src="<?= asset_url() ?>js/echo.min.js"></script>
      <script type="text/javascript" src="<?= asset_url() ?>js/wow.min.js"></script>
      <script type="text/javascript" src="<?= asset_url() ?>js/jquery.easing.min.js"></script>
      <script type="text/javascript" src="<?= asset_url() ?>js/jquery.waypoints.min.js"></script>
      <script type="text/javascript" src="<?= asset_url() ?>js/electro.js"></script>
      <script type="text/javascript" src="<?= asset_url() ?>js/jquery.elevatezoom.min.js"></script>

      <link rel="stylesheet" type="text/css" href="<?= asset_url() ?>css/bootstrap.min.css" media="all" />
      <link rel="stylesheet" type="text/css" href="<?= asset_url() ?>css/font-awesome.min.css" media="all" />
      <link rel="stylesheet" type="text/css" href="<?= asset_url() ?>css/animate.min.css" media="all" />
      <link rel="stylesheet" type="text/css" href="<?= asset_url() ?>css/font-electro.css" media="all" />
      <link rel="stylesheet" type="text/css" href="<?= asset_url() ?>css/owl-carousel.css" media="all" />
      <link rel="stylesheet" type="text/css" href="<?= asset_url() ?>css/style.css" media="all" />
      <link rel="stylesheet" type="text/css" href="<?= asset_url() ?>css/colors/yellow.css" media="all" />
      <link rel="stylesheet" type="text/css" href="<?= asset_url() ?>css/store-custom.css?v=9" media="all" />
      <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700,700italic,800,800italic,600italic,400italic,300italic" rel="stylesheet" type="text/css">
      <link rel="shortcut icon" href="<?= asset_url() ?>images/it_logo.png">
      <style type="text/css">.header-v1 + .navbar-primary { background: aliceblue; }</style>
   </head>
   <body class="<?= e(isset($body_class) ? $body_class : 'page home page-template-default') ?>">
      <div class="top-bar hidden-md-down">
         <div class="container">
            <nav>
               <ul id="menu-top-bar-left" class="nav nav-inline pull-left animate-dropdown flip">
                  <li class="menu-item animate-dropdown"><a href="<?= base_url() ?>">Welcome to <?= e($shop_name) ?></a></li>
               </ul>
            </nav>
            <nav>
               <ul id="menu-top-bar-right" class="nav nav-inline pull-right animate-dropdown flip">
                  <li class="menu-item animate-dropdown"><a href="<?= base_url('welcome/track_order') ?>"><i class="ec ec-transport"></i>Track Your Order</a></li>
                  <?php if ( ! empty($first_name)): ?>
                     <li class="menu-item animate-dropdown"><a href="<?= base_url('welcome/user_account') ?>"><i class="ec ec-user"></i>Hi, <?= e($first_name) ?></a></li>
                     <li class="menu-item animate-dropdown"><a href="<?= base_url('welcome/user_logout') ?>"><i class="fa fa-sign-out"></i> Log Out</a></li>
                  <?php else: ?>
                     <li class="menu-item animate-dropdown"><a href="<?= base_url('welcome/signIn') ?>"><i class="ec ec-user"></i>Log In</a></li>
                     <li class="menu-item animate-dropdown"><a href="<?= base_url('welcome/signUp') ?>">Register</a></li>
                  <?php endif; ?>
               </ul>
            </nav>
         </div>
      </div>
      <!-- /.top-bar -->

      <header id="masthead" class="site-header header-v1">
         <div class="container hidden-md-down">
            <div class="row">
               <div class="header-logo">
                  <a href="<?= base_url() ?>" class="header-logo-link">
                     <img src="<?= asset_url() ?>images/it_logo.png" alt="<?= e($shop_name) ?>">
                  </a>
               </div>

               <form class="navbar-search" method="get" action="<?= base_url('welcome/search_products') ?>">
                  <label class="sr-only screen-reader-text" for="search">Search for:</label>
                  <div class="input-group">
                     <input type="text" name="keyword" id="search" class="form-control search-field" dir="ltr" value="<?= e($this->input->get('keyword')) ?>" placeholder="Search for products" />
                     <div class="input-group-addon search-categories">
                        <select name="product_cat" id="product_cat" class="postform resizeselect">
                           <option value="0">All Brands</option>
                           <?php foreach ($nav_brands as $brand): ?>
                              <option class="level-0" value="<?= (int) $brand->id ?>" <?= (int) $this->input->get('product_cat') === (int) $brand->id ? 'selected' : '' ?>><?= e($brand->brand_name) ?></option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                     <div class="input-group-btn">
                        <button type="submit" class="btn btn-secondary" aria-label="Search"><i class="ec ec-search"></i></button>
                     </div>
                  </div>
               </form>

               <!-- mini cart -->
               <ul class="navbar-mini-cart navbar-nav animate-dropdown nav pull-right flip">
                  <li class="nav-item dropdown cart">
                     <a href="<?= base_url('welcome/cart') ?>" class="nav-link" data-toggle="dropdown" title="Cart">
                        <i class="ec ec-shopping-bag"></i>
                        <span class="cart-items-count count js-cart-count"><?= $cart_count ?: '' ?></span>
                        <span class="cart-items-total-price total-price"><span class="amount js-cart-total"><?= money($cart_total) ?></span></span>
                     </a>
                     <ul class="dropdown-menu dropdown-menu-mini-cart">
                        <li>
                           <div class="widget_shopping_cart_content">
                              <ul class="cart_list product_list_widget">
                                 <?php foreach ($cartItems as $ci): ?>
                                    <li class="mini_cart_item">
                                       <a title="Remove this item" class="remove remove_pdt" href="#" data-id="<?= e($ci['rowid']) ?>">×</a>
                                       <a href="<?= base_url('welcome/single_product/'.(int) $ci['id']) ?>">
                                          <img class="attachment-shop_thumbnail size-shop_thumbnail" src="<?= product_image_url($ci['image']) ?>" alt=""><?= e($ci['name']) ?>
                                       </a>
                                       <span class="quantity"><?= (int) $ci['qty'] ?> × <span class="amount"><?= money($ci['price']) ?></span></span>
                                    </li>
                                 <?php endforeach; ?>
                              </ul>
                              <p class="mini-cart-empty" style="<?= $cartItems ? 'display:none' : '' ?>">Your cart is empty.</p>
                              <p class="buttons">
                                 <a class="button wc-forward" href="<?= base_url('welcome/cart') ?>">View Cart</a>
                                 <a class="button checkout wc-forward" href="<?= base_url('welcome/checkout') ?>">Checkout</a>
                              </p>
                           </div>
                        </li>
                     </ul>
                  </li>
               </ul>

               <!-- wishlist -->
               <ul class="navbar-mini-cart navbar-nav animate-dropdown nav pull-right flip">
                  <li class="nav-item dropdown">
                     <a href="<?= base_url('welcome/wishlist') ?>" class="nav-link" data-toggle="dropdown" title="Wishlist">
                        <i class="ec ec-favorites"></i>
                        <span class="cart-items-count count count-wishlist"><?= count($wishItems) ?: '' ?></span>
                     </a>
                     <ul class="dropdown-menu dropdown-menu-mini-cart">
                        <li>
                           <div class="widget_shopping_cart_content">
                              <ul class="cart_list product_list_widget">
                                 <?php foreach ($wishItems as $wi): ?>
                                    <li class="mini_cart_item">
                                       <a href="<?= base_url('welcome/single_product/'.(int) $wi->pdt_id) ?>">
                                          <img class="attachment-shop_thumbnail size-shop_thumbnail" src="<?= product_image_url($wi->pdt_image) ?>" alt=""><?= e($wi->pdt_name) ?>
                                       </a>
                                       <span class="amount"><?= money($wi->pdt_cost) ?></span>
                                    </li>
                                 <?php endforeach; ?>
                              </ul>
                              <?php if ( ! $wishItems): ?><p class="mini-cart-empty"><?= $first_name ? 'Your wishlist is empty.' : 'Sign in to use your wishlist.' ?></p><?php endif; ?>
                              <p class="buttons"><a class="button wc-forward" href="<?= base_url('welcome/wishlist') ?>">View Wishlist</a></p>
                           </div>
                        </li>
                     </ul>
                  </li>
               </ul>

               <!-- compare -->
               <ul class="navbar-mini-cart navbar-nav animate-dropdown nav pull-right flip">
                  <li class="nav-item dropdown">
                     <a href="<?= base_url('welcome/compare') ?>" class="nav-link" data-toggle="dropdown" title="Compare">
                        <i class="ec ec-compare"></i>
                        <span class="cart-items-count count count-compare"><?= count($compareItems) ?: '' ?></span>
                     </a>
                     <ul class="dropdown-menu dropdown-menu-mini-cart">
                        <li>
                           <div class="widget_shopping_cart_content">
                              <ul class="cart_list product_list_widget">
                                 <?php foreach ($compareItems as $item): ?>
                                    <li class="mini_cart_item">
                                       <a href="<?= base_url('welcome/single_product/'.(int) $item->pdt_id) ?>">
                                          <img class="attachment-shop_thumbnail size-shop_thumbnail" src="<?= product_image_url($item->pdt_image) ?>" alt=""><?= e($item->pdt_name) ?>
                                       </a>
                                       <span class="amount"><?= money($item->pdt_cost) ?></span>
                                    </li>
                                 <?php endforeach; ?>
                              </ul>
                              <?php if ( ! $compareItems): ?><p class="mini-cart-empty"><?= $first_name ? 'No products to compare yet.' : 'Sign in to compare products.' ?></p><?php endif; ?>
                              <p class="buttons"><a class="button wc-forward" href="<?= base_url('welcome/compare') ?>">View Compare</a></p>
                           </div>
                        </li>
                     </ul>
                  </li>
               </ul>
            </div>
         </div>

         <!-- mobile header -->
         <div class="container hidden-lg-up">
            <div class="handheld-header">
               <div class="handheld-navigation-wrapper">
                  <div class="handheld-navbar-toggle-buttons clearfix">
                     <button class="navbar-toggler navbar-toggle-hamburger hidden-lg-up pull-right flip" type="button" aria-label="Menu"><i class="fa fa-bars" aria-hidden="true"></i></button>
                     <button class="navbar-toggler navbar-toggle-close hidden-lg-up pull-right flip" type="button" aria-label="Close menu"><i class="ec ec-close-remove"></i></button>
                  </div>
                  <div class="handheld-navigation hidden-lg-up" id="default-hh-header">
                     <span class="ehm-close">Close</span>
                     <ul class="store-nav-mobile">
                        <li><a href="<?= base_url() ?>">Home</a></li>
                        <li><a href="<?= base_url('welcome/shop') ?>">Shop all</a></li>
                        <?php foreach ($nav_brands as $brand): ?>
                           <li><a href="<?= base_url('welcome/shop?brand='.rawurlencode($brand->brand_name)) ?>"><?= e($brand->brand_name) ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="<?= base_url('welcome/cart') ?>">Cart<?= $cart_count ? ' ('.$cart_count.')' : '' ?></a></li>
                        <li><a href="<?= base_url('welcome/wishlist') ?>">Wishlist</a></li>
                        <li><a href="<?= base_url('welcome/track_order') ?>">Track your order</a></li>
                        <?php if ($first_name): ?>
                           <li><a href="<?= base_url('welcome/user_account') ?>">My account</a></li>
                           <li><a href="<?= base_url('welcome/user_logout') ?>">Log out</a></li>
                        <?php else: ?>
                           <li><a href="<?= base_url('welcome/signIn') ?>">Log in / Register</a></li>
                        <?php endif; ?>
                     </ul>
                  </div>
               </div>
               <div class="site-branding">
                  <a href="<?= base_url() ?>" class="header-logo-link"><img src="<?= asset_url() ?>images/it_logo.png" alt="<?= e($shop_name) ?>" style="height:50px;width:auto"></a>
               </div>
               <div class="handheld-header-links">
                  <a href="<?= base_url('welcome/cart') ?>" class="pull-right flip" style="font-size:22px;position:relative"><i class="ec ec-shopping-bag"></i><?php if ($cart_count): ?> <small><?= $cart_count ?></small><?php endif; ?></a>
               </div>
               <form class="navbar-search" method="get" action="<?= base_url('welcome/search_products') ?>" style="margin-top:10px">
                  <div class="input-group">
                     <input type="text" name="keyword" class="form-control search-field" value="<?= e($this->input->get('keyword')) ?>" placeholder="Search for products" />
                     <div class="input-group-btn"><button type="submit" class="btn btn-secondary" aria-label="Search"><i class="ec ec-search"></i></button></div>
                  </div>
               </form>
            </div>
         </div>
      </header>
      <!-- #masthead -->

      <nav class="navbar navbar-primary navbar-full hidden-md-down">
         <div class="container">
            <ul class="store-nav">
               <li class="<?= ($page === NULL || $page === 'index') ? 'active' : '' ?>"><a href="<?= base_url() ?>"><i class="fa fa-home"></i> Home</a></li>
               <li class="<?= ($page === 'shop' && $active_brand === '') ? 'active' : '' ?>"><a href="<?= base_url('welcome/shop') ?>">Shop all</a></li>
               <?php foreach ($nav_brands as $brand): ?>
                  <li class="<?= ($page === 'shop' && $active_brand === $brand->brand_name) ? 'active' : '' ?>"><a href="<?= base_url('welcome/shop?brand='.rawurlencode($brand->brand_name)) ?>"><?= e($brand->brand_name) ?></a></li>
               <?php endforeach; ?>
               <li class="highlight"><a href="<?= base_url('welcome/shop?sort=price_asc') ?>">Deals</a></li>
            </ul>
         </div>
      </nav>

      <?php if ($messages): ?>
         <div class="container store-alerts">
            <?php foreach ($messages as $m): if (empty($m['text'])) continue; ?>
               <div class="store-alert store-alert-<?= e($m['type']) ?>"><?= e($m['text']) ?></div>
            <?php endforeach; ?>
         </div>
      <?php endif; ?>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5f8f66dafd4ff5477ea791e1/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
