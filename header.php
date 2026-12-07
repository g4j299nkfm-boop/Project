<?php
require_once __DIR__ . '/functions.php';
if (session_status() != PHP_SESSION_ACTIVE && !headers_sent()) { session_start(); }

if (!isset($pageTitle)) { $pageTitle = "VELOR — Tech made easier"; }
if (!isset($basePath)) { $basePath = "."; }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b0f14">
    <title><?php echo h($pageTitle); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet" href="<?php echo h($basePath); ?>/css/styles.css?v=100">
<link rel="stylesheet" href="<?php echo h($basePath); ?>/css/techmatch.css?v=100">
<link rel="stylesheet" href="<?php echo h($basePath); ?>/css/navbar.css?v=100">
<link rel="stylesheet" href="<?php echo h($basePath); ?>/css/auth.css?v=100">
<link rel="stylesheet" href="<?php echo h($basePath); ?>/css/admin.css?v=100">
<link rel="stylesheet" href="<?php echo h($basePath); ?>/css/account.css?v=100">


</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="<?php echo h($basePath); ?>/index.php#home" aria-label="VELOR home">
            <img src="<?php echo h($basePath); ?>/assets/logos/velor-logo-white.svg" alt="VELOR" width="150" height="30">
        </a>
        <?php require __DIR__ . '/navbar.php'; ?>
        <div class="header-actions">

    <a class="icon-button" href="<?php echo h($basePath); ?>/index.php#account" aria-label="Account">
        <svg viewBox="0 0 24 24" width="24" height="24"
             fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="8" r="3.5"/>
            <path d="M4.5 20c.6-4 3.1-6 7.5-6s6.9 2 7.5 6"/>
        </svg>
    </a>

    <a class="icon-button cart-button" href="<?php echo h($basePath); ?>/index.php#cart" aria-label="Cart">
        <svg viewBox="0 0 24 24" width="24" height="24"
             fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.7a2 2 0 0 0 1.9-1.5L21 8H6"/>
            <circle cx="10" cy="20" r="1"/>
            <circle cx="18" cy="20" r="1"/>
        </svg>
    </a>

</div>
        </div>
    </div>
</header>
<main id="main" class="wrap page-shell" tabindex="-1">
