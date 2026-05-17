<?php
if (!$this->session->userdata('id')) {
	redirect(base_url() . 'admin');
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Add Catalog Category</h1>
	</div>
	<div class="content-header-right">
		<a href="<?php echo base_url(); ?>admin/catalog_category" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<?php echo form_open_multipart(base_url() . 'admin/catalog_category/add', array('class' => 'form-horizontal')); ?>
				<div class="box box-info">
					<div class="box-body">
						<div class="form-group">
							<label class="col-sm-2 control-label">Name *</label>
							<div class="col-sm-6">
								<input type="text" class="form-control" name="name" required>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Slug</label>
							<div class="col-sm-6">
								<input type="text" class="form-control" name="slug" placeholder="Leave blank to auto-generate">
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Image *</label>
							<div class="col-sm-9">
								<input type="file" name="image" required> (jpg, jpeg, gif, png)
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Description</label>
							<div class="col-sm-8">
								<textarea class="form-control" name="description" style="height:120px;"></textarea>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Sort order</label>
							<div class="col-sm-2">
								<input type="number" class="form-control" name="sort_order" value="0">
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Status</label>
							<div class="col-sm-2">
								<select name="status" class="form-control">
									<option value="Active">Active</option>
									<option value="Inactive">Inactive</option>
								</select>
							</div>
						</div>
						<h3 class="seo-info">SEO</h3>
						<div class="form-group">
							<label class="col-sm-2 control-label">Meta Title</label>
							<div class="col-sm-6"><input type="text" class="form-control" name="meta_title"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Meta Keywords</label>
							<div class="col-sm-8"><input type="text" class="form-control" name="meta_keywords"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Meta Description</label>
							<div class="col-sm-8"><textarea class="form-control" name="meta_description" style="height:80px;"></textarea></div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Language</label>
							<div class="col-sm-2">
								<select name="lang_id" class="form-control select2">
									<?php foreach ($all_lang as $row): ?>
										<option value="<?php echo $row['lang_id']; ?>"><?php echo htmlspecialchars($row['lang_name']); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success" name="form1">Submit</button>
							</div>
						</div>
					</div>
				</div>
			<?php echo form_close(); ?>
		</div>
	</div>
</section>
