<?php
include "../catalogue.php";
include_once "../functions.php";
$id = 0;
$search = "";
$sort = "featured";
if (isset($_GET["id"])) { $id = (int) $_GET["id"]; }
if (isset($_GET["search"])) { $search = (string) $_GET["search"]; }
if (isset($_GET["sort"])) { $sort = $_GET["sort"]; }
$pageTitle = "Categories";
include "../includes/header.php";
?>
<h1>Shop by category</h1>
<?php if (!$usingDatabase) { echo '<p class="notice">Database unavailable. Check db.php.</p>'; } ?>
<form method="get" action="index.php" class="toolbar">
<select name="id" class="select">
<option value="0">All categories</option>
<?php
if ($conn) {
    $stmt = "SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name";
    $result = mysqli_query($conn, $stmt);
    if ($result) {
        while ($row = mysqli_fetch_array($result)) {
            echo '<option value="' . (int) $row[0] . '"';
            if ($id == $row[0]) { echo ' selected'; }
            echo '>' . h($row[1]) . '</option>';
        }
    }
}
?>
</select><input class="field" name="search" value="<?php echo h($search); ?>" placeholder="Search products">
<select class="select" name="sort">
<?php
$options = array("featured" => "Featured", "price-asc" => "Price low to high", "price-desc" => "Price high to low", "name" => "Name");
foreach ($options as $key => $label) {
    echo '<option value="' . h($key) . '"';
    if ($key == $sort) { echo ' selected'; }
    echo '>' . h($label) . '</option>';
}
?>
</select><button class="button" type="submit">Search</button></form>
<div class="product-grid">
<?php
$shown = array();
if ($conn && $usingDatabase) {
    // Only fixed, whitelisted sort clauses and numeric IDs enter SQL.
    $stmt = "SELECT id FROM products WHERE is_active = 1";
    if ($id > 0) { $stmt = $stmt . " AND category_id = " . $id; }
    if ($sort == "price-asc") { $stmt = $stmt . " ORDER BY price ASC"; }
    elseif ($sort == "price-desc") { $stmt = $stmt . " ORDER BY price DESC"; }
    elseif ($sort == "name") { $stmt = $stmt . " ORDER BY name"; }
    else { $stmt = $stmt . " ORDER BY id"; }
    $result = mysqli_query($conn, $stmt);
    if ($result) {
        while ($row = mysqli_fetch_array($result)) {
            foreach ($catalogue as $p) {
                if ($p["id"] == $row[0] && ($search == "" || stripos($p["name"] . " " . $p["brand"], $search) !== false)) {
                    $shown[] = $p;
                }
            }
        }
    }
}
foreach ($shown as $p) {
?>
<article class="product-card"><div class="product-visual"><span class="emoji"><?php echo h($p["emoji"]); ?></span>
<?php if ($p["image"] != "") { ?><img src="<?php echo h((strpos($p["image"], "http") === 0 ? "" : "../") . $p["image"]); ?>" alt="" onerror="this.remove()"><?php } ?></div>
<div class="product-info"><h3><?php echo h($p["name"]); ?></h3><p><?php echo money_egp($p["price"]); ?></p><a class="button" href="product.php?id=<?php echo $p["id"]; ?>">Details</a></div></article>
<?php } if (count($shown) == 0) { echo '<p>No matching products.</p>'; } ?>
</div>
<?php include "../includes/footer.php"; ?>
