<?php
// includes/functions.php — shared helpers used on every page.
// All output escaping, money formatting, flash messages, CSRF tokens,
// validation rules and cart helpers live here so the rules are written
// once and reused by every page (and mirrored in assets/js/validation.js).

declare(strict_types=1);

// Low-stock threshold: products at or below this quantity show "Low Stock".
define('LOW_STOCK_THRESHOLD', 5);

/** Escape output for safe HTML display (prevents XSS). */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Format a number as Sri Lankan rupees, e.g. Rs. 1,250.00 */
function money(float $amount): string
{
    return 'Rs. ' . number_format($amount, 2);
}

/** Stock label for a product row: In Stock / Low Stock / Out of Stock. */
function stock_label(int $stock): string
{
    if ($stock <= 0) {
        return 'Out of Stock';
    }
    if ($stock <= LOW_STOCK_THRESHOLD) {
        return 'Low Stock';
    }
    return 'In Stock';
}

/* ---------------- Flash messages (stored in the session) ---------------- */

/** Store a one-time message to show on the next page load. */
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Return and clear the stored flash message, if any. */
function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/* ---------------- CSRF protection ---------------- */

/** Return the session CSRF token, creating one if needed. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Hidden input field carrying the CSRF token (use inside every POST form). */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Check a submitted CSRF token against the session token. */
function verify_csrf(?string $token): bool
{
    return !empty($token) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/* ---------------- Validation helpers ---------------- */
/* These rules are identical on the server and in assets/js/validation.js:
 * password: minimum 8 characters, at least one uppercase letter,
 * one lowercase letter and one digit. */

function validate_full_name(string $name): ?string
{
    if (mb_strlen(trim($name)) < 2) {
        return 'Please enter your full name (at least 2 characters).';
    }
    return null;
}

function validate_email(string $email): ?string
{
    if (!filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address.';
    }
    return null;
}

/** Sri Lankan phone: 9 digits, or 10 digits starting with 0, or +94 + 9 digits. */
function validate_phone(string $phone): ?string
{
    $clean = preg_replace('/[\s\-]/', '', trim($phone));
    if (!preg_match('/^(?:\+94\d{9}|0\d{9}|\d{9})$/', $clean)) {
        return 'Please enter a valid Sri Lankan phone number (for example 0771234567 or +94771234567).';
    }
    return null;
}

function validate_address(string $address): ?string
{
    if (mb_strlen(trim($address)) < 10) {
        return 'Please enter your full address (at least 10 characters).';
    }
    return null;
}

function validate_password(string $password): ?string
{
    if (mb_strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return 'Password must contain at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        return 'Password must contain at least one lowercase letter.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        return 'Password must contain at least one digit.';
    }
    return null;
}

/* ---------------- Shopping cart ---------------- */
/* The cart is held in the PHP session only ($_SESSION['cart'] maps
 * product_id => quantity). It is NOT stored in the database. The cart
 * is only written to the database when an order is placed (see
 * checkout.php), as rows in orders and order_items. */

/** Return the raw session cart: [product_id => quantity]. */
function get_cart(): array
{
    return $_SESSION['cart'] ?? [];
}

/** Total number of items in the cart (sum of quantities). */
function cart_count(): int
{
    return array_sum(get_cart());
}

/**
 * Expand the session cart into full product rows from the database,
 * with line totals. Prices always come from the database here, never
 * from values posted by the browser.
 */
function cart_details(PDO $pdo): array
{
    $cart = get_cart();
    if (empty($cart)) {
        return ['items' => [], 'total' => 0.0];
    }
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare(
        "SELECT p.*, c.name AS category_name FROM products p
         JOIN categories c ON c.id = p.category_id
         WHERE p.id IN ($placeholders) AND p.is_active = 1"
    );
    $stmt->execute(array_values($ids));
    $items = [];
    $total = 0.0;
    foreach ($stmt->fetchAll() as $row) {
        $qty = (int) $cart[(int) $row['id']];
        $lineTotal = (float) $row['price'] * $qty;
        $total += $lineTotal;
        $row['quantity'] = $qty;
        $row['line_total'] = $lineTotal;
        $items[] = $row;
    }
    return ['items' => $items, 'total' => $total];
}

/** Add a product to the cart, capped at the available stock. Returns error or null. */
function cart_add(PDO $pdo, int $productId, int $quantity): ?string
{
    $stmt = $pdo->prepare('SELECT stock, is_active FROM products WHERE id = ?');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if (!$product || (int) $product['is_active'] !== 1) {
        return 'That product is not available.';
    }
    if ((int) $product['stock'] <= 0) {
        return 'That product is out of stock.';
    }
    if ($quantity < 1) {
        $quantity = 1;
    }
    $current = (int) (get_cart()[$productId] ?? 0);
    $newQty = min($current + $quantity, (int) $product['stock']);
    $_SESSION['cart'][$productId] = $newQty;
    return null;
}
