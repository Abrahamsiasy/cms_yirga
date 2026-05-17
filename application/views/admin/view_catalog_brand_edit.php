<?php
if (!$this->session->userdata('id')) {
	redirect(base_url() . 'admin');
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Edit Catalog Brand</h1>
	</div>
	<div class="content-header-right">
		<a href="<?php echo base_url(); ?>admin/catalog_brand" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<?php
			if ($this->session->flashdata('error')) {
				echo '<div class="callout callout-danger"><p>' . $this->session->flashdata('error') . '</p></div>';
			}
			?>
			<?php echo form_open_multipart(base_url() . 'admin/catalog_brand/edit/' . $brand['catalog_brand_id'], array('class' => 'form-horizontal')); ?>
				<div class="box box-info">
					<div class="box-body">
						<div class="form-group">
							<label class="col-sm-2 control-label">Name *</label>
							<div class="col-sm-6">
								<input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($brand['name']); ?>" required>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Slug</label>
							<div class="col-sm-6">
								<input type="text" class="form-control" name="slug" value="<?php echo htmlspecialchars($brand['slug']); ?>">
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Logo</label>
							<div class="col-sm-9">
								<?php if (!empty($brand['logo'])): ?>
									<p><img src="<?php echo base_url(); ?>public/uploads/<?php echo $brand['logo']; ?>" style="max-height:60px;"></p>
								<?php endif; ?>
								<input type="file" name="logo"> (jpg, jpeg, gif, png — leave empty to keep current)
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Sort order</label>
							<div class="col-sm-2">
								<input type="number" class="form-control" name="sort_order" value="<?php echo (int) $brand['sort_order']; ?>">
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Status</label>
							<div class="col-sm-2">
								<select name="status" class="form-control">
									<option value="Active" <?php echo $brand['status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
									<option value="Inactive" <?php echo $brand['status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">Language</label>
							<div class="col-sm-2">
								<select name="lang_id" class="form-control select2">
									<?php foreach ($all_lang as $row): ?>
										<option value="<?php echo $row['lang_id']; ?>" <?php echo ((int) $brand['lang_id'] === (int) $row['lang_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($row['lang_name']); ?></option>
									<?php endforeach; ?>
								</select>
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
