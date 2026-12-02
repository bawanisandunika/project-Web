<?php
// products.php — product catalogue (UC01, UC02): keyword search (q),
// category filter and sorting by name / price. Guests may browse.
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';

$page_title = 'Shop Products';
$base_prefix = '';

$search = trim($_GET['q'] ?? '');
$categoryId = isset($_GET['category']) && $_GET['category'] !== '' ? (int) $_GET['category'] : 0;
$sort = $_GET['sort'] ?? 'name';
// Only these sort orders are allowed (whitelist — never put raw input in SQL).
$sortOptions = [
    'name'       => 'p.name ASC',
    'price_low'  => 'p.price ASC',
    'price_high' => 'p.price DESC',
];
$orderBy = $sortOptions[$sort] ?? $sortOptions['name'];
if (!isset($sortOptions[$sort])) {
    $sort = 'name';
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$sql = 'SELECT p.*, c.name AS category_name FROM products p
        JOIN categories c ON c.id = p.category_id
        WHERE p.is_active = 1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($categoryId > 0) {
    $sql .= ' AND p.category_id = ?';
    $params[] = $categoryId;
}
$sql .= ' ORDER BY ' . $orderBy;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<h1>Shop Products</h1>

<form action="products.php" method="get" class="filters" role="search">
    <div class="field">
        <label for="q">Search</label>
        <input type="text" id="q" name="q" value="<?php echo e($search); ?>" placeholder="Product name or keyword">
    </div>
    <div class="field">
        <label for="category">Category</label>
        <select id="category" name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo (int) $cat['id']; ?>" <?php echo $categoryId === (int) $cat['id'] ? 'selected' : ''; ?>><?php echo e($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="sort">Sort by</label>
        <select id="sort" name="sort">
            <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name (A–Z)</option>
            <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: low to high</option>
            <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: high to low</option>
        </select>
    </div>
    <button class="btn" type="submit">Apply Filters</button>
    <?php if ($search !== '' || $categoryId > 0): ?>
        <a class="btn btn-secondary" href="products.php">Clear filters</a>
    <?php endif; ?>
</form>

<?php if (empty($products)): ?>
    <p>No products found matching your search. Please try different keywords or categories.</p>
    <p><a href="products.php">Clear filters</a> to see all products.</p>
<?php else: ?>
    <p><?php echo count($products); ?> product(s) found.</p>
    <div class="product-grid">
        <?php foreach ($products as $p): ?>
            <article class="card">
                <?php if (!empty($p['image_url'])): ?>
                    <img class="product-image" src="<?php echo e($p['image_url']); ?>" alt="<?php echo e($p['name']); ?>">
                <?php else: ?>
                    <div class="product-tile" aria-hidden="true"><?php echo e(mb_substr($p['name'], 0, 1)); ?></div>
                <?php endif; ?>
                <p class="category-tag"><?php echo e($p['category_name']); ?></p>
                <h3><a href="product.php?id=<?php echo (int) $p['id']; ?>"><?php echo e($p['name']); ?></a></h3>
                <p class="price"><?php echo money((float) $p['price']); ?></p>
                <p class="stock <?php echo (int) $p['stock'] <= 0 ? 'stock-out' : ((int) $p['stock'] <= LOW_STOCK_THRESHOLD ? 'stock-low' : 'stock-in'); ?>">
                    <?php echo e(stock_label((int) $p['stock'])); ?><?php if ((int) $p['stock'] > 0 && (int) $p['stock'] <= LOW_STOCK_THRESHOLD) echo ' — only ' . (int) $p['stock'] . ' left'; ?>
                </p>
                <p><a class="btn" href="product.php?id=<?php echo (int) $p['id']; ?>">View Product</a></p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
