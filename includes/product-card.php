<?php
// $p is a product retrieved from the catalogue.
$image=$p['image']; if ($image!='' && strpos($image,'http')!==0) { $image='../'.$image; }
?>
<article class="product-card"><div class="product-visual"><span class="emoji"><?php echo h($p['emoji']); ?></span><?php if ($image!='') { ?><img src="<?php echo h($image); ?>" alt="" onerror="this.remove()"><?php } ?></div><div class="product-info"><span class="product-category"><?php echo h($p['subcategory']); ?></span><h3><?php echo h($p['name']); ?></h3><p class="muted"><?php echo h($p['description']); ?></p><p class="price"><?php echo money_egp($p['price']); ?></p><a class="button" href="../index.php#product?id=<?php echo (int)$p['id']; ?>">View product</a></div></article>
