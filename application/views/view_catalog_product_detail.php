<?php
$p = $catalog_product;
$imgs = $catalog_product_images;
$vars = $catalog_variations;
?>
<!--Catalog compact heading-->
<div class="catalog-heading-bar">
	<div class="container">
		<p class="catalog-heading-meta">
			<a href="<?php echo base_url(); ?>products"><?php echo defined('PRODUCTS') ? PRODUCTS : 'Categories'; ?></a>
			<span class="catalog-heading-sep"> / </span>
			<a href="<?php echo base_url(); ?>products/category/<?php echo rawurlencode($p['category_slug']); ?>"><?php echo htmlspecialchars($p['category_name']); ?></a>
		</p>
		<h1><?php echo htmlspecialchars($p['name']); ?></h1>
	</div>
</div>

<div class="single-service-area pt_40 pb_90">
	<div class="container">
		<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
		<?php endif; ?>
		<?php if ($this->session->flashdata('error')): ?>
			<div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
		<?php endif; ?>

		<div class="row">
			<div class="col-lg-8">
				<div class="service-info">
					<?php if (count($imgs) > 0): ?>
					<div class="single-ser-carousel owl-carousel">
						<?php foreach ($imgs as $im): ?>
							<div class="event-photo-item">
								<img src="<?php echo base_url(); ?>public/uploads/<?php echo $im['filename']; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
							</div>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>

					<?php if (!empty($p['brand_name'])): ?>
						<p><strong>Brand:</strong> <?php echo htmlspecialchars($p['brand_name']); ?></p>
					<?php endif; ?>
					<?php if ($p['base_price'] !== null && $p['base_price'] !== ''): ?>
						<p class="catalog-price-display" data-base="<?php echo htmlspecialchars((float) $p['base_price']); ?>">
							<strong>From $<span id="catalog-price-amount"><?php echo number_format((float) $p['base_price'], 2); ?></span></strong>
							<span id="catalog-price-note" style="display:none;font-weight:normal;"></span>
						</p>
					<?php endif; ?>
					<div class="catalog-description"><?php echo $p['description']; ?></div>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="service-sidebar">
					<div class="service-sidebar-item headstyle">
						<h4>Contact</h4>
						<?php if (!empty($display_phone)): ?>
							<p class="catalog-sidebar-phone-wrap">
								<i class="fa fa-phone catalog-sidebar-icon"></i>
								<?php if (!empty($catalog_phone_tel)): ?>
									<a class="catalog-sidebar-phone-link" href="tel:<?php echo htmlspecialchars($catalog_phone_tel); ?>">
										<?php echo nl2br(htmlspecialchars($display_phone)); ?>
									</a>
								<?php else: ?>
									<span class="catalog-sidebar-phone-plain"><?php echo nl2br(htmlspecialchars($display_phone)); ?></span>
								<?php endif; ?>
							</p>
							<?php if (!empty($catalog_phone_tel)): ?>
								<p class="catalog-buy-wrap">
									<a href="tel:<?php echo htmlspecialchars($catalog_phone_tel); ?>" class="btn catalog-buy-now-btn">Buy now</a>
								</p>
							<?php endif; ?>
						<?php endif; ?>
						<?php if (!empty($display_email)): ?>
							<p class="catalog-sidebar-email-wrap">
								<i class="fa fa-envelope catalog-sidebar-icon"></i>
								<a class="catalog-sidebar-email-link" href="mailto:<?php echo htmlspecialchars($display_email); ?>"><?php echo htmlspecialchars($display_email); ?></a>
							</p>
						<?php endif; ?>
					</div>
					<div class="service-sidebar-item headstyle">
						<h4>Send inquiry</h4>
						<?php echo form_open(base_url() . 'catalog_product/send_inquiry', array('class' => '')); ?>
							<input type="hidden" name="product_slug" value="<?php echo htmlspecialchars($p['slug']); ?>">
							<input type="hidden" name="variation_summary" id="variation_summary" value="">

							<?php if (count($vars) > 0): ?>
								<?php
								foreach ($vars as $attr):
									$label = isset($attr['type']) ? $attr['type'] : '';
									$options = isset($attr['options']) && is_array($attr['options']) ? $attr['options'] : array();
									if ($label === '') {
										continue;
									}
									?>
									<div class="form-group">
										<label><?php echo htmlspecialchars($label); ?></label>
										<select name="variation_val[]" class="form-control variation-select" data-label="<?php echo htmlspecialchars($label); ?>" required>
											<option value="">Choose…</option>
											<?php foreach ($options as $opt): ?>
												<?php
												$val = isset($opt['value']) ? $opt['value'] : '';
												$adj = isset($opt['price_adjustment']) ? (float) $opt['price_adjustment'] : 0;
												?>
												<option value="<?php echo htmlspecialchars($val); ?>" data-adj="<?php echo htmlspecialchars($adj); ?>">
													<?php echo htmlspecialchars($val); ?>
													<?php if (isset($opt['stock_note']) && $opt['stock_note'] !== ''): ?>
														(<?php echo htmlspecialchars($opt['stock_note']); ?>)
													<?php endif; ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								<?php endforeach; ?>
							<?php endif; ?>

							<div class="form-group">
								<input type="text" class="form-control" name="name" placeholder="<?php echo NAME; ?>" value="" required>
							</div>
							<div class="form-group">
								<input type="email" class="form-control" name="email" placeholder="<?php echo EMAIL_ADDRESS; ?>" required>
							</div>
							<div class="form-group">
								<input type="text" class="form-control" name="phone" placeholder="<?php echo PHONE_NUMBER; ?>">
							</div>
							<div class="form-group">
								<textarea class="form-control" name="message" placeholder="<?php echo MESSAGE; ?>" rows="4" required></textarea>
							</div>

							<?php
							if (!empty($check_captcha['captcha_contact']) && $check_captcha['captcha_contact'] == 'Show' && $total_captcha > 0):
								$CI = &get_instance();
								$captcha_one = $CI->Model_contact->get_random_captcha();
								$r_serial = !empty($captcha_one['captcha_id']) ? $captcha_one['captcha_id'] : 0;
								if (!empty($captcha_one)):
									?>
									<div class="form-group">
										<div class="captcha-section-1">
											<?php echo $captcha_one['captcha_value1'] . ' ' . $captcha_one['captcha_symbol'] . ' ' . $captcha_one['captcha_value2'] . ' = '; ?>
										</div>
										<input type="hidden" name="r_serial" value="<?php echo $r_serial; ?>">
										<input type="text" class="form-control" name="captcha_input" placeholder="Captcha">
									</div>
									<?php
								endif;
							endif;
							?>

							<div class="form-button">
								<button type="submit" class="btn catalog-inquiry-submit" name="form_catalog_inquiry"><?php echo defined('CONTACT') ? CONTACT : (defined('CONTACT_US') ? CONTACT_US : 'Contact Us'); ?></button>
							</div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	function refreshSummary() {
		var parts = [];
		document.querySelectorAll('.variation-select').forEach(function(sel) {
			var lab = sel.getAttribute('data-label');
			var opt = sel.options[sel.selectedIndex];
			if (sel.value !== '' && lab) {
				parts.push(lab + ': ' + opt.text.replace(/\s+/g, ' ').trim());
			}
		});
		var h = document.getElementById('variation_summary');
		if (h) h.value = parts.join('; ');
		var baseEl = document.querySelector('.catalog-price-display');
		if (baseEl) {
			var base = parseFloat(baseEl.getAttribute('data-base'));
			if (!isNaN(base)) {
				var add = 0;
				document.querySelectorAll('.variation-select').forEach(function(sel) {
					var opt = sel.options[sel.selectedIndex];
					if (opt && opt.getAttribute('data-adj')) {
						add += parseFloat(opt.getAttribute('data-adj')) || 0;
					}
				});
				var total = base + add;
				var amt = document.getElementById('catalog-price-amount');
				if (amt) amt.textContent = total.toFixed(2);
				var note = document.getElementById('catalog-price-note');
				if (note) {
					if (add !== 0) {
						note.style.display = 'inline';
						note.textContent = ' (includes option adjustments)';
					} else {
						note.style.display = 'none';
					}
				}
			}
		}
	}
	document.querySelectorAll('.variation-select').forEach(function(sel) {
		sel.addEventListener('change', refreshSummary);
	});
	refreshSummary();
});
</script>
