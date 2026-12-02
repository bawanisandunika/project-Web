<?php
// api/index.php — Vercel serverless front-controller for GreenLeaf Nursery.
// Routes all dynamic PHP requests to the corresponding page in the project root
// or admin/ directory while keeping local XAMPP / php -S setups unchanged.

declare(strict_types=1);

$root = dirname(__DIR__);
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$route = ltrim($uriPath, '/');

if ($route === '') {
    $route = 'index.php';
} elseif ($route === 'admin' || $route === 'admin/') {
    $route = 'admin/dashboard.php';
}

$allowed = [
    'index.php',
    'products.php',
    'product.php',
    'register.php',
    'login.php',
    'logout.php',
    'cart.php',
    'checkout.php',
    'order-confirmation.php',
    'orders.php',
    'order-details.php',
    'admin/dashboard.php',
    'admin/products.php',
    'admin/product-form.php',
    'admin/product-delete.php',
    'admin/categories.php',
    'admin/orders.php',
    'admin/order-details.php',
];

if (!in_array($route, $allowed, true)) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

$target = $root . '/' . $route;
if (!is_file($target)) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

$_SERVER['SCRIPT_NAME'] = '/' . $route;
$_SERVER['PHP_SELF'] = '/' . $route;

chdir(dirname($target));
require $target;
