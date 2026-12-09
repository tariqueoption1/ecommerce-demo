<div id="page" class="hfeed site">
      <a class="skip-link screen-reader-text" href="#site-navigation">Skip to navigation</a>
      <a class="skip-link screen-reader-text" href="#content">Skip to content</a>
      <div id="content" class="site-content" tabindex="-1">
         <div class="container">
            <div id="primary" class="content-area">
               <main id="main" class="site-main">
                  <div class="home-v1-slider" >
                     <!-- ========================================== SECTION – HERO : END========================================= -->
                     <div id="owl-main" class="owl-carousel owl-inner-nav owl-ui-sm">
                        <?php if (!empty($top_products)) { ?>
                        <?php foreach ($top_products as $key => $tp) { ?>
                        <div class="item" style="background-image: url(<?php echo asset_url();?>images/products/<?php echo $tp->pdt_image?>);">
                           <div class="container">
                              <div class="row">
                                 <div class="col-md-offset-3 col-md-5">
                                    <div class="caption vertical-center text-left">
                                       <div class="hero-1 fadeInDown-1" style="color: yellow;">
                                          <?php echo e($tp->pdt_name); ?>
                                       </div>
                                       <div class="hero-v2-price fadeInDown-3" style="color: green;">
                                          from <br><?php echo money($tp->new_pdt_cost); ?><span></span>
                                       </div>
                                       <div class="hero-action-btn fadeInDown-4">
                                          <a href="<?php echo base_url().'welcome/single_product/'.$tp->id; ?>" class="big le-button ">Start Buying</a>
                                       </div>
                                    </div>
                                    <!-- /.caption -->
                                 </div>
                              </div>
                           </div>
                           <!-- /.container -->
                        </div>
                        <!-- /.item -->
                        <?php  } } ?>
                     </div>
                       <!-- /.owl-carousel -->
                     <!-- ========================================= SECTION – HERO : END ========================================= -->
                  </div>
                  <!-- /.home-v1-slider -->
                  <div class="home-v1-ads-block animate-in-view fadeIn animated" data-animation="fadeIn">
                     <div class="ads-block row">
                        <div class="ad col-xs-12 col-sm-4">
                           <div class="media">
                              <div class="media-left media-middle">
                                <iframe width="100%" height="200" loading="lazy" src="https://www.youtube.com/embed/cnXapYkboRQ" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                              </div>
                              <!-- <div class="media-body media-middle">
                                 <div class="ad-text">
                                    Catch Big <br><strong>Deals</strong> on the <br>Cameras
                                 </div>
                                 <div class="ad-action">
                                    <a href="#">Shop now</a>
                                 </div>
                              </div> -->
                           </div>
                        </div>
                        <div class="ad col-xs-12 col-sm-4">
                           <div class="media">
                              <div class="media-left media-middle">
                                 <iframe width="100%" height="200" loading="lazy" src="https://www.youtube.com/embed/65JrtwtTOdc" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                              </div>
                             <!--  <div class="media-body media-middle">
                                 <div class="ad-text">
                                    Tablets,<br> Smartphones<br> <strong>and more</strong>
                                 </div>
                                 <div class="ad-action">
                                    <a href="#"><span class="upto"><span class="prefix">Upto</span><span class="value">70</span><span class="suffix"></span></span></a>
                                 </div>
                              </div> -->
                           </div>
                        </div>
                        <div class="ad col-xs-12 col-sm-4">
                           <div class="media">
                              <div class="media-left media-middle">
                                 <iframe width="100%" height="200" loading="lazy" src="https://www.youtube.com/embed/hs1HoLs4SD0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                              </div>
                              <!-- <div class="media-body media-middle">
                                 <div class="ad-text">
                                    Shop the <br><strong>Hottest</strong><br> Products
                                 </div>
                                 <div class="ad-action">
                                    <a href="#">Shop now</a>
                                 </div>
                              </div> -->
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="home-v1-deals-and-tabs deals-and-tabs row animate-in-view fadeIn animated" data-animation="fadeIn">
                     <div class="deals-block col-lg-4">
                        <section class="section-onsale-product">
<?php
   // Deal of the day: the special-offer product with the biggest saving
   $deal = NULL; $best_save = 0;
   foreach ((array) $special_offer_products as $sop) {
      $save = to_price($sop->old_pdt_cost) - to_price($sop->new_pdt_cost);
      if ($deal === NULL || $save > $best_save) { $deal = $sop; $best_save = $save; }
   }
