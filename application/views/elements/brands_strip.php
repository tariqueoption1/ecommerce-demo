<?php $strip_brands = isset($brands) ? $brands : array(); ?>
<?php if ($strip_brands): ?>
<section class="brands-section">
	<div class="container">
		<h2 class="sr-only">Our Brands</h2>
		<div class="brands-strip">
			<?php foreach ($strip_brands as $b): ?>
				<a href="<?= base_url('welcome/shop?brand='.rawurlencode($b->brand_name)) ?>" title="<?= e($b->brand_name) ?>">
					<img src="<?= brand_image_url($b->brand_image) ?>" alt="<?= e($b->brand_name) ?>" loading="lazy"
					     onerror="this.style.display='none';this.nextElementSibling.style.fontSize='18px';this.nextElementSibling.style.fontWeight='700'">
					<span><?= e($b->brand_name) ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>
