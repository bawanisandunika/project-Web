<?php
// orders.php — the logged-in customer's own order history (UC08).
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';

require_login();
$user = current_user();
$page_title = 'My Orders';
$base_prefix = '';

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([(int) $user['id']]);
$orders = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<h1>My Orders</h1>

<?php if (empty($orders)): ?>
    <p>You have not placed any orders yet.</p>
    <p><a class="btn" href="products.php">Browse Products</a></p>
<?php else: ?>
    <table>
        <thead><tr><th>Order No.</th><th>Date</th><th>Total</th><th>Status</th><th>Payment</th><th>Details</th></tr></thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?php echo (int) $o['id']; ?></td>
                    <td><?php echo e($o['created_at']); ?></td>
                    <td><?php echo money((float) $o['total_amount']); ?></td>
                    <td><?php echo e($o['status']); ?></td>
                    <td><?php echo e($o['payment_method']); ?></td>
                    <td><a href="order-details.php?id=<?php echo (int) $o['id']; ?>">View Details</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
