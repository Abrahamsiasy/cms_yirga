<!--Catalog compact heading-->
<div class="catalog-heading-bar">
	<div class="container">
		<h1><?php echo defined('PRODUCTS') ? PRODUCTS : 'Products'; ?></h1>
		<p class="catalog-heading-meta"><?php echo 'Browse categories'; ?></p>
	</div>
</div>

<div class="service-page pt_40 pb_90">
	<div class="container">
		<div class="row">
			<?php
			if (empty($catalog_categories)) {
				echo '<div class="col-12"><p>No categories available yet.</p></div>';
			}
			foreach ($catalog_categories as $row) {
				?>
				<div class="col-lg-4 col-md-6">
					<div class="services-item effect-item">
						<a href="<?php echo base_url(); ?>products/category/<?php echo rawurlencode($row['slug']); ?>" class="image-effect">
							<div class="services-photo" style="background-image: url(<?php echo base_url(); ?>public/uploads/<?php echo $row['image']; ?>)"></div>
						</a>
						<div class="services-text">
							<h3><a href="<?php echo base_url(); ?>products/category/<?php echo rawurlencode($row['slug']); ?>"><?php echo htmlspecialchars($row['name']); ?></a></h3>
							<p><?php
							$desc = strip_tags(pk($row, 'description'));
							echo nl2br(htmlspecialchars(strlen($desc) > 220 ? substr($desc, 0, 220) . '…' : $desc));
							?></p>
							<div class="button-bn">
								<a href="<?php echo base_url(); ?>products/category/<?php echo rawurlencode($row['slug']); ?>">View products <i class="fa fa-chevron-circle-right"></i></a>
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
