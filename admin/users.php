<?php
require '../includes/backend.php'; require_admin();
$pageTitle='Users'; include '../includes/header.php';
?>
<a href="index.php">Dashboard</a><h1>Registered users</h1><div class="panel table-scroll"><table class="compare-table"><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>
<?php $r=mysqli_query($conn,'SELECT id,name,email,role,created_at FROM users ORDER BY id'); if ($r) { while ($row=mysqli_fetch_array($r)) { ?><tr><td><?php echo (int)$row['id']; ?></td><td><?php echo h($row['name']); ?></td><td><?php echo h($row['email']); ?></td><td><?php echo h($row['role']); ?></td><td><?php echo h($row['created_at']); ?></td></tr><?php } } ?></table></div><?php include '../includes/footer.php'; ?>
