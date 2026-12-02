<?php
// admin/product-delete.php — delete a product (UC09). POST only, with a
// confirmation page. Deletion is refused when the product appears in
// any existing order (checked in order_items first), so order history
// is never broken. Inactive products stay in the shop history instead.
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';

require_admin();
$page_title = 'Delete Product';
$base_prefix = '../';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    flash('error', 'Product not found.');
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'Security check failed. Please try again.');
        header('Location: products.php');
        exit;
    }
    // Block deletion when the product is in an existing order.
    $check = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = ?');
    $check->execute([$id]);
    if ((int) $check->fetchColumn() > 0) {
        flash('error', 'This product cannot be deleted because it appears in an existing order. You can set it to Inactive instead, so it is hidden from the shop.');
        header('Location: products.php');
        exit;
    }
    $del = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $del->execute([$id]);
    flash('success', 'Product deleted.');
    header('Location: products.php');
    exit;
}

require __DIR__ . '/../includes/header.php';
?>

<h1>Delete Product</h1>
<p>Are you sure you want to delete <strong><?php echo e($product['name']); ?></strong> (<?php echo money((float) $product['price']); ?>)? This cannot be undone.</p>
<p>If this product appears in an existing order, deletion will be refused to protect the order history.</p>

<form action="product-delete.php" method="post">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="id" value="<?php echo (int) $product['id']; ?>">
    <button class="btn btn-danger" type="submit">Yes, Delete This Product</button>
    <a class="btn btn-secondary" href="products.php">Cancel</a>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
