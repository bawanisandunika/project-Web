<?php
// order-confirmation.php — shown after a successful order (UC07).
// Only the customer who placed the order (or an admin) may view it.
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';

require_login();
$user = current_user();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order || ((int) $order['user_id'] !== (int) $user['id'] && !is_admin())) {
    http_response_code(403);
    $page_title = 'Order Not Found';
    $base_prefix = '';
    require __DIR__ . '/includes/header.php';
    echo '<h1>Order Not Found</h1><p>Sorry, this order does not exist or does not belong to your account.</p><p><a href="orders.php">View your orders</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = 'Order Confirmation';
$base_prefix = '';
require __DIR__ . '/includes/header.php';
?>

<h1>Thank You — Your Order Is Placed</h1>
<p class="notice">Your order number is <strong>#<?php echo (int) $order['id']; ?></strong>.
Your order status is <strong><?php echo e($order['status']); ?></strong>.
Payment method: <strong><?php echo e($order['payment_method']); ?></strong> — please pay in cash when your order is delivered.</p>

<table>
    <tbody>
        <tr><th>Order number</th><td>#<?php echo (int) $order['id']; ?></td></tr>
        <tr><th>Order date</th><td><?php echo e($order['created_at']); ?></td></tr>
        <tr><th>Total amount</th><td><?php echo money((float) $order['total_amount']); ?></td></tr>
        <tr><th>Status</th><td><?php echo e($order['status']); ?></td></tr>
        <tr><th>Deliver to</th><td><?php echo e($order['delivery_name']); ?>, <?php echo e($order['delivery_phone']); ?><br><?php echo nl2br(e($order['delivery_address'])); ?></td></tr>
    </tbody>
</table>

<p><a class="btn" href="orders.php">View My Orders</a> <a class="btn btn-secondary" href="products.php">Continue Shopping</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
