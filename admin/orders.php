<?php
// admin/orders.php — all orders (UC10), with a status filter.
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';

require_admin();
$page_title = 'Manage Orders';
$base_prefix = '../';

$statusFilter = $_GET['status'] ?? '';
$allowed = ['Pending', 'Confirmed', 'Preparing', 'Delivered', 'Cancelled'];
if ($statusFilter !== '' && !in_array($statusFilter, $allowed, true)) {
    $statusFilter = '';
}

$sql = 'SELECT o.*, u.full_name AS customer_name, u.email AS customer_email
        FROM orders o JOIN users u ON u.id = o.user_id';
$params = [];
if ($statusFilter !== '') {
    $sql .= ' WHERE o.status = ?';
    $params[] = $statusFilter;
}
$sql .= ' ORDER BY o.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<h1>Manage Orders</h1>
<p><a href="dashboard.php">&larr; Back to Dashboard</a></p>

<form action="orders.php" method="get" class="filters">
    <div class="field">
        <label for="status">Filter by status</label>
        <select id="status" name="status">
            <option value="">All statuses</option>
            <?php foreach ($allowed as $s): ?>
                <option value="<?php echo e($s); ?>" <?php echo $statusFilter === $s ? 'selected' : ''; ?>><?php echo e($s); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn" type="submit">Filter</button>
    <?php if ($statusFilter !== ''): ?><a class="btn btn-secondary" href="orders.php">Clear</a><?php endif; ?>
</form>

<?php if (empty($orders)): ?>
    <p>No orders found.</p>
<?php else: ?>
    <table>
        <thead><tr><th>Order No.</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th>Payment</th><th>Details</th></tr></thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?php echo (int) $o['id']; ?></td>
                    <td><?php echo e($o['customer_name']); ?><br><span class="category-tag"><?php echo e($o['customer_email']); ?></span></td>
                    <td><?php echo e($o['created_at']); ?></td>
                    <td><?php echo money((float) $o['total_amount']); ?></td>
                    <td><?php echo e($o['status']); ?></td>
                    <td><?php echo e($o['payment_method']); ?></td>
                    <td><a href="order-details.php?id=<?php echo (int) $o['id']; ?>">View / Update Status</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
