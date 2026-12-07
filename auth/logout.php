<?php
require '../includes/backend.php';
if (valid_post()) { $_SESSION = array(); session_destroy(); header('Location: ../index.php'); exit; }
$pageTitle = 'Sign out'; include '../includes/header.php';
?>
<h1>Sign out?</h1><form method="post"><?php token_field(); ?><button class="button">Sign out</button></form>
<?php include '../includes/footer.php'; ?>
