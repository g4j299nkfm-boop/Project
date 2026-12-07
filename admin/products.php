<?php
require '../includes/backend.php'; require_admin(); $message='';
if (valid_post()) {
    $id=(int)post_text('id'); $action=post_text('action');
    if ($action=='archive') { if (mysqli_query($conn,"UPDATE products SET is_active=0 WHERE id=$id")) { $message='Product archived.'; } }
    elseif ($action=='save') {
        $name=post_text('name'); $sku=post_text('sku'); $description=post_text('description'); $category=(int)post_text('category'); $price=post_text('price'); $stock=post_text('stock');
        $active=0; if (post_text('active')=='1') { $active=1; }
        if ($name=='' || strlen($name)>150 || $sku=='' || strlen($sku)>100 || !is_numeric($price) || $price<0 || $price>99999999.99 || !ctype_digit($stock) || $stock>2147483647 || $category<1) { $message='Invalid product data.'; }
        else {
            $name=sql_text($name); $sku=sql_text($sku); $description=sql_text($description); $price=number_format((float)$price,2,'.',''); $stock=(int)$stock;
            if ($id>0) { $stmt="UPDATE products SET name='$name',sku='$sku',description='$description',category_id=$category,price=$price,stock=$stock,is_active=$active WHERE id=$id"; }
            else { $stmt="INSERT INTO products (name,sku,description,category_id,price,stock,is_active) VALUES ('$name','$sku','$description',$category,$price,$stock,$active)"; }
            if (mysqli_query($conn,$stmt)) { $message='Product saved.'; } else { $message='Save failed. Check SKU and category.'; }
        }
    }
}
$p=array('id'=>0,'name'=>'','sku'=>'','description'=>'','category_id'=>0,'price'=>0,'stock'=>0,'is_active'=>1);
if (isset($_GET['edit'])) { $id=(int)$_GET['edit']; $r=mysqli_query($conn,"SELECT * FROM products WHERE id=$id"); if ($r && $row=mysqli_fetch_array($r)) { $p=$row; } }
$pageTitle='Manage products'; include '../includes/header.php';
?>
<a href="index.php">Dashboard</a><h1>Manage products</h1><p><?php echo h($message); ?></p>
<form method="post" class="panel form-grid"><?php token_field(); ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
<label>Name<input class="field" name="name" required value="<?php echo h($p['name']); ?>"></label><label>SKU<input class="field" name="sku" required value="<?php echo h($p['sku']); ?>"></label>
<label>Category<select class="select" name="category"><?php $r=mysqli_query($conn,'SELECT id,name FROM categories ORDER BY name'); if ($r) { while ($row=mysqli_fetch_array($r)) { ?><option value="<?php echo (int)$row['id']; ?>" <?php if ($row['id']==$p['category_id']) { echo 'selected'; } ?>><?php echo h($row['name']); ?></option><?php } } ?></select></label>
<label>Price (EGP)<input class="field" type="number" min="0" step=".01" name="price" required value="<?php echo h($p['price']); ?>"></label><label>Stock<input class="field" type="number" min="0" name="stock" required value="<?php echo (int)$p['stock']; ?>"></label>
<label>Description<textarea class="textarea" name="description"><?php echo h($p['description']); ?></textarea></label><label><input type="checkbox" name="active" value="1" <?php if ($p['is_active']) { echo 'checked'; } ?>> Active</label><button class="button">Save product</button><a href="products.php">New product</a></form>
<div class="panel section table-scroll"><table class="compare-table"><tr><th>Name</th><th>SKU</th><th>Price</th><th>Stock</th><th>Active</th><th>Actions</th></tr>
<?php $r=mysqli_query($conn,'SELECT * FROM products ORDER BY id'); if ($r) { while ($row=mysqli_fetch_array($r)) { ?><tr><td><?php echo h($row['name']); ?></td><td><?php echo h($row['sku']); ?></td><td><?php echo money_egp($row['price']); ?></td><td><?php echo (int)$row['stock']; ?></td><td><?php echo (int)$row['is_active']; ?></td><td><a href="?edit=<?php echo (int)$row['id']; ?>">Edit</a><form method="post"><?php token_field(); ?><input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>"><button class="button button-small button-danger" name="action" value="archive">Archive</button></form></td></tr><?php } } ?></table></div><?php include '../includes/footer.php'; ?>
