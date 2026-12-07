<?php
if (!isset($basePath)) {
    $basePath = ".";
}
?>

<nav class="navbar navbar-expand-lg velor-navbar" data-bs-theme="dark">
    <div class="container-fluid">

        <button class="navbar-toggler" type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#navbarDrawer">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end"
             id="navbarDrawer" tabindex="-1">

            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Menu</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="offcanvas"
                        aria-label="Close">
                </button>
            </div>

            <div class="offcanvas-body">
                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo h($basePath); ?>/index.php#home">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo h($basePath); ?>/index.php#shop">Shop</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo h($basePath); ?>/techmatch/index.php">TechMatch</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo h($basePath); ?>/index.php#setup">Build Your Setup</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo h($basePath); ?>/index.php#battle">Tech Battle</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo h($basePath); ?>/index.php#about">About Us</a>
                    </li>

                </ul>
            </div>

        </div>

    </div>
</nav>