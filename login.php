<?php
// login.php — login and logout entry point (UC05). Passwords are checked
// with password_verify() against the stored bcrypt hash; the session id
// is regenerated on login (see login_user() in includes/auth.php).
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';

$page_title = 'Login';
$base_prefix = '';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Security check failed. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        // Generic message: do not reveal whether the email exists.
        if ($user && password_verify($password, $user['password_hash'])) {
            login_user($user);
            flash('success', 'Welcome back, ' . $user['full_name'] . '.');
            header('Location: ' . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php'));
            exit;
        }
        $error = 'Incorrect email or password. Please try again.';
    }
}

require __DIR__ . '/includes/header.php';
?>

<h1>Login</h1>

<?php if ($error): ?>
    <div class="error-summary" role="alert" aria-live="assertive"><p><?php echo e($error); ?></p></div>
<?php endif; ?>

<form action="login.php" method="post">
    <?php echo csrf_field(); ?>
    <div class="field">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" value="<?php echo e($email); ?>" required>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button class="btn" type="submit">Login</button>
</form>

<p>Do not have an account? <a href="register.php">Register here</a>.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
