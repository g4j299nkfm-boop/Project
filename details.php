<?php
// Admin order details, using the actual columns in Velora.sql.
session_start();
include "db.php";
include_once "functions.php";
// Never trust the frontend demo login for server authorization.
if (!isset($_SESSION["user_id"]) || !$conn) { http_response_code(403); exit("Real admin login required."); }
$userId = (int) $_SESSION["user_id"];
$stmt = "SELECT role FROM users WHERE id = $userId";
$result = mysqli_query($conn, $stmt);
$user = false;
if ($result) { $user = mysqli_fetch_array($result); }
if (!$user || $user["role"] != "admin") { http_response_code(403); exit("Admin access required."); }
$id = 0;
if (isset($_GET["id"])) { $id = (int) $_GET["id"]; }
$statuses = array("Pending", "Processing", "Shipped", "Completed", "Cancelled");
if (!isset($_SESSION["order_token"])) { $_SESSION["order_token"] = bin2hex(random_bytes(32)); }
$message = "";
if (isset($_POST["status"], $_POST["token"]) && is_string($_POST["token"]) && hash_equals($_SESSION["order_token"], $_POST["token"])) {
    foreach ($statuses as $s) {
        if ($s == $_POST["status"]) {
            // $s is from the fixed allowed list, and $id is an integer.
            $stmt = "UPDATE orders SET status = '$s' WHERE id = $id";
            if (mysqli_query($conn, $stmt)) { $message = "Order status updated."; }
        }
    }
}
$stmt = "SELECT o.*, u.name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = $id";
$result = mysqli_query($conn, $stmt);
$order = false;
if ($result) { $order = mysqli_fetch_array($result); }
if (!$order) { http_response_code(404); exit("Order not found."); }
$pageTitle = "Order details";
include "header.php";
?>
<a href="admin/orders.php">Back to admin orders</a><h1>Order <?php echo h($order["order_number"]); ?></h1><p><?php echo h($message); ?></p>
<div class="two-col"><section class="panel"><h3>Customer details</h3>
<p><?php echo h($order["name"]); ?></p><p><?php echo h($order["email"]); ?></p><p><?php echo h($order["shipping_address"]); ?></p><p><?php echo h($order["created_at"]); ?></p></section>
<section class="panel"><h3>Order status</h3><form method="post"><select class="select" name="status">
<?php foreach ($statuses as $s) { echo '<option value="' . h($s) . '"'; if ($s == $order["status"]) { echo ' selected'; } echo '>' . h($s) . '</option>'; } ?>
</select><input type="hidden" name="token" value="<?php echo h($_SESSION["order_token"]); ?>"><button class="button" type="submit">Save status</button></form></section></div>
<table class="admin-table section"><tr><th>Product</th><th>Unit price</th><th>Quantity</th><th>Line total</th></tr>
<?php
$stmt = "SELECT product_name, unit_price, quantity FROM order_items WHERE order_id = $id";
$result = mysqli_query($conn, $stmt);
if ($result) { while ($row = mysqli_fetch_array($result)) {
    $total = $row["unit_price"] * $row["quantity"];
    echo '<tr><td>' . h($row["product_name"]) . '</td><td>' . money_egp($row["unit_price"]) . '</td><td>' . (int) $row["quantity"] . '</td><td>' . money_egp($total) . '</td></tr>';
} }
?>
<tr><th colspan="3">Order total</th><th><?php echo money_egp($order["total_amount"]); ?></th></tr></table>
<?php include "footer.php"; ?>
