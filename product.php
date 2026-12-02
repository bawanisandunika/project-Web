<?php
// product.php — product details (UC03) and Add to Cart (UC06).
// Guests may view details; adding to the cart works for guests too
// (the cart lives in the session) and login is required at checkout.
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare(
    'SELECT p.*, c.name AS category_name FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.id = ? AND p.is_active = 1'
);
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    $page_title = 'Product Not Found';
    $base_prefix = '';
    require __DIR__ . '/includes/header.php';
    echo '<h1>Product Not Found</h1><p>Sorry, this product does not exist or is no longer available.</p><p><a href="products.php">Back to all products</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// Handle Add to Cart (POST, with CSRF check).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'Security check failed. Please try again.');
    } else {
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
        $error = cart_add($pdo, (int) $product['id'], $quantity);
        if ($error) {
            flash('error', $error);
        } else {
            flash('success', $product['name'] . ' was added to your cart.');
            header('Location: cart.php');
            exit;
        }
    }
    header('Location: product.php?id=' . (int) $product['id']);
    exit;
}

$page_title = $product['name'];
$base_prefix = '';
require __DIR__ . '/includes/header.php';
$stock = (int) $product['stock'];
$inCart = (int) (get_cart()[(int) $product['id']] ?? 0);
$maxQty = max(0, $stock - $inCart);
?>

<p><a href="products.php">&larr; Back to all products</a></p>

<div class="detail-layout">
    <div>
        <?php if (!empty($product['image_url'])): ?>
            <img class="product-image" style="height:240px" src="<?php echo e($product['image_url']); ?>" alt="<?php echo e($product['name']); ?>">
        <?php else: ?>
            <div class="product-tile large" role="img" aria-label="<?php echo e($product['name']); ?>"><?php echo e(mb_substr($product['name'], 0, 1)); ?></div>
        <?php endif; ?>
    </div>
    <div>
        <p class="category-tag">Category: <a href="products.php?category=<?php echo (int) $product['category_id']; ?>"><?php echo e($product['category_name']); ?></a></p>
        <h1><?php echo e($product['name']); ?></h1>
        <p class="price"><?php echo money((float) $product['price']); ?></p>
        <p class="stock <?php echo $stock <= 0 ? 'stock-out' : ($stock <= LOW_STOCK_THRESHOLD ? 'stock-low' : 'stock-in'); ?>">
            <?php echo e(stock_label($stock)); ?><?php if ($stock > 0 && $stock <= LOW_STOCK_THRESHOLD) echo ' — only ' . $stock . ' left in stock'; ?>
        </p>
        <p><?php echo nl2br(e($product['description'] ?? '')); ?></p>

        <?php if ($stock <= 0): ?>
            <p><button class="btn btn-disabled" type="button" disabled>Add to Cart — Out of Stock</button></p>
            <p>This product is currently out of stock and cannot be added to the cart.</p>
        <?php else: ?>
            <form action="product.php?id=<?php echo (int) $product['id']; ?>" method="post">
                <?php echo csrf_field(); ?>
                <div class="field">
                    <label for="quantity">Quantity (maximum <?php echo $maxQty > 0 ? $maxQty : 1; ?> available)</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $maxQty > 0 ? $maxQty : 1; ?>" required>
                    <?php if ($inCart > 0): ?>
                        <p class="hint">You already have <?php echo $inCart; ?> of this item in your cart.</p>
                    <?php endif; ?>
                </div>
                <button class="btn" type="submit" <?php echo $maxQty <= 0 ? 'disabled' : ''; ?>>Add to Cart</button>
            </form>
            <?php if ($maxQty <= 0): ?>
                <p>You already have all available stock of this item in your cart.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
