<?php
// admin/order-details.php — one order with its items (UC10). The admin
// changes the order status with a POST form; only the five allowed
// status values are accepted, and anything else is rejected.
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';

require_admin();
$page_title = 'Order Details';
$base_prefix = '../';
$allowed = ['Pending', 'Confirmed', 'Preparing', 'Delivered', 'Cancelled'];

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'Security check failed. Please try again.');
    } else {
        $newStatus = $_POST['status'] ?? '';
        if (!in_array($newStatus, $allowed, true)) {
            flash('error', 'Invalid order status. Status was not changed.');
        } else {
            $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$newStatus, $id]);
            flash('success', 'Order status updated to ' . $newStatus . '.');
        }
    }
    header('Location: order-details.php?id=' . $id);
    exit;
}

$stmt = $pdo->prepare('SELECT o.*, u.full_name AS customer_name, u.email AS customer_email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) {
    flash('error', 'Order not found.');
    header('Location: orders.php');
    exit;
}

$items = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
$items->execute([$id]);
$items = $items->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<h1>Order #<?php echo (int) $order['id']; ?></h1>
<p><a href="orders.php">&larr; Back to Orders</a></p>

<table>
    <tbody>
        <tr><th>Customer</th><td><?php echo e($order['customer_name']); ?> (<?php echo e($order['customer_email']); ?>)</td></tr>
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

<h2>Change Order Status</h2>
<form action="order-details.php" method="post" class="inline-form">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="id" value="<?php echo (int) $order['id']; ?>">
    <label for="status">New status</label>
    <select id="status" name="status">
        <?php foreach ($allowed as $s): ?>
            <option value="<?php echo e($s); ?>" <?php echo $order['status'] === $s ? 'selected' : ''; ?>><?php echo e($s); ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Update Status</button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
