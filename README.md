# GreenLeaf Nursery & Agro Equipment Store

A simple PHP 8 / MySQL e-commerce website built for the Unit 09 Web Design & Development assignment. A fictional/demo nursery store in Sri Lanka selling plants, seedlings, gardening tools, watering accessories and agro equipment. Prices are in Sri Lankan Rupees (LKR). **Cash on Delivery only — no online payment and no email sending.**

## Scope

Customers can browse products without an account, search and filter the catalogue, view product details, register, log in, manage a shopping cart, place Cash on Delivery orders and view their own order history. Administrators can manage products, categories and stock, and manage orders and order statuses.

### Use cases implemented

| ID | Use case |
|----|----------|
| UC01 | Browse products (guest allowed) |
| UC02 | Search and filter products |
| UC03 | View product details |
| UC04 | Register customer account |
| UC05 | Login and logout |
| UC06 | Manage shopping cart |
| UC07 | Place order (Cash on Delivery) |
| UC08 | View own order history |
| UC09 | Manage products / categories / stock (admin) |
| UC10 | Manage orders and order status (admin) |

### Out of scope

Online/card payment, email notifications, delivery tracking, product reviews/ratings, discounts/coupons, and multi-image uploads. These were deliberately left out to keep the implementation simple, as required by the assignment.

## How to run locally (XAMPP / WAMP)

Requirements: **PHP 8** and **MySQL** (MariaDB is also fine), e.g. XAMPP or WAMP on Windows.

1. Copy this `project` folder into your web root, e.g. `C:\xampp\htdocs\nursery` (XAMPP) or `C:\wamp64\www\nursery` (WAMP).
2. Start **Apache** and **MySQL** from the XAMPP/WAMP control panel.
3. Create the database by importing `database.sql`:
   - Option A (phpMyAdmin): open http://localhost/phpmyadmin, click **Import**, choose `database.sql`, click **Go**.
   - Option B (command line): `mysql -u root < database.sql` from this folder. This creates the `nursery_agro` database, the 5 tables and the seed data.
4. Database connection: the app reads environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` (see `config/database.php`). With no variables set it uses the local defaults `localhost` / `nursery_agro` / `root` / (empty password), which match a default XAMPP install. If your MySQL user has a password, set the environment variables in your server configuration (see `config.example.php`) — **never commit real credentials**.
5. Open the site: **http://localhost/nursery/** (adjust the folder name if you used a different one).

### Demo logins (fictional demo credentials, seeded by `database.sql`)

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@nursery.demo` | `Admin@123` |
| Customer | `nimal@example.com` | `Customer@123` |

The admin account opens the Admin Dashboard. The customer account can place orders and view its own order history. Remove or change these demo accounts before any real deployment.

### Quick test walkthrough

1. As a guest: open the home page, search for "mango", filter by a category, open a product.
2. Try adding the out-of-stock Wheelbarrow — the Add to Cart button is disabled. The Organic Compost (stock 2) shows "Low Stock".
3. Register a new account (password rules: minimum 8 characters, one uppercase, one lowercase, one digit) or log in as the demo customer.
4. Add products to the cart, change a quantity, place an order at checkout (details are prefilled), and check **My Orders**.
5. Log in as the demo admin: check the dashboard counts and low-stock list, edit a product price/stock, change an order status to Confirmed.

## Folder map

```
project/
├── index.php                Home page (hero, categories, featured products)
├── products.php             Catalogue: search, category filter, sorting
├── product.php              Product details + Add to Cart
├── register.php / login.php / logout.php
├── cart.php                 Shopping cart (session only)
├── checkout.php             Delivery details + Place Order (COD, transaction)
├── order-confirmation.php / orders.php / order-details.php
├── config/
│   └── database.php         PDO connection from environment variables
├── config.example.php       Example environment variables (no real credentials)
├── includes/
│   ├── header.php / footer.php   Shared layout and navigation
│   ├── auth.php             Session, login, require_login / require_admin
│   └── functions.php        Escaping, money, flash, CSRF, validation, cart
├── admin/
│   ├── dashboard.php        Counts + low-stock list
│   ├── products.php / product-form.php / product-delete.php
│   ├── categories.php
│   └── orders.php / order-details.php   (status changes)
├── assets/css/style.css     Custom responsive CSS (design tokens in file)
├── assets/js/validation.js  Registration validation (mirrors server rules)
├── assets/js/cart.js        Minimal: remove-item confirmation only
├── prototype/               Client-only HTML prototypes (no database/storage)
│   ├── custom/              Hand-built CSS prototype pages
│   └── tailwind/            Same pages rebuilt with the Tailwind CDN + NOTES.md
├── docs/deployment.md       InfinityFree deployment workflow (steps 1–9)
├── database.sql             Schema + seed data (5 categories, 16 products)
└── README.md                This file
```

## Database

MySQL, InnoDB, `utf8mb4`. Exactly **5 tables** — see `database.sql` for the full schema:

- `users` — customers and admins (bcrypt `password_hash`, unique email, `role` customer/admin)
- `categories` — product categories (unique name)
- `products` — category foreign key (`ON DELETE RESTRICT`), price > 0, stock >= 0
- `orders` — one row per order, status Pending/Confirmed/Preparing/Delivered/Cancelled, payment method Cash on Delivery
- `order_items` — snapshot of product name and unit price at order time; `ON DELETE CASCADE` from orders

**The cart is held in the PHP session** (`$_SESSION['cart']` maps product_id to quantity). It is **not** stored in the database. It is only written to the database when an order is placed, as rows in `orders` and `order_items` (see the comments in `includes/functions.php` and `checkout.php`).

## Security notes

- **Passwords** are stored only as bcrypt hashes (`password_hash()` / `password_verify()`). No plaintext password appears in code or SQL, except the fictional demo passwords documented in this README and in the `database.sql` comments.
- **SQL injection**: every database query uses PDO prepared statements with bound parameters. Sort orders and order statuses use whitelists, never raw user input.
- **XSS**: all output is escaped with `htmlspecialchars()` via the `e()` helper.
- **CSRF**: every POST form carries a session CSRF token, checked on submit.
- **Server-side validation** runs on every form independently of JavaScript, including the password rules, phone/address rules, product price/stock rules, quantity 1..stock, and order-status values.
- **Session fixation**: `session_regenerate_id()` runs on login.
- **Authorisation**: every admin page/action calls `require_admin()`; non-admins are redirected to login (403-style message for direct POST attempts). Customers can only view their own orders — requesting another customer's order id shows an error and reveals nothing.
- **Checkout integrity**: stock is re-checked inside a transaction with row locks, stock is decremented, and the order is inserted atomically; totals are recomputed from database prices, never from browser-posted prices; empty-cart checkout is blocked.

## Deployment

See **[docs/deployment.md](docs/deployment.md)** for the InfinityFree workflow (steps 1–9). The live URL is added only after a real deployment is carried out; no live URL is claimed here.

## AI-use acknowledgement

AI assistance (Muse) was used to draft and check parts of this code, the seed data and the documentation during development. All code was reviewed against the assignment requirements, and the final responsibility for correctness, testing and submission rests with the student. No real customer data was used at any stage; all accounts, products and prices are fictional demo data.
