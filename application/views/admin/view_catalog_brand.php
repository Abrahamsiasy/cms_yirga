<?php
if (!$this->session->userdata('id')) {
	redirect(base_url() . 'admin');
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Catalog Brands</h1>
	</div>
	<div class="content-header-right">
		<a href="<?php echo base_url(); ?>admin/catalog_brand/add" class="btn btn-primary btn-sm">Add New</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<?php
			if ($this->session->flashdata('error')) {
				echo '<div class="callout callout-danger"><p>' . $this->session->flashdata('error') . '</p></div>';
			}
			if ($this->session->flashdata('success')) {
				echo '<div class="callout callout-success"><p>' . $this->session->flashdata('success') . '</p></div>';
			}
			?>
			<div class="box box-info">
				<div class="box-body table-responsive">
					<table id="example1" class="table table-bordered table-striped">
						<thead>
							<tr>
								<th>SL</th>
								<th>Name</th>
								<th>Slug</th>
								<th>Logo</th>
								<th>Language</th>
								<th>Status</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$i = 0;
							foreach ($brands as $row) {
								$i++;
								?>
								<tr>
									<td><?php echo $i; ?></td>
									<td><?php echo htmlspecialchars($row['name']); ?></td>
									<td><?php echo htmlspecialchars($row['slug']); ?></td>
									<td>
										<?php if (!empty($row['logo'])): ?>
											<img src="<?php echo base_url(); ?>public/uploads/<?php echo $row['logo']; ?>" alt="" style="max-height:40px;">
										<?php else: ?>
											—
										<?php endif; ?>
									</td>
									<td><?php echo htmlspecialchars($row['lang_name']); ?></td>
									<td><?php echo htmlspecialchars($row['status']); ?></td>
									<td>
										<a href="<?php echo base_url(); ?>admin/catalog_brand/edit/<?php echo $row['catalog_brand_id']; ?>" class="btn btn-primary btn-xs">Edit</a>
										<a href="<?php echo base_url(); ?>admin/catalog_brand/delete/<?php echo $row['catalog_brand_id']; ?>" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure?');">Delete</a>
									</td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>
