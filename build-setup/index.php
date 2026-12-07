<?php
require '../includes/backend.php'; include '../catalogue.php'; include '../build_checks.php';
$user=current_user(); $input=array(); $selected=array(); $messages=array(); $checked=false; $compatible=false; $name='';
if ($user && isset($_GET['load'])) {
    $id=(int)$_GET['load']; $uid=(int)$user['id'];
    $r=mysqli_query($conn,"SELECT setup_name FROM setups WHERE id=$id AND user_id=$uid");
    if ($r && $row=mysqli_fetch_array($r)) {
        $name=$row['setup_name']; $r=mysqli_query($conn,"SELECT product_id,slot FROM setup_items WHERE setup_id=$id");
        if ($r) { while ($row=mysqli_fetch_array($r)) { $input[$row['slot']]=$row['product_id']; } }
        $checked=true;
    }
}
if (isset($_POST['components']) && is_array($_POST['components'])) { $input=$_POST['components']; $checked=true; $name=post_text('build_name'); }
if ($checked && $usingDatabase) { $compatible=check_build($catalogue,$components,$input,$selected,$messages); }
$pageTitle='Build your setup'; include '../includes/header.php';
?>
<div class="page-intro"><span class="eyebrow">Make it yours</span><h1>Build your setup.</h1><p>Choose components and check the available specifications before saving.</p></div>
<?php if (!$usingDatabase) { echo '<p class="notice">Database unavailable.</p>'; } ?>
<div class="two-col"><form method="post" action="compatibility.php" class="panel form-grid"><label class="form-field full">Setup name<input class="field" name="build_name" value="<?php echo h($name); ?>" maxlength="150"></label><?php foreach ($components as $type=>$label) { ?><label><?php echo h($label); ?><select class="select" name="components[<?php echo h($type); ?>]"><option value="0">Not selected</option><?php foreach ($catalogue as $p) { if (component_matches($p,$label)) { ?><option value="<?php echo (int)$p['id']; ?>" <?php if (isset($input[$type]) && $input[$type]==$p['id']) { echo 'selected'; } ?>><?php echo h($p['name']); ?> — <?php echo money_egp($p['price']); ?></option><?php } } ?></select></label><?php } ?><button class="button">Check compatibility</button></form>
<aside class="panel"><h3>Setup summary</h3><?php if ($checked) { $total=0; foreach ($selected as $p) { $total+=$p['price']; echo '<p>'.h($p['name']).' — '.money_egp($p['price']).'</p>'; } ?><h3><?php echo money_egp($total); ?></h3><?php if ($compatible) { echo '<p class="notice notice-ok">No conflicts found in the available checks.</p>'; } else { foreach ($messages as $msg) { echo '<p class="notice">'.h($msg).'</p>'; } } ?>
<?php if ($compatible && $user) { ?><form method="post" action="save.php"><?php token_field(); ?><label>Save as<input class="field" name="build_name" required value="<?php echo h($name); ?>"></label><?php foreach ($selected as $type=>$p) { ?><input type="hidden" name="components[<?php echo h($type); ?>]" value="<?php echo (int)$p['id']; ?>"><?php } ?><button class="button">Save to MySQL</button></form><?php } } if (!$user) { ?><p><a href="../auth/login.php">Sign in to save your setup.</a></p><?php } ?><p class="muted">Partial selections and missing specifications cannot guarantee complete compatibility.</p></aside></div>
<?php if ($user) { $uid=(int)$user['id']; $r=mysqli_query($conn,"SELECT * FROM setups WHERE user_id=$uid ORDER BY id DESC"); ?><section class="panel section"><h2>Saved setups</h2><?php if ($r) { while ($row=mysqli_fetch_array($r)) { ?><div class="saved-setup-row"><strong><?php echo h($row['setup_name']); ?></strong><a class="button button-small" href="index.php?load=<?php echo (int)$row['id']; ?>">Load</a><form method="post" action="save.php"><?php token_field(); ?><input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>"><button class="button button-small button-danger" name="action" value="delete">Delete</button></form></div><?php } } ?></section><?php } include '../includes/footer.php'; ?>
