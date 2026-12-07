<?php
require '../includes/backend.php'; $user=require_admin();
$pageTitle='Admin dashboard'; include '../includes/header.php';
?>
<h1>Admin dashboard</h1><div class="product-grid">
<?php $tables=array('products'=>'Products','orders'=>'Orders','users'=>'Users','categories'=>'Categories'); foreach ($tables as $table=>$label) { $result=mysqli_query($conn,"SELECT COUNT(*) AS total FROM $table"); $n=0; if ($result) { $row=mysqli_fetch_array($result); $n=$row['total']; } ?>
<div class="panel"><h3><?php echo h($label); ?></h3><h2><?php echo (int)$n; ?></h2><a href="<?php echo $table; ?>.php">Manage <?php echo h($label); ?></a></div>
<?php } ?></div><?php include '../includes/footer.php'; ?>
