<?php
// admin/product-form.php — add and edit products (UC09).
// Server validation: name is required, price must be greater than 0,
// stock must be 0 or more, and the category must exist.
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';

require_admin();
$page_title = 'Product Form';
$base_prefix = '../';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$values = ['name' => '', 'description' => '', 'price' => '', 'stock' => '0', 'category_id' => '', 'image_url' => '', 'is_active' => '1'];
$errors = [];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    if (!$existing) {
        flash('error', 'Product not found.');
        header('Location: products.php');
        exit;
    }
    $values = [
        'name' => $existing['name'],
        'description' => $existing['description'] ?? '',
        'price' => $existing['price'],
        'stock' => (string) $existing['stock'],
        'category_id' => (string) $existing['category_id'],
        'image_url' => $existing['image_url'] ?? '',
        'is_active' => (string) $existing['is_active'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors['_form'] = 'Security check failed. Please try again.';
    } else {
        $values['name'] = trim($_POST['name'] ?? '');
        $values['description'] = trim($_POST['description'] ?? '');
        $values['price'] = trim($_POST['price'] ?? '');
        $values['stock'] = trim($_POST['stock'] ?? '');
        $values['category_id'] = trim($_POST['category_id'] ?? '');
        $values['image_url'] = trim($_POST['image_url'] ?? '');
        $values['is_active'] = isset($_POST['is_active']) ? '1' : '0';

        if ($values['name'] === '') {
            $errors['name'] = 'Product name is required.';
        }
        if (!is_numeric($values['price']) || (float) $values['price'] <= 0) {
            $errors['price'] = 'Price must be greater than 0.';
        }
        if (!ctype_digit($values['stock']) || (int) $values['stock'] < 0) {
            $errors['stock'] = 'Stock must be 0 or more.';
        }
        $categoryIds = array_column($categories, 'id');
        if (!in_array((int) $values['category_id'], array_map('intval', $categoryIds), true)) {
            $errors['category_id'] = 'Please select an existing category.';
        }

        if (empty($errors)) {
            $imageUrl = $values['image_url'] === '' ? null : $values['image_url'];
            if ($isEdit) {
                $stmt = $pdo->prepare(
                    'UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, stock = ?, image_url = ?, is_active = ? WHERE id = ?'
                );
                $stmt->execute([(int) $values['category_id'], $values['name'], $values['description'], (float) $values['price'], (int) $values['stock'], $imageUrl, (int) $values['is_active'], $id]);
                flash('success', 'Product updated.');
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO products (category_id, name, description, price, stock, image_url, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([(int) $values['category_id'], $values['name'], $values['description'], (float) $values['price'], (int) $values['stock'], $imageUrl, (int) $values['is_active']]);
                flash('success', 'Product added.');
            }
            header('Location: products.php');
            exit;
        }
    }
}

$page_title = $isEdit ? 'Edit Product' : 'Add Product';
require __DIR__ . '/../includes/header.php';
?>

<h1><?php echo $isEdit ? 'Edit Product' : 'Add New Product'; ?></h1>
<p><a href="products.php">&larr; Back to Products</a></p>

<?php if (!empty($errors)): ?>
    <div class="error-summary" role="alert" aria-live="assertive">
        <h2>Please fix the following errors:</h2>
        <ul><?php foreach ($errors as $msg): ?><li><?php echo e($msg); ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form action="product-form.php<?php echo $isEdit ? '?id=' . $id : ''; ?>" method="post">
    <?php echo csrf_field(); ?>
    <div class="field">
        <label for="name">Product name</label>
        <input type="text" id="name" name="name" value="<?php echo e($values['name']); ?>" required>
        <p class="field-error" aria-live="polite"><?php echo e($errors['name'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Select a category</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo (int) $cat['id']; ?>" <?php echo (string) $cat['id'] === (string) $values['category_id'] ? 'selected' : ''; ?>><?php echo e($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <p class="field-error" aria-live="polite"><?php echo e($errors['category_id'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?php echo e($values['description']); ?></textarea>
    </div>
    <div class="field">
        <label for="price">Price (LKR)</label>
        <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo e($values['price']); ?>" required>
        <p class="field-error" aria-live="polite"><?php echo e($errors['price'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="stock">Stock quantity</label>
        <input type="number" id="stock" name="stock" step="1" min="0" value="<?php echo e($values['stock']); ?>" required>
        <p class="field-error" aria-live="polite"><?php echo e($errors['stock'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="image_url">Image URL (optional — leave blank to use the coloured initial tile)</label>
        <input type="text" id="image_url" name="image_url" value="<?php echo e($values['image_url']); ?>">
    </div>
    <div class="field">
        <input type="checkbox" id="is_active" name="is_active" value="1" <?php echo $values['is_active'] === '1' ? 'checked' : ''; ?>>
        <label for="is_active" style="display:inline">Active (shown in the shop)</label>
    </div>
    <button class="btn" type="submit"><?php echo $isEdit ? 'Save Changes' : 'Add Product'; ?></button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
