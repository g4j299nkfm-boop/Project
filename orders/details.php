<?php
require '../includes/backend.php'; $user=require_user(); $uid=(int)$user['id']; $id=0;
if (isset($_GET['id'])) { $id=(int)$_GET['id']; }
$result=mysqli_query($conn,"SELECT * FROM orders WHERE id=$id AND user_id=$uid");
$order=false; if ($result) { $order=mysqli_fetch_array($result); }
if (!$order) { http_response_code(404); exit('Order not found.'); }
$pageTitle='Order details'; include '../includes/header.php';
?>
<a href="index.php">Back to orders</a><h1>Order <?php echo h($order['order_number']); ?></h1>
<section class="panel"><p>Status: <?php echo h($order['status']); ?></p><p>Delivery address: <?php echo h($order['shipping_address']); ?></p><p>Payment: <?php echo h($order['payment_method']); ?> (demo)</p></section>
<div class="panel section table-scroll"><table class="compare-table"><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th></tr>
<?php $result=mysqli_query($conn,"SELECT * FROM order_items WHERE order_id=$id"); if ($result) { while ($row=mysqli_fetch_array($result)) { ?>
<tr><td><?php echo h($row['product_name']); ?></td><td><?php echo money_egp($row['unit_price']); ?></td><td><?php echo (int)$row['quantity']; ?></td><td><?php echo money_egp($row['unit_price']*$row['quantity']); ?></td></tr>
<?php } } ?><tr><th colspan="3">Total</th><th><?php echo money_egp($order['total_amount']); ?></th></tr></table></div>
<?php include '../includes/footer.php'; ?>
