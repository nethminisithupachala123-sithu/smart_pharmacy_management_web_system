<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';
require_role('customer');
$pageTitle = $pageTitle ?? 'My Account';
$current = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | GO-Pharma</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<header class="site-header">
    <div class="container nav-shell">
        <a href="<?= base_url('index.php') ?>" class="brand"><span>GO</span>-Pharma</a>
        <nav class="main-nav open desktop-nav">
            <a href="<?= base_url('products.php') ?>">Shop</a>
            <a href="<?= base_url('cart.php') ?>">Cart</a>
            <a href="<?= base_url('logout.php') ?>">Logout</a>
        </nav>
    </div>
</header>
<main class="customer-area">
    <div class="container account-grid">
        <aside class="account-nav">
            <h3>My Account</h3>
            <a class="<?= $current === 'dashboard.php' ? 'active' : '' ?>" href="<?= base_url('customer/dashboard.php') ?>">Dashboard</a>
            <a class="<?= $current === 'orders.php' ? 'active' : '' ?>" href="<?= base_url('customer/orders.php') ?>">My Orders</a>
            <a class="<?= $current === 'prescriptions.php' ? 'active' : '' ?>" href="<?= base_url('customer/prescriptions.php') ?>">Prescriptions</a>
            <a href="<?= base_url('products.php') ?>">Continue Shopping</a>
        </aside>
        <section class="account-content">
            <h1><?= e($pageTitle) ?></h1>
            <?php show_flash(); ?>
