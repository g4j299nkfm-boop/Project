<?php
include '../catalogue.php'; include_once '../functions.php';
$ids=array(0,0,0); $selected=array(); $keys=array();
if (isset($_GET['products']) && is_array($_GET['products'])) {
    for ($i=0;$i<3;$i++) { if (isset($_GET['products'][$i])) { $ids[$i]=(int)$_GET['products'][$i]; } }
} elseif (isset($_GET['id'])) { $ids[0]=(int)$_GET['id']; }
foreach ($ids as $id) { foreach ($catalogue as $p) { if ($id==$p['id'] && !isset($selected[$id])) { $selected[$id]=$p; foreach ($p['specs'] as $k=>$v) { $keys[$k]=$k; } } } }
$pageTitle='Tech Battle'; include '../includes/header.php';
?>
<div class="page-intro"><span class="eyebrow">Side by side</span><h1>Tech Battle.</h1><p>Compare up to three products from MySQL.</p></div>
<div class="panel"><form method="get" class="battle-selects"><?php for ($i=0;$i<3;$i++) { ?><label>Fighter <?php echo $i+1; ?><select name="products[]" class="select"><option value="0">Choose product</option><?php foreach ($catalogue as $p) { ?><option value="<?php echo (int)$p['id']; ?>" <?php if ($ids[$i]==$p['id']) { echo 'selected'; } ?>><?php echo h($p['name']); ?></option><?php } ?></select></label><?php } ?><button class="button">Compare</button></form>
<?php if (!$usingDatabase) { echo '<p class="notice">Database unavailable.</p>'; } elseif (count($selected)<2) { echo '<p>Choose at least two different products.</p>'; } else { ?>
<div class="table-scroll"><table class="compare-table"><tr><th>Specification</th><?php foreach ($selected as $p) { ?><th><?php echo h($p['name']); ?></th><?php } ?></tr><tr><th>Price</th><?php foreach ($selected as $p) { ?><td><?php echo money_egp($p['price']); ?></td><?php } ?></tr><tr><th>Stock</th><?php foreach ($selected as $p) { ?><td><?php echo (int)$p['stock']; ?></td><?php } ?></tr><?php foreach ($keys as $k) { ?><tr><th><?php echo h($k); ?></th><?php foreach ($selected as $p) { ?><td><?php if (isset($p['specs'][$k])) { echo h($p['specs'][$k]); } else { echo '—'; } ?></td><?php } ?></tr><?php } ?></table></div><p class="notice">Compare equivalent specs and units; a higher value is not always better.</p><?php } ?></div><?php include '../includes/footer.php'; ?>
