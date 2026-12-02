<?php
// includes/header.php — shared page header and navigation.
// Pages set $page_title and $base_prefix ('../' from admin/ pages, '' otherwise)
// before including this file.
if (!isset($page_title)) {
    $page_title = 'GreenLeaf Nursery & Agro Equipment Store';
}
if (!isset($base_prefix)) {
    $base_prefix = '';
}
$user = current_user();
$flash = get_flash();
$cartQty = cart_count();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> | GreenLeaf Nursery</title>
    <link rel="stylesheet" href="<?php echo e($base_prefix); ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?php echo e($base_prefix); ?>index.php" aria-label="GreenLeaf Nursery home">
            <span class="logo-leaf" aria-hidden="true">&#127807;</span> GreenLeaf Nursery
        </a>
        <nav aria-label="Main navigation">
            <ul class="nav-list">
                <li><a href="<?php echo e($base_prefix); ?>index.php">Home</a></li>
                <li><a href="<?php echo e($base_prefix); ?>products.php">Shop Products</a></li>
                <li><a href="<?php echo e($base_prefix); ?>cart.php">Cart<?php if ($cartQty > 0) echo ' (' . $cartQty . ')'; ?></a></li>
                <?php if ($user): ?>
                    <li><a href="<?php echo e($base_prefix); ?>orders.php">My Orders</a></li>
                    <?php if (is_admin()): ?>
                        <li><a href="<?php echo e($base_prefix); ?>admin/dashboard.php">Admin Dashboard</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo e($base_prefix); ?>logout.php">Logout (<?php echo e($user['full_name']); ?>)</a></li>
                <?php else: ?>
                    <li><a href="<?php echo e($base_prefix); ?>login.php">Login</a></li>
                    <li><a href="<?php echo e($base_prefix); ?>register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
<main class="container">
    <?php if ($flash): ?>
        <p class="flash flash-<?php echo e($flash['type']); ?>" role="status"><?php echo e($flash['message']); ?></p>
    <?php endif; ?>
