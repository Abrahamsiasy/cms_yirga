<?php
if (!$this->session->userdata('id')) {
	redirect(base_url() . 'admin');
}
$vars_dec = json_decode(isset($variations_json) ? $variations_json : '[]', true);
if (!is_array($vars_dec)) {
	$vars_dec = array();
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Edit Catalog Product</h1>
	</div>
	<div class="content-header-right">
		<a href="<?php echo base_url(); ?>admin/catalog_product" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<?php echo form_open_multipart(base_url() . 'admin/catalog_product/edit/' . $product['catalog_product_id'], array('class' => 'form-horizontal')); ?>
				<div class="box box-info">
					<div class="box-body">
						<div class="form-group">
							<label class="col-sm-2 control-label">Name *</label>
							<div class="col-sm-6"><input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required></div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Slug</label>
							<div class="col-sm-6"><input type="text" class="form-control" name="slug" value="<?php echo htmlspecialchars($product['slug']); ?>"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Category *</label>
							<div class="col-sm-4">
								<select name="catalog_category_id" class="form-control select2" required>
									<?php foreach ($categories as $c): ?>
										<option value="<?php echo $c['catalog_category_id']; ?>" <?php echo ((int) $product['catalog_category_id'] === (int) $c['catalog_category_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['name'] . ' (' . $c['lang_name'] . ')'); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Brand</label>
							<div class="col-sm-4">
								<select name="catalog_brand_id" class="form-control select2">
									<option value="">—</option>
									<?php foreach ($brands as $b): ?>
										<option value="<?php echo $b['catalog_brand_id']; ?>" <?php echo ($product['catalog_brand_id'] && (int) $product['catalog_brand_id'] === (int) $b['catalog_brand_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($b['name'] . ' (' . $b['lang_name'] . ')'); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Language *</label>
							<div class="col-sm-2">
								<select name="lang_id" class="form-control select2" required>
									<?php foreach ($all_lang as $row): ?>
										<option value="<?php echo $row['lang_id']; ?>" <?php echo ((int) $product['lang_id'] === (int) $row['lang_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($row['lang_name']); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Short description</label>
							<div class="col-sm-8"><textarea class="form-control" name="short_description" style="height:100px;"><?php echo htmlspecialchars(pk($product, 'short_description')); ?></textarea></div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Full description</label>
							<div class="col-sm-8"><textarea class="form-control editor" name="description"><?php echo $product['description']; ?></textarea></div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Base price</label>
							<div class="col-sm-2"><input type="number" step="0.01" class="form-control" name="base_price" value="<?php echo $product['base_price'] !== null ? htmlspecialchars($product['base_price']) : ''; ?>"></div>
						</div>

						<h3>Current images</h3>
						<?php foreach ($product_images as $im): ?>
							<div class="form-group">
								<div class="col-sm-offset-2 col-sm-8">
									<img src="<?php echo base_url(); ?>public/uploads/<?php echo $im['filename']; ?>" style="max-height:80px;vertical-align:middle;margin-right:10px;">
									<label><input type="checkbox" name="delete_image[]" value="<?php echo (int) $im['catalog_product_image_id']; ?>"> Delete</label>
									<label style="margin-left:15px;">Sort <input type="number" name="image_sort[<?php echo (int) $im['catalog_product_image_id']; ?>]" value="<?php echo (int) $im['sort_order']; ?>" style="width:60px;"></label>
								</div>
							</div>
						<?php endforeach; ?>

						<h3 class="seo-info">Add more photos</h3>
						<div class="form-group">
							<label class="col-sm-2 control-label">Add photos</label>
							<div class="col-sm-6" style="padding-top:5px">
								<table id="PhotosTable" style="width:100%;">
									<tbody>
										<tr>
											<td>
												<div class="upload-btn">
													<input type="file" name="photos[]">
												</div>
											</td>
											<td style="width:28px;"><a href="javascript:void()" class="Delete btn btn-danger btn-xs">X</a></td>
										</tr>
									</tbody>
								</table>
							</div>
							<div class="col-sm-2" style="padding-top:5px">
								<input type="button" id="btnAddNew" value="Add Item" style="margin-bottom:10px;border:0;color: #fff;font-size: 14px;border-radius:3px;" class="btn btn-warning btn-xs">
							</div>
							<div class="col-sm-10 col-sm-offset-2">
								<p class="help-block">Same as Portfolio: optional extra rows (jpg, jpeg, gif, png).</p>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">OG image</label>
							<div class="col-sm-8">
								<?php if (!empty($product['og_image'])): ?>
									<p><img src="<?php echo base_url(); ?>public/uploads/<?php echo $product['og_image']; ?>" style="max-height:60px;"></p>
								<?php endif; ?>
								<input type="file" name="og_image"> replace optional
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Status</label>
							<div class="col-sm-2">
								<select name="status" class="form-control">
									<option value="Active" <?php echo $product['status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
									<option value="Inactive" <?php echo $product['status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
								</select>
							</div>
						</div>
						<h3 class="seo-info">SEO</h3>
						<div class="form-group">
							<label class="col-sm-2 control-label">Meta Title</label>
							<div class="col-sm-6"><input type="text" class="form-control" name="meta_title" value="<?php echo htmlspecialchars(pk($product, 'meta_title')); ?>"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Meta Keywords</label>
							<div class="col-sm-8"><input type="text" class="form-control" name="meta_keywords" value="<?php echo htmlspecialchars(pk($product, 'meta_keywords')); ?>"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Meta Description</label>
							<div class="col-sm-8"><textarea class="form-control" name="meta_description" style="height:80px;"><?php echo htmlspecialchars(pk($product, 'meta_description')); ?></textarea></div>
						</div>

						<h3 class="seo-info">Variations</h3>
						<div id="attr-wrap" class="col-sm-offset-2 col-sm-10">
							<?php
							$a = 0;
							foreach ($vars_dec as $attr) {
								$label = isset($attr['type']) ? $attr['type'] : '';
								$options = isset($attr['options']) && is_array($attr['options']) ? $attr['options'] : array();
								?>
								<div class="panel panel-default attr-block" style="margin-bottom:15px" data-idx="<?php echo $a; ?>">
									<div class="panel-heading clearfix">Attribute <button type="button" class="btn btn-xs btn-danger pull-right rm-attr">Remove</button></div>
									<div class="panel-body">
										<div class="form-group">
											<label>Label (e.g. Size)</label>
											<input class="form-control" name="attr_label[]" value="<?php echo htmlspecialchars($label); ?>">
										</div>
										<table class="table table-bordered">
											<thead><tr><th>Value</th><th>Price adjust</th><th>Stock note</th><th></th></tr></thead>
											<tbody class="opt-body">
												<?php foreach ($options as $opt): ?>
													<tr>
														<td><input class="form-control" name="opt_value[<?php echo $a; ?>][]" value="<?php echo htmlspecialchars(isset($opt['value']) ? $opt['value'] : ''); ?>"></td>
														<td><input class="form-control" name="opt_price_adj[<?php echo $a; ?>][]" value="<?php echo htmlspecialchars(isset($opt['price_adjustment']) ? $opt['price_adjustment'] : '0'); ?>"></td>
														<td><input class="form-control" name="opt_stock_note[<?php echo $a; ?>][]" value="<?php echo htmlspecialchars(isset($opt['stock_note']) ? $opt['stock_note'] : ''); ?>"></td>
														<td><button type="button" class="btn btn-xs btn-default rm-opt">×</button></td>
													</tr>
												<?php endforeach; ?>
											</tbody>
										</table>
										<button type="button" class="btn btn-xs btn-primary add-opt">Add option</button>
									</div>
								</div>
								<?php
								$a++;
							}
							?>
						</div>
						<div class="form-group">
							<div class="col-sm-offset-2 col-sm-10">
								<button type="button" class="btn btn-default" id="add-attr">Add attribute</button>
							</div>
						</div>

						<div class="form-group">
							<label class="col-sm-2 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success" name="form1">Update</button>
							</div>
						</div>
					</div>
				</div>
			<?php echo form_close(); ?>
		</div>
	</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var attrIdx = <?php echo max(count($vars_dec), 0); ?>;
	function optRow(aidx) {
		return '<tr><td><input class="form-control" name="opt_value['+aidx+'][]"></td><td><input class="form-control" name="opt_price_adj['+aidx+'][]" value="0"></td><td><input class="form-control" name="opt_stock_note['+aidx+'][]"></td><td><button type="button" class="btn btn-xs btn-default rm-opt">×</button></td></tr>';
	}
	function attrBlock(idx) {
		return '<div class="panel panel-default attr-block" style="margin-bottom:15px" data-idx="'+idx+'">' +
			'<div class="panel-heading clearfix">Attribute <button type="button" class="btn btn-xs btn-danger pull-right rm-attr">Remove</button></div>' +
			'<div class="panel-body">' +
			'<div class="form-group"><label>Label (e.g. Size)</label><input class="form-control" name="attr_label[]"></div>' +
			'<table class="table table-bordered"><thead><tr><th>Value</th><th>Price adjust</th><th>Stock note</th><th></th></tr></thead><tbody class="opt-body"></tbody></table>' +
			'<button type="button" class="btn btn-xs btn-primary add-opt">Add option</button></div></div>';
	}
	var wrap = document.getElementById('attr-wrap');
	var btnAdd = document.getElementById('add-attr');
	if (btnAdd && wrap) {
		btnAdd.addEventListener('click', function() {
			var idx = attrIdx++;
			var div = document.createElement('div');
			div.innerHTML = attrBlock(idx).trim();
			var block = div.firstElementChild;
			if (block) {
				wrap.appendChild(block);
				var tbody = block.querySelector('.opt-body');
				if (tbody) tbody.insertAdjacentHTML('beforeend', optRow(idx));
			}
		});
	}
	document.addEventListener('click', function(e) {
		if (e.target.classList.contains('add-opt')) {
			var panel = e.target.closest('.attr-block');
			if (!panel) return;
			var idx = panel.getAttribute('data-idx');
			var tbody = panel.querySelector('.opt-body');
			if (tbody) tbody.insertAdjacentHTML('beforeend', optRow(idx));
		}
		if (e.target.classList.contains('rm-opt')) {
			var tr = e.target.closest('tr');
			if (tr && tr.parentNode) tr.parentNode.removeChild(tr);
		}
		if (e.target.classList.contains('rm-attr')) {
			var b = e.target.closest('.attr-block');
			if (b && b.parentNode) b.parentNode.removeChild(b);
		}
	});
});
</script>
