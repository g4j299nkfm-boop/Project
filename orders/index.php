<?php
require '../includes/backend.php'; $user=require_user(); $id=(int)$user['id'];
$result=mysqli_query($conn,"SELECT * FROM orders WHERE user_id=$id ORDER BY id DESC");
$pageTitle='My orders'; include '../includes/header.php';
?>
<h1>My orders</h1><div class="panel table-scroll"><table class="compare-table"><tr><th>Order</th><th>Date</th><th>Status</th><th>Total</th><th>Details</th></tr>
<?php if ($result) { while ($row=mysqli_fetch_array($result)) { ?>
<tr><td><?php echo h($row['order_number']); ?></td><td><?php echo h($row['created_at']); ?></td><td><?php echo h($row['status']); ?></td><td><?php echo money_egp($row['total_amount']); ?></td><td><a href="details.php?id=<?php echo (int)$row['id']; ?>">View</a></td></tr>
<?php } if (mysqli_num_rows($result)==0) { echo '<tr><td colspan="5">No orders yet.</td></tr>'; } } else { echo '<tr><td colspan="5">Cannot read orders.</td></tr>'; } ?>
</table></div><?php include '../includes/footer.php'; ?>
