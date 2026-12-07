<?php
include '../catalogue.php'; include_once '../functions.php';
$types=array(); foreach ($catalogue as $p) { $types[$p['subcategory']]=$p['subcategory']; }
$tags=array('CPU'=>array('gaming','work','creative'),'Motherboard'=>array('gaming','work','creative'),'Memory'=>array('gaming','work','creative'),'Graphics Card'=>array('gaming','creative'),'SSD'=>array('gaming','work','everyday'),'HDD'=>array('work','everyday'),'Power Supply'=>array('gaming','work'),'PC Case'=>array('gaming','work'),'CPU Cooler'=>array('gaming','work'),'Laptop'=>array('gaming','work','everyday','creative'),'Smartphone'=>array('everyday','creative'),'Monitor'=>array('gaming','work','creative'),'Keyboard'=>array('gaming','work'),'Mouse'=>array('gaming','work'),'Headset'=>array('gaming','everyday'),'Speaker'=>array('everyday'),'Router'=>array('everyday','work'),'Switch'=>array('work','everyday'),'Wi-Fi Adapter'=>array('everyday','work'),'Charger'=>array('everyday','work'),'Webcam'=>array('work','everyday'));
$budget=20000; $type='any'; $use='gaming'; $matches=array(); $checked=isset($_GET['budget']);
if ($checked) {
    $budget=max(0,(float)$_GET['budget']);
    if (isset($_GET['type']) && is_string($_GET['type'])) { $type=$_GET['type']; }
    if (isset($_GET['use']) && is_string($_GET['use'])) { $use=$_GET['use']; }
    foreach ($catalogue as $p) {
        $allowed=array('everyday'); if (isset($tags[$p['subcategory']])) { $allowed=$tags[$p['subcategory']]; }
        if ($p['price']<=$budget && ($type=='any' || $type==$p['subcategory']) && in_array($use,$allowed)) { $matches[]=$p; }
    }
    // Sort using the nested loops taught in class.
    for ($i=0;$i<count($matches);$i++) { for ($j=$i+1;$j<count($matches);$j++) { if ($matches[$j]['price']>$matches[$i]['price']) { $temp=$matches[$i]; $matches[$i]=$matches[$j]; $matches[$j]=$temp; } } }
}
$pageTitle='TechMatch'; include '../includes/header.php';
?>
<div class="page-intro"><span class="eyebrow">A smarter starting point</span><h1>Find tech that fits you.</h1><p>Choose your budget, main use and product type.</p></div>
<?php if (!$usingDatabase) { ?><p class="notice">Database unavailable. Results are disabled until MySQL is connected.</p><?php } ?>
<div class="two-col"><form method="get" class="panel form-grid"><label class="form-field full">Maximum budget (EGP)<input class="field" name="budget" type="number" min="0" value="<?php echo h($budget); ?>" required></label><label>Main use<select class="select" name="use"><?php foreach (array('gaming'=>'Gaming','work'=>'Work / study','creative'=>'Creative work','everyday'=>'Everyday use') as $key=>$label) { ?><option value="<?php echo h($key); ?>" <?php if ($key==$use) { echo 'selected'; } ?>><?php echo h($label); ?></option><?php } ?></select></label><label>Product type<select class="select" name="type"><option value="any">Any category</option><?php foreach ($types as $t) { ?><option <?php if ($t==$type) { echo 'selected'; } ?>><?php echo h($t); ?></option><?php } ?></select></label><button class="button">Find my matches</button></form><aside class="panel"><h3>How it works</h3><p>Products from SQL are filtered by your choices and budget using IF statements and loops.</p></aside></div>
<section class="section"><h2>Suggested for you</h2><div class="product-grid"><?php if ($checked && $usingDatabase) { for ($i=0;$i<count($matches) && $i<6;$i++) { $p=$matches[$i]; include '../includes/product-card.php'; } if (count($matches)==0) { echo '<p>No matches. Try changing the filters.</p>'; } } ?></div></section><?php include '../includes/footer.php'; ?>
