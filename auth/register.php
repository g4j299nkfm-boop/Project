<?php
require '../includes/backend.php'; need_db();
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = post_text('name'); $email = post_text('email');
    $password = ''; $confirm = '';
    if (isset($_POST['password']) && is_string($_POST['password'])) { $password = $_POST['password']; }
    if (isset($_POST['confirm']) && is_string($_POST['confirm'])) { $confirm = $_POST['confirm']; }
    if (!valid_post()) { $message = 'Invalid request.'; }
    elseif ($name == '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) { $message = 'Enter a valid name and email.'; }
    elseif (strlen($password) < 8 || strlen($password) > 72 || $password != $confirm) { $message = 'Use 8–72 password bytes and matching passwords.'; }
    else {
        $name = sql_text($name); $email = sql_text($email);
        $hash = sql_text(password_hash($password, PASSWORD_DEFAULT));
        $stmt = "INSERT INTO users (name, email, password_hash, role) VALUES ('$name', '$email', '$hash', 'customer')";
        $result = mysqli_query($conn, $stmt);
        if ($result) { header('Location: login.php'); exit; }
        else { $message = 'Could not register. Email may already be in use; check the database upgrade.'; }
    }
}
$pageTitle = 'Register'; include '../includes/header.php';
?>
<div class="page-intro"><span class="eyebrow">Your VELOR</span><h1>Create account.</h1></div>
<section class="panel" style="max-width:540px"><p><?php echo h($message); ?></p>
<form method="post" class="form-grid" style="grid-template-columns:1fr"><?php token_field(); ?>
<div><label>Name</label><input class="field" name="name" maxlength="100" required></div>
<div><label>Email</label><input class="field" name="email" type="email" required></div>
<div><label>Password</label><input class="field" type="password" name="password" minlength="8" required></div>
<div><label>Confirm password</label><input class="field" type="password" name="confirm" required></div>
<button class="button" type="submit">Register</button></form><p style="margin-top:16px"><a href="login.php">Already registered? Sign in</a></p></section>
<?php include '../includes/footer.php'; ?>
