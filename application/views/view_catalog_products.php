<!--Catalog compact heading-->
<div class="catalog-heading-bar">
	<div class="container">
		<p class="catalog-heading-meta"><a href="<?php echo base_url(); ?>products"><?php echo defined('PRODUCTS') ? PRODUCTS : 'All categories'; ?></a></p>
		<h1><?php echo htmlspecialchars($catalog_category['name']); ?></h1>
	</div>
</div>

<div class="service-page pt_40 pb_90">
	<div class="container">
		<div class="row">
			<?php
			if (empty($catalog_products)) {
				echo '<div class="col-12"><p>No products in this category yet.</p></div>';
			}
			foreach ($catalog_products as $row) {
				$href = base_url() . 'product/' . rawurlencode($row['slug']);
				$primary = pk($row, 'primary_image');
				$bg = !empty($primary)
					? 'background-image: url(' . base_url() . 'public/uploads/' . htmlspecialchars($primary) . ')'
					: 'background: #e8e8e8';
				?>
				<div class="col-lg-4 col-md-6">
					<div class="services-item effect-item">
						<a href="<?php echo $href; ?>" class="image-effect">
							<div class="services-photo" style="<?php echo $bg; ?>"></div>
						</a>
						<div class="services-text">
							<h3><a href="<?php echo $href; ?>"><?php echo htmlspecialchars($row['name']); ?></a></h3>
							<p><?php echo nl2br(htmlspecialchars(pk($row, 'short_description'))); ?></p>
							<?php if ($row['base_price'] !== null && $row['base_price'] !== ''): ?>
								<p><strong>$<?php echo number_format((float) $row['base_price'], 2); ?></strong></p>
							<?php endif; ?>
							<div class="button-bn">
								<a href="<?php echo $href; ?>">Contact Us <i class="fa fa-chevron-circle-right"></i></a>
							</div>
						</div>
					</div>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</div>
