<?php
// admin/categories.php — add, edit and delete categories (UC09).
// Deleting a category is blocked while any product uses it, because
// products.category_id has ON DELETE RESTRICT in the database.
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';

require_admin();
$page_title = 'Manage Categories';
$base_prefix = '../';

$errors = [];
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editName = '';
$editDesc = '';
if ($editId > 0) {
    $s = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $s->execute([$editId]);
    if ($row = $s->fetch()) {
        $editName = $row['name'];
        $editDesc = $row['description'] ?? '';
    } else {
        $editId = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'Security check failed. Please try again.');
        header('Location: categories.php');
        exit;
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $catId = (int) ($_POST['id'] ?? 0);
        $check = $pdo->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
        $check->execute([$catId]);
        if ((int) $check->fetchColumn() > 0) {
            flash('error', 'This category cannot be deleted because products still belong to it. Move or delete those products first.');
        } else {
            $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$catId]);
            flash('success', 'Category deleted.');
        }
        header('Location: categories.php');
        exit;
    }
    // Add or update.
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $catId = (int) ($_POST['id'] ?? 0);
    if ($name === '') {
        $errors['name'] = 'Category name is required.';
    }
    if (empty($errors)) {
        try {
            if ($catId > 0) {
                $pdo->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?')->execute([$name, $description, $catId]);
                flash('success', 'Category updated.');
            } else {
                $pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)')->execute([$name, $description]);
                flash('success', 'Category added.');
            }
            header('Location: categories.php');
            exit;
        } catch (PDOException $e) {
            $errors['name'] = 'A category with this name already exists.';
            $editId = $catId;
            $editName = $name;
            $editDesc = $description;
        }
    } else {
        $editId = $catId;
        $editName = $name;
        $editDesc = $description;
    }
}

$categories = $pdo->query(
    'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count
     FROM categories c ORDER BY c.name'
)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<h1>Manage Categories</h1>
<p><a href="dashboard.php">&larr; Back to Dashboard</a></p>

<h2><?php echo $editId > 0 ? 'Edit Category' : 'Add Category'; ?></h2>
<?php if (!empty($errors)): ?>
    <div class="error-summary" role="alert" aria-live="assertive">
        <ul><?php foreach ($errors as $msg): ?><li><?php echo e($msg); ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
<form action="categories.php" method="post">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?php echo $editId; ?>">
    <div class="field">
        <label for="name">Category name</label>
        <input type="text" id="name" name="name" value="<?php echo e($editName); ?>" required>
        <p class="field-error" aria-live="polite"><?php echo e($errors['name'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3"><?php echo e($editDesc); ?></textarea>
    </div>
    <button class="btn" type="submit"><?php echo $editId > 0 ? 'Save Changes' : 'Add Category'; ?></button>
    <?php if ($editId > 0): ?><a class="btn btn-secondary" href="categories.php">Cancel Edit</a><?php endif; ?>
</form>

<h2>All Categories</h2>
<table>
    <thead><tr><th>Name</th><th>Description</th><th>Products</th><th>Actions</th></tr></thead>
    <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?php echo e($cat['name']); ?></td>
                <td><?php echo e($cat['description'] ?? ''); ?></td>
                <td><?php echo (int) $cat['product_count']; ?></td>
                <td>
                    <a href="categories.php?edit=<?php echo (int) $cat['id']; ?>">Edit</a>
                    <form class="inline-form" action="categories.php" method="post" onsubmit="return confirm('Delete this category?');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo (int) $cat['id']; ?>">
                        <button class="btn btn-danger" type="submit" <?php echo (int) $cat['product_count'] > 0 ? 'disabled title="Blocked: products still belong to this category"' : ''; ?>>Delete</button>
                    </form>
                    <?php if ((int) $cat['product_count'] > 0): ?><span class="small">Delete blocked: products exist.</span><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>
