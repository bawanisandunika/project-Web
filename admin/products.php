<?php
// admin/products.php — admin product list (UC09) with search,
// edit links, delete links and stock shown for every product.
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';

require_admin();
$page_title = 'Manage Products';
$base_prefix = '../';

$search = trim($_GET['q'] ?? '');
$sql = 'SELECT p.*, c.name AS category_name FROM products p
        JOIN categories c ON c.id = p.category_id';
$params = [];
if ($search !== '') {
    $sql .= ' WHERE p.name LIKE ? OR c.name LIKE ?';
    $params = ['%' . $search . '%', '%' . $search . '%'];
}
$sql .= ' ORDER BY p.name ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<h1>Manage Products</h1>
<p><a href="dashboard.php">&larr; Back to Dashboard</a></p>

<form action="products.php" method="get" class="filters" role="search">
    <div class="field">
        <label for="q">Search products</label>
        <input type="text" id="q" name="q" value="<?php echo e($search); ?>">
    </div>
    <button class="btn" type="submit">Search</button>
    <?php if ($search !== ''): ?><a class="btn btn-secondary" href="products.php">Clear</a><?php endif; ?>
</form>

<p><a class="btn" href="product-form.php">Add New Product</a></p>

<?php if (empty($products)): ?>
    <p>No products found.</p>
<?php else: ?>
    <table>
        <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?php echo e($p['name']); ?></td>
                    <td><?php echo e($p['category_name']); ?></td>
                    <td><?php echo money((float) $p['price']); ?></td>
                    <td><?php echo (int) $p['stock']; ?> (<?php echo e(stock_label((int) $p['stock'])); ?>)</td>
                    <td><?php echo (int) $p['is_active'] === 1 ? 'Active' : 'Inactive'; ?></td>
                    <td>
                        <a href="product-form.php?id=<?php echo (int) $p['id']; ?>">Edit</a> |
                        <a href="product-delete.php?id=<?php echo (int) $p['id']; ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
