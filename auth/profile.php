<?php
require '../includes/backend.php'; $user = require_user(); $message = '';
if (valid_post()) {
    $name = post_text('name'); $email = post_text('email'); $id = (int) $user['id'];
    if ($name == '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) { $message = 'Invalid name or email.'; }
    else {
        $name = sql_text($name); $email = sql_text($email);
        if (mysqli_query($conn, "UPDATE users SET name = '$name', email = '$email' WHERE id = $id")) { $message = 'Profile updated.'; $user = current_user(); }
        else { $message = 'Update failed. Email may be in use.'; }
    }
}
$pageTitle = 'My profile'; include '../includes/header.php';
?>
<h1>My profile</h1><section class="panel" style="max-width:600px"><p><?php echo h($message); ?></p>
<form method="post" class="form-grid" style="grid-template-columns:1fr"><?php token_field(); ?>
<label>Name<input class="field" name="name" value="<?php echo h($user['name']); ?>" required></label>
<label>Email<input class="field" name="email" type="email" value="<?php echo h($user['email']); ?>" required></label>
<button class="button">Save profile</button></form>
<p style="margin-top:16px"><a href="../orders/index.php">My orders</a> · <a href="../build-setup/index.php">My setups</a><?php if ($user['role'] == 'admin') { ?> · <a href="../admin/index.php">Admin dashboard</a><?php } ?></p>
<form method="post" action="logout.php"><?php token_field(); ?><button class="button button-danger">Sign out</button></form></section>
<?php include '../includes/footer.php'; ?>
