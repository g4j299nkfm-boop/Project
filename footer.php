<?php
if (!isset($basePath)) { $basePath = "."; }
?>
</main>
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div class="footer-brand">
            <strong>VELOR</strong>
            <p>Good tech. Clear choices. Better everyday setups.</p>
        </div>
        <nav aria-label="Footer — explore">
            <strong>Explore</strong>
            <a href="<?php echo h($basePath); ?>/index.php#shop">Shop</a>
            <a href="<?php echo h($basePath); ?>/techmatch/index.php">TechMatch</a>
            <a href="<?php echo h($basePath); ?>/index.php#setup">Build Your Setup</a>
        </nav>
        <nav aria-label="Footer — help">
            <strong>Help</strong>
            <a href="<?php echo h($basePath); ?>/index.php#about">About VELOR</a>
            <a href="<?php echo h($basePath); ?>/index.php#cart">Shopping cart</a>
            <a href="<?php echo h($basePath); ?>/orders/index.php">Orders</a>
        </nav>
    </div>
    <div class="wrap footer-bottom">
        <span>© <?php echo date('Y'); ?> VELOR</span>
        <span>Prices in EGP · Demo store</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