?>
                           <header>
                              <h2 class="h1">Deal of the Day</h2>
                              <?php if ($best_save > 0): ?>
                              <div class="savings">
                                 <span class="savings-text">Save <span class="amount"><?php echo money($best_save); ?></span></span>
                              </div>
                              <?php endif; ?>
                           </header>
                           <div class="onsale-products">
                              <div class="onsale-product">
                                 <?php if ($deal): ?>
                                 <a href="<?php echo base_url('welcome/single_product/'.$deal->id); ?>">
                                    <div class="product-thumbnail">
                                       <img class="wp-post-image" src="<?php echo product_image_url($deal->pdt_image); ?>" alt="<?php echo e($deal->pdt_name); ?>">
                                    </div>
                                    <h3><?php echo e($deal->pdt_name); ?></h3>
                                 </a>
                                 <span class="price">
                                    <span class="electro-price">
                                       <ins><span class="amount"><?php echo money($deal->new_pdt_cost); ?></span></ins>
                                       <?php if (discount_percent($deal->old_pdt_cost, $deal->new_pdt_cost)): ?><del><span class="amount"><?php echo money($deal->old_pdt_cost); ?></span></del><?php endif; ?>
                                    </span>
                                 </span>
                                 <div class="deal-progress">
                                    <div class="deal-stock">
                                       <span class="stock-available">Available: <strong><?php echo (int) $deal->pdt_stk; ?></strong></span>
                                    </div>
                                 </div>
                                 <div class="deal-countdown-timer">
                                    <div class="marketing-text text-xs-center">Hurry up! Offer ends in:</div>
                                    <div id="deal-countdown" class="countdown"></div>
                                    <script>
                                       (function () {
                                          var el = document.getElementById('deal-countdown');
                                          function pad(n) { return n < 10 ? '0' + n : n; }
                                          function tick() {
                                             var now = new Date(), end = new Date(now); end.setHours(24, 0, 0, 0);
                                             var s = Math.max(0, Math.floor((end - now) / 1000));
                                             var h = Math.floor(s / 3600), m = Math.floor(s % 3600 / 60), sec = s % 60;
                                             el.innerHTML = '<span class="hours"><span class="value">' + pad(h) + '</span><b>Hours</b></span>'
                                                + '<span class="minutes"><span class="value">' + pad(m) + '</span><b>Mins</b></span>'
                                                + '<span class="seconds"><span class="value">' + pad(sec) + '</span><b>Secs</b></span>';
                                          }
                                          tick(); setInterval(tick, 1000);
                                       })();
                                    </script>
                                 </div>
                                 <?php else: ?>
                                    <p>No special offers right now. <a href="<?php echo base_url('welcome/shop'); ?>">Browse all products</a>.</p>
                                 <?php endif; ?>
                              </div>
                           </div>
                        </section>
                        <!-- /.section-onsale-product -->
                     </div>
                     <!-- /.col -->
                     <div class="tabs-block col-lg-8">
                        <div class="products-carousel-tabs">
                           <ul class="nav nav-inline">
                              <li class="nav-item"><a class="nav-link active" href="#tab-products-1" data-toggle="tab">Featured</a></li>
                              <li class="nav-item"><a class="nav-link" href="#tab-products-2" data-toggle="tab">Best Selling</a></li>
                           </ul>
                           <div class="tab-content">
                              <div class="tab-pane active" id="tab-products-1" role="tabpanel">
                                 <div class="woocommerce columns-3">
                                  
                                    <ul class="products columns-3">
                                       <?php if (!empty($featured_products)): ?>
                                                <?php foreach ($featured_products as $fp): ?>
                                       
                                       <li class="product">
                                          <div class="product-outer">
                                             <div class="product-inner">
                                                <a href="<?php echo base_url().'welcome/single_product/'.$fp->id; ?>">
                                                   <h3><?php echo e($fp->pdt_name); ?></h3>
                                                   <div class="product-thumbnail">
                                                      <img src="<?php echo asset_url();?>images/products/<?php echo $fp->pdt_image?>" class="img-responsive" alt=""  >
                                                   </div>
                                                </a>
                                                <div class="price-add-to-cart">
                                                   <span class="price">
                                                   <span class="electro-price">
                                                   <ins><span class="amount"><?php echo money($fp->new_pdt_cost); ?></span></ins>
                                                   <?php if (discount_percent($fp->old_pdt_cost, $fp->new_pdt_cost)): ?><del><span class="amount"><?php echo money($fp->old_pdt_cost); ?></span></del><?php endif; ?>
                                                   <span class="amount"> </span>
                                                   </span>
                                                   </span>
                                                   <a rel="nofollow" href="#" id="add_to_cart_item" class="button add_to_cart_button" data-productid="<?php echo $fp->id; ?>">Add to cart</a>
                                                </div>
                                                <!-- /.price-add-to-cart -->
                                                <div class="hover-area">
                                                   <div class="action-buttons">
                                                      <a href="#" rel="nofollow" class="add_to_wishlist" data-productidwish="<?php echo $fp->id; ?>" > Wishlist</a>
                                                      <a href="#" rel="nofollow" class="add_to_compare add-to-compare-link" data-productidcompare="<?php echo $fp->id; ?>" >Compare</a>
                                                      
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- /.product-inner -->
                                          </div>
                                          <!-- /.product-outer -->
                                       </li>
                                       <?php  endforeach; endif;?>

                                       <!-- /.products -->
                                    </ul>

                                 </div>
                              </div>
                              <div class="tab-pane" id="tab-products-2" role="tabpanel">
                                 <div class="woocommerce columns-3">
                                    <ul class="products columns-3">
                                       <?php if (!empty($best_selling)) { ?>
                                       <?php foreach ($best_selling as $key => $bs) { ?>
                                       <li class="product">
                                          <div class="product-outer">
                                             <div class="product-inner">
                                                <a href="<?php echo base_url().'welcome/single_product/'.$bs->id; ?>">
                                                   <h3><?php echo e($bs->pdt_name); ?></h3>
                                                   <div class="product-thumbnail">
                                                      <img data-echo="<?php echo asset_url();?>images/products/<?php echo $bs->pdt_image?>" src="<?php echo asset_url(); ?>images/blank.gif" alt="" >
                                                   </div>
                                                </a>
                                                <div class="price-add-to-cart">
                                                   <span class="price">
                                                   <span class="electro-price">
                                                   <ins><span class="amount"><?php echo money($bs->new_pdt_cost); ?></span></ins>
                                                   <?php if (discount_percent($bs->old_pdt_cost, $bs->new_pdt_cost)): ?><del><span class="amount"><?php echo money($bs->old_pdt_cost); ?></span></del><?php endif; ?>
                                                   </span>
                                                   </span>
                                                   <a rel="nofollow" href="#" id="add_to_cart_item" class="button add_to_cart_button" data-productid="<?php echo $bs->id; ?>">Add to cart</a>
                                                </div>
                                                <!-- /.price-add-to-cart -->
                                                <div class="hover-area">
                                                   <div class="action-buttons">
                                                      <a href="#" rel="nofollow" class="add_to_wishlist" data-productidwish="<?php echo $bs->id; ?>" > Wishlist</a>
                                                      <a href="#" rel="nofollow" class="add_to_compare add-to-compare-link" data-productidcompare="<?php echo $bs->id; ?>" >Compare</a>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- /.product-inner -->
                                          </div>
                                          <!-- /.product-outer -->
                                       </li>
                                       <?php  } }?>
                                    </ul>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- /.tabs-block -->
                  </div>
                  <!-- /.deals-and-tabs -->
                  <!-- ============================================================= 2-1-2 Product Grid ============================================================= -->
                  <section class="products-carousel-tabs animate-in-view fadeIn animated" data-animation="fadeIn">
                     <h2 class="sr-only">Product Carousel Tabs</h2>
                     <ul class="nav nav-inline text-xs-left" >
                        <?php foreach ($brands as $key => $brand): ?>
                        <li class="nav-item" >
                           <a class="nav-link <?php echo $key == 0 ? 'active':'';?>" href="#brand<?php echo $brand->id; ?>" data-toggle="tab"><?php echo e($brand->brand_name); ?></a>
                        </li>
                        <?php  endforeach; ?>  
                     </ul>
                     <!-- /.nav -->
                     <div class="tab-content">
                        <?php foreach ($brands as $key => $brand): ?>
                        <div class="tab-pane <?php echo $key == 0 ? 'active':'';?>" id="brand<?php echo $brand->id; ?>" role="tabpanel">
                           <div class="columns-6">
                              <ul class="products exclude-auto-height products-6">
                                 <?php foreach($products as $pdt): if($brand->id == $pdt->brand_id): ?>
                                 <li class="product">
                                    <div class="product-outer">
                                       <div class="product-inner">
                                          <span class="loop-product-categories"><a href="<?php echo base_url().'welcome/single_product/'.$pdt->id; ?>" rel="tag"></a></span>
                                          <a href="<?php echo base_url().'welcome/single_product/'.$pdt->id; ?>">
                                             <h3><?php echo e($pdt->pdt_name); ?></h3>
                                             <div class="product-thumbnail">
                                                <img data-echo="<?php echo asset_url();?>images/products/<?php echo $pdt->pdt_image?>" src="<?php echo asset_url(); ?>images/blank.gif" alt="" >
                                             </div>
                                          </a>
                                          <div class="price-add-to-cart">
                                             <span class="price">
                                             <span class="electro-price">
                                             <ins><span class="amount"><?php echo money($pdt->new_pdt_cost); ?></span></ins>
                                             <?php if (discount_percent($pdt->old_pdt_cost, $pdt->new_pdt_cost)): ?><del><span class="amount"><?php echo money($pdt->old_pdt_cost); ?></span></del><?php endif; ?>
                                             </span>
                                             </span>
                                             <a rel="nofollow" href="#" id="add_to_cart_item" class="button add_to_cart_button" data-productid="<?php echo $pdt->id; ?>">Add to cart</a>
                                          </div>
                                          <!-- /.price-add-to-cart -->
                                          <div class="hover-area">
                                             <div class="action-buttons">
                                                <a href="#" rel="nofollow" class="add_to_wishlist" data-productidwish="<?php echo $pdt->id; ?>" > Wishlist</a>
                                                 <a href="#" rel="nofollow" class="add_to_compare add-to-compare-link" data-productidcompare="<?php echo $pdt->id; ?>" >Compare</a>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </li>
                                 <?php endif;  endforeach; ?>
                              </ul>
                           </div>
                        </div>
                        <?php endforeach; ?>   
                     </div>
                     <div class="clearfix"> </div>

                     <!-- /.tab-content -->
                  </section>
                  <!-- ============================================================= 2-1-2 Product Grid : End============================================================= -->
                  <section class="section-product-cards-carousel animate-in-view fadeIn animated" data-animation="fadeIn">
                     <header>
                        <h2 class="h1">Best Sellers</h2>
                        <ul class="nav nav-inline">
                           <li class="nav-item active"><span class="nav-link">Top 20</span></li>
                        </ul>
                     </header>
                     <div id="home-v1-product-cards-careousel">
                        <div class="woocommerce home-v1-product-cards-carousel product-cards-carousel owl-carousel">
                           <ul class="products">
                              <?php if(!empty($top_twenty_products)): ?>
                                 <?php foreach ($top_twenty_products as  $ttp):?> 
                              <li class="product product-card ">
                                 <div class="product-outer">
                                    <div class="media product-inner">
                                       <a class="media-left" href="<?php echo base_url().'welcome/single_product/'.$ttp->id; ?>" title="Pendrive USB 3.0 Flash 64 GB">
                                       <img class="media-object wp-post-image img-responsive" src="<?php echo asset_url(); ?>images/blank.gif" data-echo="<?php echo asset_url();?>images/products/<?php echo $ttp->pdt_image?>" alt="">
                                       </a>
                                       <div class="media-body">
                                          <span class="loop-product-categories">
                                          <a href="<?php echo base_url('welcome/shop?brand='.rawurlencode($ttp->brand_name)); ?>" rel="tag"><?php echo e($ttp->brand_name); ?></a>
                                          </span>
                                          <a href="<?php echo base_url(); ?>welcome/single_product/<?php echo $ttp->id; ?>">
                                             <h3><?php echo e($ttp->pdt_name); ?></h3>
                                          </a>
                                          <div class="price-add-to-cart">
                                             <span class="price">
                                             <span class="electro-price">
                                             <ins><span class="amount"><?php echo money($ttp->new_pdt_cost); ?></span></ins>
                                             <?php if (discount_percent($ttp->old_pdt_cost, $ttp->new_pdt_cost)): ?><del><span class="amount"><?php echo money($ttp->old_pdt_cost); ?></span></del><?php endif; ?>
                                             </span>
                                             </span>
                                             <a rel="nofollow" href="#" id="add_to_cart_item" class="button add_to_cart_button" data-productid="<?php echo $ttp->id; ?>">Add to cart</a>
                                          </div>
                                          <!-- /.price-add-to-cart -->
                                          <div class="hover-area">
                                             <div class="action-buttons">
                                                <a href="#" rel="nofollow" class="add_to_wishlist" data-productidwish="<?php echo $ttp->id; ?>" > Wishlist</a>
                                                 <a href="#" rel="nofollow" class="add_to_compare add-to-compare-link" data-productidcompare="<?php echo $ttp->id; ?>" >Compare</a>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- /.product-inner -->
                                 </div>
                                 <!-- /.product-outer -->
                              </li>
                           <?php endforeach; endif; ?>
                              <!-- /.products -->
                           </ul>
                        </div>
                     </div>
                     <!-- #home-v1-product-cards-careousel -->
                  </section>
                  <div class="home-v1-banner-block animate-in-view fadeIn animated" data-animation="fadeIn">
                     <div class="home-v1-fullbanner-ad fullbanner-ad" style="margin-bottom: 70px">
                        <a href="#"><img src="<?php echo asset_url(); ?>images/blank.gif" data-echo="<?php echo asset_url(); ?>images/banner/home-v1-banner.png" class="img-responsive" alt=""></a>
                     </div>
                  </div>
                  <!-- /.home-v1-banner-block -->
                  <section class="home-v1-recently-viewed-products-carousel section-products-carousel animate-in-view fadeIn animated" data-animation="fadeIn">
                     <header>
                        <h2 class="h1">Recently Added</h2>
                        <div class="owl-nav">
                           <a href="#products-carousel-prev" data-target="#recently-added-products-carousel" class="slider-prev"><i class="fa fa-angle-left"></i></a>
                           <a href="#products-carousel-next" data-target="#recently-added-products-carousel" class="slider-next"><i class="fa fa-angle-right"></i></a>
                        </div>
                     </header>
                     <div id="recently-added-products-carousel">
                        <div class="woocommerce columns-6">
                           <div class="products owl-carousel recently-added-products products-carousel columns-6">
                              <?php if(!empty($recently_added)): ?>
                                 <?php foreach ($recently_added as $ra): ?>
                                  
                              <div class="product">
                                 <div class="product-outer">
                                    <div class="product-inner">
                                       <span class="loop-product-categories"><a href="<?php echo base_url('welcome/shop?brand='.rawurlencode($ra->brand_name)); ?>" rel="tag"><?php echo e($ra->brand_name); ?></a></span>
                                       <a href="<?php echo base_url().'welcome/single_product/'.$ra->id; ?>">
                                          <h3><?php echo e($ra->pdt_name); ?></h3>
                                          <div class="product-thumbnail">
                                             <img src="<?php echo asset_url(); ?>images/blank.gif" data-echo="<?php echo asset_url();?>images/products/<?php echo $ra->pdt_image?>" class="img-responsive" alt="">
                                          </div>
                                       </a>
                                       <div class="price-add-to-cart">
                                          <span class="price">
                                                            <span class="electro-price">
                                                            <ins><span class="amount"><?php echo money($ra->new_pdt_cost); ?></span></ins>
                                                             <?php if (discount_percent($ra->old_pdt_cost, $ra->new_pdt_cost)): ?><del><span class="amount"><?php echo money($ra->old_pdt_cost); ?></span></del><?php endif; ?>
                                                             </span>
                                                             </span>
                                          <a rel="nofollow" href="#" id="add_to_cart_item" class="button add_to_cart_button" data-productid="<?php echo $ra->id; ?>">Add to cart</a>
                                       </div>
                                       <!-- /.price-add-to-cart -->
                                       <div class="hover-area">
                                          <div class="action-buttons">
                                              <a href="#" rel="nofollow" class="add_to_wishlist" data-productidwish="<?php echo $ra->id; ?>" > Wishlist</a>
                                             <a href="#" rel="nofollow" class="add_to_compare add-to-compare-link" data-productidcompare="<?php echo $ra->id; ?>" >Compare</a>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- /.product-inner -->
                                 </div>
                                 <!-- /.product-outer -->
                              </div>
                           <?php endforeach; endif; ?>
                              <!-- /.products -->
                           </div>
                        </div>
                     </div>
                  </section>
               </main>
               <!-- #main -->
            </div>
            <!-- #primary -->
         </div>
         <!-- .container -->
      </div>
      <!-- #content -->
      <?php $this->load->view('elements/brands_strip'); ?>
   </div>
   <!-- #page -->

