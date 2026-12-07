<?php
include "../catalogue.php";
include_once "../functions.php";
$id = 0;
if (isset($_GET["id"])) { $id = (int) $_GET["id"]; }
$p = null;
if ($usingDatabase) {
    foreach ($catalogue as $item) {
        if ($item["id"] == $id) { $p = $item; }
    }
}
$pageTitle = "Product details";
if ($p) { $pageTitle = $p["name"]; } else { http_response_code(404); }
include "../includes/header.php";
?>
<a href="index.php">Back to categories</a>
<?php if ($p) { ?>
<div class="two-col section"><div class="product-visual"><span class="emoji"><?php echo h($p["emoji"]); ?></span>
<?php if ($p["image"] != "") { ?><img src="<?php echo h((strpos($p["image"], "http") === 0 ? "" : "../") . $p["image"]); ?>" alt="" onerror="this.remove()"><?php } ?></div><div>
<h1><?php echo h($p["name"]); ?></h1><p><?php echo h($p["description"]); ?></p><h2><?php echo money_egp($p["price"]); ?></h2>
<?php if ($p["stock"] <= 0) { echo '<p>Out of stock</p>'; } elseif ($p["stock"] <= 8) { echo '<p>Only ' . $p["stock"] . ' left</p>'; } else { echo '<p>In stock</p>'; } ?>
<h3>Specifications</h3><table class="compare-table">
<?php foreach ($p["specs"] as $key => $value) { echo '<tr><th>' . h($key) . '</th><td>' . h($value) . '</td></tr>'; } ?>
</table><p>SKU: <?php echo h($p["sku"]); ?></p><a class="button" href="../index.php#product?id=<?php echo $id; ?>">Open in main shop</a></div></div>
<h3 class="section">You may also like</h3>
<?php $count = 0; foreach ($catalogue as $r) { if ($r["category_id"] == $p["category_id"] && $r["id"] != $id && $count < 4) { echo '<p><a href="product.php?id=' . $r["id"] . '">' . h($r["name"]) . '</a></p>'; $count++; } } ?>
<?php } else { echo '<p>Product unavailable.</p>'; } include "../includes/footer.php"; ?>
