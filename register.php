<?php
// register.php — customer registration (UC04).
// Server-side validation is independent of JavaScript and runs on
// every submit. Entered values are kept (except passwords) when
// validation fails, with a specific inline error under each bad field.
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';

$page_title = 'Register';
$base_prefix = '';
$page_scripts = ['assets/js/validation.js'];

$values = ['full_name' => '', 'email' => '', 'phone' => '', 'address' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors['_form'] = 'Security check failed. Please try again.';
    } else {
        $values['full_name'] = trim($_POST['full_name'] ?? '');
        $values['email'] = trim($_POST['email'] ?? '');
        $values['phone'] = trim($_POST['phone'] ?? '');
        $values['address'] = trim($_POST['address'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($msg = validate_full_name($values['full_name'])) $errors['full_name'] = $msg;
        if ($msg = validate_email($values['email'])) $errors['email'] = $msg;
        if ($msg = validate_phone($values['phone'])) $errors['phone'] = $msg;
        if ($msg = validate_address($values['address'])) $errors['address'] = $msg;
        if ($msg = validate_password($password)) $errors['password'] = $msg;
        if ($confirm !== $password || $confirm === '') $errors['confirm_password'] = 'Passwords do not match.';

        if (empty($errors)) {
            // Email must be unique.
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$values['email']]);
            if ($stmt->fetch()) {
                $errors['email'] = 'An account with this email address already exists. Please log in instead.';
            }
        }

        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, phone, address, password_hash, role)
                 VALUES (?, ?, ?, ?, ?, "customer")'
            );
            $stmt->execute([$values['full_name'], $values['email'], $values['phone'], $values['address'], $hash]);
            flash('success', 'Your account was created. Please log in with your email and password.');
            header('Location: login.php');
            exit;
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<h1>Create Your Account</h1>
<p>Register to place orders. All fields are required. No online payment is taken — payment is Cash on Delivery.</p>

<?php if (!empty($errors)): ?>
    <div class="error-summary" id="error-summary" role="alert" aria-live="assertive" tabindex="-1">
        <h2>Please fix the following errors:</h2>
        <ul>
            <?php foreach ($errors as $msg): ?><li><?php echo e($msg); ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php else: ?>
    <div class="error-summary" id="error-summary" role="alert" aria-live="assertive" tabindex="-1" hidden></div>
<?php endif; ?>

<form id="register-form" action="register.php" method="post" novalidate>
    <?php echo csrf_field(); ?>
    <div class="field">
        <label for="full_name">Full name</label>
        <input type="text" id="full_name" name="full_name" value="<?php echo e($values['full_name']); ?>" required aria-describedby="full_name-error" <?php echo isset($errors['full_name']) ? 'aria-invalid="true" class="input-error"' : ''; ?>>
        <p class="field-error" id="full_name-error" aria-live="polite"><?php echo e($errors['full_name'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" value="<?php echo e($values['email']); ?>" required aria-describedby="email-error" <?php echo isset($errors['email']) ? 'aria-invalid="true" class="input-error"' : ''; ?>>
        <p class="field-error" id="email-error" aria-live="polite"><?php echo e($errors['email'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="phone">Phone number</label>
        <input type="tel" id="phone" name="phone" value="<?php echo e($values['phone']); ?>" required aria-describedby="phone-error" <?php echo isset($errors['phone']) ? 'aria-invalid="true" class="input-error"' : ''; ?>>
        <p class="hint">Sri Lankan number, for example 0771234567 or +94771234567.</p>
        <p class="field-error" id="phone-error" aria-live="polite"><?php echo e($errors['phone'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="address">Delivery address</label>
        <textarea id="address" name="address" rows="3" required aria-describedby="address-error" <?php echo isset($errors['address']) ? 'aria-invalid="true" class="input-error"' : ''; ?>><?php echo e($values['address']); ?></textarea>
        <p class="field-error" id="address-error" aria-live="polite"><?php echo e($errors['address'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required aria-describedby="password-error password-hint" <?php echo isset($errors['password']) ? 'aria-invalid="true" class="input-error"' : ''; ?>>
        <p class="hint" id="password-hint">At least 8 characters, with one uppercase letter, one lowercase letter and one digit.</p>
        <p class="field-error" id="password-error" aria-live="polite"><?php echo e($errors['password'] ?? ''); ?></p>
    </div>
    <div class="field">
        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" required aria-describedby="confirm_password-error" <?php echo isset($errors['confirm_password']) ? 'aria-invalid="true" class="input-error"' : ''; ?>>
        <p class="field-error" id="confirm_password-error" aria-live="polite"><?php echo e($errors['confirm_password'] ?? ''); ?></p>
    </div>
    <button class="btn" type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Log in here</a>.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
