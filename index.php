<?php
// index.php — home page (UC01, UC02): hero, category links, featured
// products and a search box. Guests may browse without logging in.
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';

$page_title = 'Home';
$base_prefix = '';

// Categories for the category links.
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

// Featured products: the 6 most recently added active products.
$featured = $pdo->query(
    'SELECT p.*, c.name AS category_name FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.is_active = 1 ORDER BY p.created_at DESC LIMIT 6'
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <h1>Welcome to GreenLeaf Nursery &amp; Agro Equipment Store</h1>
    <p>Healthy plants, quality seedlings, gardening tools and agro equipment —
       delivered to your home in Sri Lanka. Pay with cash when your order arrives (Cash on Delivery).</p>
    <form action="products.php" method="get" role="search">
        <div class="field">
            <label for="q">Search products</label>
            <input type="text" id="q" name="q" placeholder="For example: mango, hose, fertilizer">
        </div>
        <button class="btn" type="submit">Search</button>
    </form>
</section>

<h2>Shop by Category</h2>
<ul class="category-list">
    <?php foreach ($categories as $cat): ?>
        <li><a href="products.php?category=<?php echo (int) $cat['id']; ?>"><?php echo e($cat['name']); ?></a></li>
    <?php endforeach; ?>
</ul>
<p><a href="products.php">View all products &rarr;</a></p>

<h2>Featured Products</h2>
<?php if (empty($featured)): ?>
    <p>No products are available yet. Please check back soon.</p>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($featured as $p): ?>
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

<h2>How Ordering Works</h2>
<ol>
    <li>Browse products and add them to your cart.</li>
    <li>Register or log in, then place your order at checkout.</li>
    <li>Pay in cash when your order is delivered (Cash on Delivery).</li>
</ol>

<?php require __DIR__ . '/includes/footer.php'; ?>
