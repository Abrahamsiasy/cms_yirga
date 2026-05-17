<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<html><head><meta charset="utf-8"><title>Product inquiry</title></head><body>
<h2>Product inquiry</h2>
<p><b>Product:</b> <?php echo htmlspecialchars($product_name); ?></p>
<p><b>Category:</b> <?php echo htmlspecialchars($category_name); ?></p>
<?php if (!empty($variation_summary)): ?>
<p><b>Selected options:</b> <?php echo htmlspecialchars($variation_summary); ?></p>
<?php endif; ?>
<p><b>Product URL:</b> <a href="<?php echo htmlspecialchars($product_url); ?>"><?php echo htmlspecialchars($product_url); ?></a></p>
<hr>
<h3>Sender</h3>
<p><b>Name:</b> <?php echo htmlspecialchars($name); ?></p>
<p><b>Email:</b> <?php echo htmlspecialchars($email); ?></p>
<?php if (!empty($phone)): ?>
<p><b>Phone:</b> <?php echo htmlspecialchars($phone); ?></p>
<?php endif; ?>
<p><b>Message:</b><br><?php echo nl2br(htmlspecialchars($message)); ?></p>
</body></html>
