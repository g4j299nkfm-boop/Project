<?php
require '../includes/backend.php'; require_admin(); $message='';
if (valid_post()) {
    $id=(int)post_text('id'); $name=post_text('name'); $slug=post_text('slug'); $description=post_text('description'); $active=0; if (post_text('active')=='1') { $active=1; }
    if ($name=='' || strlen($name)>100 || $slug=='' || strlen($slug)>150) { $message='Enter a valid name and slug.'; }
    else { $name=sql_text($name); $slug=sql_text($slug); $description=sql_text($description);
        if ($id>0) { $stmt="UPDATE categories SET name='$name',slug='$slug',description='$description',is_active=$active WHERE id=$id"; }
        else { $stmt="INSERT INTO categories (name,slug,description,is_active) VALUES ('$name','$slug','$description',$active)"; }
        if (mysqli_query($conn,$stmt)) { $message='Category saved.'; } else { $message='Save failed. Check the slug.'; }
    }
}
$p=array('id'=>0,'name'=>'','slug'=>'','description'=>'','is_active'=>1);
if (isset($_GET['edit'])) { $id=(int)$_GET['edit']; $r=mysqli_query($conn,"SELECT * FROM categories WHERE id=$id"); if ($r && $row=mysqli_fetch_array($r)) { $p=$row; } }
$pageTitle='Manage categories'; include '../includes/header.php';
?>
<a href="index.php">Dashboard</a><h1>Categories</h1><p><?php echo h($message); ?></p><form method="post" class="panel form-grid"><?php token_field(); ?><input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>"><label>Name<input class="field" name="name" required value="<?php echo h($p['name']); ?>"></label><label>Slug<input class="field" name="slug" required value="<?php echo h($p['slug']); ?>"></label><label>Description<textarea class="textarea" name="description"><?php echo h($p['description']); ?></textarea></label><label><input type="checkbox" name="active" value="1" <?php if ($p['is_active']) { echo 'checked'; } ?>> Active</label><button class="button">Save category</button><a href="categories.php">New category</a></form>
<div class="panel section"><table class="compare-table"><tr><th>Name</th><th>Slug</th><th>Active</th><th>Action</th></tr><?php $r=mysqli_query($conn,'SELECT * FROM categories ORDER BY name'); if ($r) { while ($row=mysqli_fetch_array($r)) { ?><tr><td><?php echo h($row['name']); ?></td><td><?php echo h($row['slug']); ?></td><td><?php echo (int)$row['is_active']; ?></td><td><a href="?edit=<?php echo (int)$row['id']; ?>">Edit</a></td></tr><?php } } ?></table></div><?php include '../includes/footer.php'; ?>
