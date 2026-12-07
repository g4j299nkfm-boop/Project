<?php
require '../includes/backend.php';
$user = current_user();
if (!$user) { json_reply(false, 'Sign in before checkout.'); }
if (!valid_post()) { json_reply(false, 'Invalid checkout request. Reload the page.'); }
$name = post_text('name'); $email = post_text('email'); $phone = post_text('phone'); $address = post_text('address');
$items = json_decode(post_text('items'), true);
if ($name == '' || strlen($name)>100 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>150 || strlen($phone)<7 || strlen($phone)>40 || strlen($address)<8 || strlen($address)>2000 || !is_array($items) || count($items)==0 || count($items)>100) { json_reply(false, 'Check your delivery details and cart.'); }
$quantities = array();
foreach ($items as $item) {
    if (!is_array($item) || !isset($item['id'], $item['qty']) || !is_int($item['id']) || !is_int($item['qty']) || $item['id']<1 || $item['qty']<1 || $item['qty']>100) { json_reply(false,'Invalid cart item.'); }
    $id = $item['id'];
    if (!isset($quantities[$id])) { $quantities[$id] = 0; }
    $quantities[$id] += $item['qty'];
}
// A transaction keeps stock and order records consistent. Prices come from SQL, not the browser.
ksort($quantities);
if (!mysqli_begin_transaction($conn)) { json_reply(false,'Could not start checkout.'); }
$ok = true; $lines = array(); $total = 0;
foreach ($quantities as $id => $qty) {
    $result = mysqli_query($conn,"SELECT id,name,price,stock FROM products WHERE id=$id AND is_active=1 FOR UPDATE");
    $row = false; if ($result) { $row = mysqli_fetch_array($result); }
    if (!$row || $qty>$row['stock'] || $qty>100) { $ok=false; break; }
    $total += (float)$row['price'] * $qty;
    $lines[] = array('id'=>$id,'name'=>$row['name'],'price'=>$row['price'],'qty'=>$qty);
}
if (!$ok || $total>99999999.99) { mysqli_rollback($conn); json_reply(false,'A product is unavailable or its stock changed.'); }
$userId=(int)$user['id']; $number='VL-'.bin2hex(random_bytes(8));
$name=sql_text($name); $email=sql_text($email); $phone=sql_text($phone); $address=sql_text($address);
$total=number_format($total,2,'.','');
$stmt="INSERT INTO orders (user_id,order_number,total_amount,status,payment_method,shipping_address,contact_name,contact_email,contact_phone) VALUES ($userId,'$number',$total,'Pending','Cash on delivery','$address','$name','$email','$phone')";
$ok = mysqli_query($conn,$stmt);
$orderId = mysqli_insert_id($conn);
if ($ok) {
    foreach ($lines as $line) {
        $id=$line['id']; $qty=$line['qty']; $name=sql_text($line['name']); $price=number_format((float)$line['price'],2,'.','');
        if (!mysqli_query($conn,"INSERT INTO order_items (order_id,product_id,product_name,unit_price,quantity) VALUES ($orderId,$id,'$name',$price,$qty)") || !mysqli_query($conn,"UPDATE products SET stock=stock-$qty WHERE id=$id")) { $ok=false; break; }
    }
}
if ($ok) { $ok=mysqli_query($conn,"INSERT INTO payments (order_id,amount,payment_method,payment_status) VALUES ($orderId,$total,'Cash on delivery','Pending')"); }
if ($ok && mysqli_commit($conn)) { json_reply(true,'Order saved in MySQL.',array('id'=>$orderId,'number'=>$number)); }
mysqli_rollback($conn); json_reply(false,'Order could not be saved. No stock was changed. Check backend_upgrade.sql.');
