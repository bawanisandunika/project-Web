<?php
// cart.php — shopping cart (UC06). Quantities are updated and items
// removed with plain POST forms. Line totals and the grand total are
// always recomputed from database prices, never from browser values.
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';

$page_title = 'Shopping Cart';
$base_prefix = '';
$page_scripts = ['assets/js/cart.js'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'Security check failed. Please try again.');
    } else {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $action = $_POST['action'] ?? '';
        if ($action === 'remove') {
            unset($_SESSION['cart'][$productId]);
            flash('success', 'Item removed from your cart.');
        } elseif ($action === 'update') {
            $quantity = (int) ($_POST['quantity'] ?? 1);
            $stmt = $pdo->prepare('SELECT stock FROM products WHERE id = ? AND is_active = 1');
            $stmt->execute([$productId]);
            $row = $stmt->fetch();
            if (!$row) {
                unset($_SESSION['cart'][$productId]);
                flash('error', 'That product is no longer available and was removed from your cart.');
            } elseif ($quantity <= 0) {
                unset($_SESSION['cart'][$productId]);
                flash('success', 'Item removed from your cart.');
            } else {
                // Quantity is capped at the available stock (1..stock).
                $_SESSION['cart'][$productId] = min($quantity, (int) $row['stock']);
                if ($quantity > (int) $row['stock']) {
                    flash('error', 'Quantity was reduced to the available stock (' . (int) $row['stock'] . ').');
                } else {
                    flash('success', 'Cart updated.');
                }
            }
        }
    }
    header('Location: cart.php');
    exit;
}

$cart = cart_details($pdo);

require __DIR__ . '/includes/header.php';
?>

<h1>Your Shopping Cart</h1>

<?php if (empty($cart['items'])): ?>
    <p>Your cart is empty.</p>
    <p><a class="btn" href="products.php">Browse Products</a></p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Line Total</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php foreach ($cart['items'] as $item): ?>
                <tr>
                    <td><a href="product.php?id=<?php echo (int) $item['id']; ?>"><?php echo e($item['name']); ?></a><br><span class="category-tag"><?php echo e($item['category_name']); ?></span></td>
                    <td><?php echo money((float) $item['price']); ?></td>
                    <td>
                        <form class="inline-form" action="cart.php" method="post">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo (int) $item['id']; ?>">
                            <input type="hidden" name="action" value="update">
                            <label class="small" for="qty-<?php echo (int) $item['id']; ?>">Quantity</label>
                            <input type="number" id="qty-<?php echo (int) $item['id']; ?>" name="quantity" value="<?php echo (int) $item['quantity']; ?>" min="1" max="<?php echo (int) $item['stock']; ?>" required>
                            <button class="btn btn-secondary" type="submit">Update</button>
                        </form>
                        <span class="small"> (<?php echo (int) $item['stock']; ?> in stock)</span>
                    </td>
                    <td><?php echo money((float) $item['line_total']); ?></td>
                    <td>
                        <form class="inline-form" action="cart.php" method="post" data-confirm-remove>
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo (int) $item['id']; ?>">
                            <input type="hidden" name="action" value="remove">
                            <button class="btn btn-danger" type="submit">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><th colspan="3">Grand Total</th><th colspan="2"><?php echo money((float) $cart['total']); ?></th></tr>
        </tfoot>
    </table>
    <p>
        <a class="btn" href="checkout.php">Proceed to Checkout</a>
        <a class="btn btn-secondary" href="products.php">Continue Shopping</a>
    </p>
    <p class="notice">Payment is Cash on Delivery only. You pay in cash when your order arrives.</p>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
