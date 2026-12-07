<?php
require '../includes/backend.php';
need_db();
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!valid_post()) { $message = 'Invalid request. Try again.'; }
    else {
        $email = sql_text(post_text('email'));
        $password = ''; if (isset($_POST['password']) && is_string($_POST['password'])) { $password = $_POST['password']; }
        $stmt = "SELECT id, password_hash FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $stmt);
        $login = false;
        if ($result) {
            while ($row = mysqli_fetch_array($result)) {
                if ($row['password_hash'] && password_verify($password, $row['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int) $row['id'];
                    $login = true;
                }
            }
        }
        if ($login) { header('Location: profile.php'); exit; }
        else { $message = 'Invalid email or password.'; }
    }
}
$pageTitle = 'Login'; include '../includes/header.php';
?>
<div class="page-intro"><span class="eyebrow">Your VELOR</span><h1>Sign in.</h1></div>
<section class="panel" style="max-width:540px"><p><?php echo h($message); ?></p>
<form method="post" class="form-grid" style="grid-template-columns:1fr"><?php token_field(); ?>
<div><label>Email</label><input class="field" name="email" type="email" required></div>
<div><label>Password</label><input class="field" name="password" type="password" required></div>
<button class="button" type="submit">Sign in</button></form>
<p style="margin-top:16px">New here? <a href="register.php">Create account</a></p></section>
<?php include '../includes/footer.php'; ?>
