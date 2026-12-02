<?php
// admin/dashboard.php — admin overview (UC09, UC10): counts of products,
// categories and pending orders, plus the low-stock list.
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';

require_admin();
$page_title = 'Admin Dashboard';
$base_prefix = '../';

$productCount = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$categoryCount = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$pendingCount = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();
$orderCount = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();

$lowStock = $pdo->query(
    'SELECT p.*, c.name AS category_name FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.stock <= ' . LOW_STOCK_THRESHOLD . ' ORDER BY p.stock ASC, p.name ASC'
)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<h1>Admin Dashboard</h1>
<p>Welcome, <?php echo e(current_user()['full_name']); ?>. Use the links below to manage products, categories and orders.</p>

<div class="stat-grid">
    <div class="stat"><strong><?php echo $productCount; ?></strong> Products</div>
    <div class="stat"><strong><?php echo $categoryCount; ?></strong> Categories</div>
    <div class="stat"><strong><?php echo $pendingCount; ?></strong> Pending Orders</div>
</div>
<p>Total orders: <?php echo $orderCount; ?></p>

<p>
    <a class="btn" href="products.php">Manage Products</a>
    <a class="btn" href="categories.php">Manage Categories</a>
    <a class="btn" href="orders.php">Manage Orders</a>
    <a class="btn btn-secondary" href="product-form.php">Add New Product</a>
</p>

<h2>Low-Stock Products (<?php echo LOW_STOCK_THRESHOLD; ?> or fewer in stock)</h2>
<?php if (empty($lowStock)): ?>
    <p>No products are low on stock.</p>
<?php else: ?>
    <table>
        <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($lowStock as $p): ?>
                <tr>
                    <td><a href="product-form.php?id=<?php echo (int) $p['id']; ?>"><?php echo e($p['name']); ?></a></td>
                    <td><?php echo e($p['category_name']); ?></td>
                    <td><?php echo money((float) $p['price']); ?></td>
                    <td><?php echo (int) $p['stock']; ?></td>
                    <td><?php echo e(stock_label((int) $p['stock'])); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
