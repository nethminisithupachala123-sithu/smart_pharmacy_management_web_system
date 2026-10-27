<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';
require_role(['admin','staff']);
$pageTitle = $pageTitle ?? 'Dashboard';
$user = current_user();
$current = basename($_SERVER['SCRIPT_NAME']);
$menu = [
    ['dashboard.php','Dashboard','dashboard'],
    ['medicines.php','Medicine Stock','pill'],
    ['categories.php','Categories','box'],
    ['suppliers.php','Suppliers','truck'],
    ['sales.php','Sales & Billing','cart'],
    ['customers.php','Customers','users'],
    ['prescriptions.php','Prescriptions','file'],
    ['reports.php','Reports','report']
];
if ($user['role'] === 'admin') {
    $menu[] = ['users.php','System Users','user'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | GO-Pharma Admin</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar" data-sidebar>
        <a href="<?= base_url('admin/dashboard.php') ?>" class="brand admin-brand"><span>GO</span>-Pharma</a>
        <nav class="side-nav">
            <?php foreach ($menu as $item): ?>
                <a class="<?= $current === $item[0] ? 'active' : '' ?>" href="<?= base_url('admin/'.$item[0]) ?>"><?= icon($item[2]) ?><span><?= e($item[1]) ?></span></a>
            <?php endforeach; ?>
        </nav>
        <a class="logout-link" href="<?= base_url('logout.php') ?>"><?= icon('logout') ?><span>Logout</span></a>
    </aside>
    <section class="admin-main">
        <header class="topbar">
            <button class="admin-menu-toggle" data-sidebar-toggle><?= icon('menu') ?></button>
            <div>
                <span class="eyebrow">Smart Pharmacy</span>
                <h1><?= e($pageTitle) ?></h1>
            </div>
            <div class="top-actions">
                <a href="<?= base_url('index.php') ?>" class="soft-link">Website</a>
                <div class="user-chip">
                    <span><?= strtoupper(substr($user['name'],0,1)) ?></span>
                    <div><strong><?= e($user['name']) ?></strong><small><?= e(ucfirst($user['role'])) ?></small></div>
                </div>
            </div>
        </header>
        <div class="content-wrap">
            <?php show_flash(); ?>
