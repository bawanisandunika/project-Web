<?php
// checkout.php — place an order (UC07), Cash on Delivery only.
// Login is required. Delivery details are prefilled from the account.
// Stock is re-checked inside a database transaction: rows are locked,
// stock is verified and decremented, then the order and its items are
// inserted. Any shortfall rolls the whole order back. Totals are
// recomputed from database prices — never from browser-posted prices.
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';

require_login();
$user = current_user();
$page_title = 'Checkout';
$base_prefix = '';

$cart = cart_details($pdo);
if (empty($cart['items'])) {
    flash('error', 'Your cart is empty. Add products before checking out.');
    header('Location: cart.php');
    exit;
}

$values = [
    'delivery_name'    => $user['full_name'],
    'delivery_phone'   => $user['phone'],
    'delivery_address' => $user['address'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors['_form'] = 'Security check failed. Please try again.';
    } else {
        $values['delivery_name'] = trim($_POST['delivery_name'] ?? '');
        $values['delivery_phone'] = trim($_POST['delivery_phone'] ?? '');
        $values['delivery_address'] = trim($_POST['delivery_address'] ?? '');

        if ($msg = validate_full_name($values['delivery_name'])) $errors['delivery_name'] = $msg;
        if ($msg = validate_phone($values['delivery_phone'])) $errors['delivery_phone'] = $msg;
        if ($msg = validate_address($values['delivery_address'])) $errors['delivery_address'] = $msg;

        // Re-read the cart from the database in case stock changed.
        $cart = cart_details($pdo);
        if (empty($cart['items'])) {
            $errors['_form'] = 'Your cart is empty. Add products before checking out.';
        }

        if (empty($errors)) {
            try {
                $pdo->beginTransaction();
                $total = 0.0;
                $lines = [];
                // Lock each product row, verify stock, then decrement it.
                foreach ($cart['items'] as $item) {
                    $stmt = $pdo->prepare('SELECT id, name, price, stock FROM products WHERE id = ? FOR UPDATE');
                    $stmt->execute([(int) $item['id']]);
                    $row = $stmt->fetch();
                    if (!$row) {
                        throw new Exception('Product "' . $item['name'] . '" is no longer available.');
                    }
                    if ((int) $row['stock'] < (int) $item['quantity']) {
                        throw new Exception('Not enough stock for "' . $row['name'] . '". Only ' . (int) $row['stock'] . ' left.');
                    }
                    $lineTotal = (float) $row['price'] * (int) $item['quantity'];
                    $total += $lineTotal;
                    $lines[] = [
                        'product_id'   => (int) $row['id'],
                        'product_name' => $row['name'],
                        'unit_price'   => (float) $row['price'],
                        'quantity'     => (int) $item['quantity'],
                        'line_total'   => $lineTotal,
                    ];
                    $upd = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
                    $upd->execute([(int) $item['quantity'], (int) $row['id']]);
                }

                $stmt = $pdo->prepare(
                    'INSERT INTO orders (user_id, total_amount, status, payment_method, delivery_name, delivery_phone, delivery_address)
                     VALUES (?, ?, "Pending", "Cash on Delivery", ?, ?, ?)'
                );
                $stmt->execute([(int) $user['id'], $total, $values['delivery_name'], $values['delivery_phone'], $values['delivery_address']]);
                $orderId = (int) $pdo->lastInsertId();

                $itemStmt = $pdo->prepare(
                    'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                foreach ($lines as $line) {
                    $itemStmt->execute([$orderId, $line['product_id'], $line['product_name'], $line['unit_price'], $line['quantity'], $line['line_total']]);
                }
                $pdo->commit();

                // The cart is session-only; clear it now the order is placed.
                $_SESSION['cart'] = [];
                header('Location: order-confirmation.php?id=' . $orderId);
                exit;
            } catch (Exception $ex) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $errors['_form'] = $ex->getMessage();
            }
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<h1>Checkout</h1>

<div class="notice">
    <p><strong>Payment method: Cash on Delivery.</strong> No online payment is taken.
    Please pay in cash when your order is delivered.</p>
</div>

<h2>Order Summary</h2>
<table>
    <thead><tr><th>Product</th><th>Quantity</th><th>Line Total</th></tr></thead>
    <tbody>
        <?php foreach ($cart['items'] as $item): ?>
            <tr>
                <td><?php echo e($item['name']); ?></td>
                <td><?php echo (int) $item['quantity']; ?></td>
                <td><?php echo money((float) $item['line_total']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="2">Grand Total</th><th><?php echo money((float) $cart['total']); ?></th></tr></tfoot>
</table>

<?php if (!empty($errors)): ?>
    <div class="error-summary" role="alert" aria-live="assertive" tabindex="-1">
        <h2>Please fix the following errors:</h2>
        <ul><?php foreach ($errors as $msg): ?><li><?php echo e($msg); ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<h2>Delivery Details</h2>
<form action="checkout.php" method="post">
    <?php echo csrf_field(); ?>
    <div class="field">
        <label for="delivery_name">Full name</label>
        <input type="text" id="delivery_name" name="delivery_name" value="<?php echo e($values['delivery_name']); ?>" required>
        <p class="field-error" aria-live="polite"><?php echo e($errors['delivery_name'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="delivery_phone">Phone number</label>
        <input type="tel" id="delivery_phone" name="delivery_phone" value="<?php echo e($values['delivery_phone']); ?>" required>
        <p class="field-error" aria-live="polite"><?php echo e($errors['delivery_phone'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="delivery_address">Delivery address</label>
        <textarea id="delivery_address" name="delivery_address" rows="3" required><?php echo e($values['delivery_address']); ?></textarea>
        <p class="field-error" aria-live="polite"><?php echo e($errors['delivery_address'] ?? ''); ?></p>
    </div>
    <button class="btn" type="submit">Place Order — Cash on Delivery</button>
    <a class="btn btn-secondary" href="cart.php">Back to Cart</a>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
