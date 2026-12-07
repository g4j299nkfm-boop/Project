<?php
require '../includes/backend.php'; require_admin();
$pageTitle='Manage orders'; include '../includes/header.php';
?>
<a href="index.php">Dashboard</a><h1>Manage orders</h1><div class="panel table-scroll"><table class="compare-table"><tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th><th>Action</th></tr>
<?php $r=mysqli_query($conn,'SELECT o.*,u.name FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.id DESC'); if ($r) { while ($row=mysqli_fetch_array($r)) { ?><tr><td><?php echo h($row['order_number']); ?></td><td><?php echo h($row['name']); ?></td><td><?php echo h($row['status']); ?></td><td><?php echo money_egp($row['total_amount']); ?></td><td><a href="../details.php?id=<?php echo (int)$row['id']; ?>">Details / update status</a></td></tr><?php } } ?></table></div><?php include '../includes/footer.php'; ?>
