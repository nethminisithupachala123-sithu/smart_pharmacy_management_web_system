<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'GO-Pharma';
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | GO-Pharma</title>
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<header class="site-header">
    <div class="container nav-shell">
        <a href="<?= base_url('index.php') ?>" class="brand"><span>GO</span>-Pharma</a>
        <form class="nav-search" action="<?= base_url('products.php') ?>" method="get">
            <?= icon('search') ?>
            <input type="search" name="q" placeholder="Search medicine or generic" value="<?= e($_GET['q'] ?? '') ?>">
        </form>
        <button class="menu-toggle" data-menu-toggle><?= icon('menu') ?></button>
        <nav class="main-nav" data-main-nav>
            <a href="<?= base_url('index.php') ?>">Home</a>
            <a href="<?= base_url('products.php') ?>">Medicines</a>
            <a href="<?= base_url('upload_prescription.php') ?>">Prescription</a>
            <a href="<?= base_url('cart.php') ?>" class="cart-link">Cart <span><?= (int)$cartCount ?></span></a>
            <?php if (is_logged_in()): ?>
                <?php if (current_user()['role'] === 'customer'): ?>
                    <a href="<?= base_url('customer/dashboard.php') ?>">My Account</a>
                <?php else: ?>
                    <a href="<?= base_url('admin/dashboard.php') ?>">Admin</a>
                <?php endif; ?>
                <a href="<?= base_url('logout.php') ?>">Logout</a>
            <?php else: ?>
                <a href="<?= base_url('login.php') ?>">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
