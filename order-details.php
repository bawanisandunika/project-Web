<?php
// order-details.php — one order with its items (UC08). A customer may
// only view their own orders: requesting another customer's order id
// shows an error and reveals nothing about that order.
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

$items = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
$items->execute([$id]);
$items = $items->fetchAll();

$page_title = 'Order #' . $id;
$base_prefix = '';
require __DIR__ . '/includes/header.php';
?>

<h1>Order #<?php echo (int) $order['id']; ?></h1>

<table>
    <tbody>
        <tr><th>Order date</th><td><?php echo e($order['created_at']); ?></td></tr>
        <tr><th>Status</th><td><?php echo e($order['status']); ?></td></tr>
        <tr><th>Payment method</th><td><?php echo e($order['payment_method']); ?></td></tr>
        <tr><th>Deliver to</th><td><?php echo e($order['delivery_name']); ?>, <?php echo e($order['delivery_phone']); ?><br><?php echo nl2br(e($order['delivery_address'])); ?></td></tr>
    </tbody>
</table>

<h2>Items</h2>
<table>
    <thead><tr><th>Product</th><th>Unit Price</th><th>Quantity</th><th>Line Total</th></tr></thead>
    <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo e($item['product_name']); ?></td>
                <td><?php echo money((float) $item['unit_price']); ?></td>
                <td><?php echo (int) $item['quantity']; ?></td>
                <td><?php echo money((float) $item['line_total']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3">Grand Total</th><th><?php echo money((float) $order['total_amount']); ?></th></tr></tfoot>
</table>

<p><a href="orders.php">&larr; Back to My Orders</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
