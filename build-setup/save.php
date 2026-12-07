<?php
require '../includes/backend.php'; $user=require_user();
include '../catalogue.php'; include '../build_checks.php';
$uid=(int)$user['id']; $message='Invalid request.';
if (valid_post()) {
    if (post_text('action')=='delete') {
        $id=(int)post_text('id');
        if (mysqli_begin_transaction($conn)) {
            $ok=mysqli_query($conn,"DELETE FROM setup_items WHERE setup_id IN (SELECT id FROM setups WHERE id=$id AND user_id=$uid)");
            if ($ok) { $ok=mysqli_query($conn,"DELETE FROM setups WHERE id=$id AND user_id=$uid"); }
            if ($ok && mysqli_commit($conn)) { header('Location: index.php'); exit; }
            mysqli_rollback($conn);
        }
        $message='Could not delete setup.';
    } else {
        $name=post_text('build_name'); $selected=array(); $messages=array();
        if (!$usingDatabase || $name=='' || strlen($name)>150 || !isset($_POST['components']) || !check_build($catalogue,$components,$_POST['components'],$selected,$messages)) { $message='Setup not saved. Check name and compatibility. '.implode(' ',$messages); }
        else {
            $name=sql_text($name); $ok=mysqli_begin_transaction($conn);
            if ($ok) {
                $ok=mysqli_query($conn,"INSERT INTO setups (user_id,setup_name) VALUES ($uid,'$name')"); $id=mysqli_insert_id($conn);
                if ($ok) { foreach ($selected as $type=>$p) { $pid=(int)$p['id']; $slot=sql_text($type); if (!mysqli_query($conn,"INSERT INTO setup_items (setup_id,product_id,slot) VALUES ($id,$pid,'$slot')")) { $ok=false; break; } } }
                if ($ok && mysqli_commit($conn)) { header('Location: index.php?load='.$id); exit; }
                mysqli_rollback($conn);
            }
            $message='Could not save setup.';
        }
    }
}
$pageTitle='Save setup'; include '../includes/header.php'; ?><h1><?php echo h($message); ?></h1><a href="index.php">Back to builder</a><?php include '../includes/footer.php'; ?>
