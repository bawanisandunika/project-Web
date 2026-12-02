# Deployment Guide — InfinityFree

This document describes how to deploy the GreenLeaf Nursery application to InfinityFree free hosting. Follow the steps in order. **All host values below are placeholders marked `[REDACTED]`** — fill them in from your own InfinityFree control panel. Never share or commit real hosting credentials.

> Honest note: this guide documents the deployment workflow. No live deployment has been carried out for this assignment submission, so **no live URL is claimed here**. The live URL is added after a real deployment is completed and smoke-tested.

## Step 1 — Compatibility check

- Confirm the InfinityFree PHP version supports **PHP 8** (check the control panel / a `phpinfo` test file, then delete the test file). The code uses plain PHP 8 with no framework, no Composer and no external PHP packages, so no build step is needed.
- Confirm MySQL is available on the plan (MySQL database + phpMyAdmin) and that the account supports file upload to `htdocs`.
- Confirm the design has no dependency that free hosting cannot provide: there are no cron jobs, no email sending, no payment gateway and no external images — the site uses a coloured initial tile when a product has no image URL.

## Step 2 — Create the InfinityFree account and site

1. Sign up / log in at InfinityFree with your own account.
2. Create a new hosting account / website and note the assigned subdomain, e.g. `[REDACTED]` (for example `your-site` + the InfinityFree domain suffix shown in the panel).
3. Record the control-panel (VistaPanel) login and the FTP details in a private password manager — do **not** write them in this repository.

## Step 3 — Prepare the deployment copy

1. Make a clean copy of the `project` folder containing only the files to publish: all `.php` files, `assets/`, `config/`, `includes/`, `admin/`, `database.sql`, `README.md` and `docs/`. Leave out any local notes, test files or editor backups.
2. Keep the `prototype/` folder out of the live copy if you do not want the prototype pages public, or keep it if the assignment requires it — either way, the prototype pages are client-only and need no database.
3. Check that `config/database.php` still reads the connection from environment variables and contains **no real credentials** (local defaults only).

## Step 4 — Upload the files to `htdocs`

1. Connect with an FTP client (e.g. FileZilla) using the FTP host, username and password from the control panel: host `[REDACTED]`, username `[REDACTED]`, password `[REDACTED]`.
2. Upload the contents of the deployment copy into the site's **`htdocs`** folder, so `index.php` sits directly inside `htdocs` (not inside a subfolder), unless you deliberately want a subfolder URL.
3. Wait for the upload to finish completely, then check in the file manager that `index.php`, `config/database.php`, `includes/`, `admin/` and `assets/` are all present.

## Step 5 — Create the database and import the schema

1. In the control panel, open **MySQL Databases** and create a new database. Note the values shown: database name `[REDACTED]`, username `[REDACTED]`, password `[REDACTED]`, host `[REDACTED]` (InfinityFree uses a hostname such as `sqlXXX.epizy.com` — copy the exact value shown).
2. Open **phpMyAdmin** from the control panel, select the new database, click **Import**, choose the `database.sql` file from this project, and click **Go**.
3. Confirm the import created exactly 5 tables (`users`, `categories`, `products`, `orders`, `order_items`) and that the seed rows are present (5 categories, 16 products, 2 demo users). If the import reports an error, check the error message in phpMyAdmin, fix the cause, and re-import into an empty database.

## Step 6 — Apply the hosting database configuration (environment variables)

1. Set the database connection for the live site using the values from Step 5. Do **not** edit `config/database.php` to hard-code live credentials in the repository copy. On InfinityFree, apply them through the hosting configuration available to you (control-panel environment / `.htaccess` `SetEnv` directives or the hosting panel's PHP settings, as supported):
   - `DB_HOST` = `[REDACTED]` (the MySQL hostname from Step 5)
   - `DB_NAME` = `[REDACTED]`
   - `DB_USER` = `[REDACTED]`
   - `DB_PASS` = `[REDACTED]`
2. If environment variables cannot be set on the account, use a **server-only** configuration file outside the public `htdocs` folder (or a copy of `config/database.php` edited only on the server, never committed) with the same values, and keep a backup of it privately.
3. Verify the site loads without a database error. If it shows "Database connection failed", re-check the four values character by character — a wrong host or database name is the usual cause.

## Step 7 — Paths, permissions and HTTPS checks

1. **Paths**: confirm every page loads from the site root (home, catalogue, product page, login, admin dashboard). Admin links use `../` relative paths, so they work from any subfolder the site is deployed in; if you deployed into a subfolder, check the admin pages too.
2. **Permissions**: files should be readable by the web server (typically `644` for `.php`/`.css`/`.js` files and `755` for folders). Do not make files world-writable.
3. **HTTPS**: enable the free SSL certificate in the control panel (InfinityFree "Free SSL Certificates") and force HTTPS if the option is offered. After enabling, re-check that CSS, links and forms still load and that no "mixed content" warning appears.
4. **Error display**: make sure PHP error display is off for visitors on the live site (errors should be logged, not shown with paths or database details).

## Step 8 — Smoke tests (run through the live site, in order)

1. Home page loads; category links and featured products show.
2. Catalogue search (e.g. "mango"), category filter and price sorting work; a nonsense search shows "No products found..." with a Clear filters link.
3. Product page: in-stock, low-stock and out-of-stock labels are correct; the out-of-stock product cannot be added to the cart.
4. Register a test customer account (use a test email you control), log in, log out, and log back in.
5. Add products to the cart, update a quantity, place a Cash on Delivery order, and confirm the confirmation page shows the order number, total and Pending status.
6. Log in as the demo admin, check the dashboard counts and low-stock list, edit a product, and change the test order's status.
7. Check that a customer cannot view another customer's order by changing the order id in the URL — an error page must appear and nothing must be revealed.
8. Delete the test order data / test account you created if it is no longer needed, and **change or remove the demo admin password** (see Step 9) before sharing the URL.

## Step 9 — Backup and recovery

1. **Backup before every change**: download a copy of `htdocs` by FTP and export the database from phpMyAdmin (Export → Go) after each deployment or content change. Keep dated copies privately (e.g. `backup-YYYY-MM-DD/` + `nursery_agro-YYYY-MM-DD.sql`).
2. **Recovery — files**: if a deployment breaks the site, re-upload the last known-good copy of `htdocs` from the backup.
3. **Recovery — database**: if data is lost or corrupted, create a fresh database, import the latest `.sql` backup in phpMyAdmin, then re-apply the Step 6 connection values and re-run the Step 8 smoke tests. Never restore over a live database without first taking a fresh export of its current state.
4. **Credentials**: if any hosting or database password is ever exposed, change it in the control panel immediately, update the Step 6 configuration, and re-test. The demo accounts seeded by `database.sql` must have their passwords changed (or be deleted) on any public deployment — they are assignment demo credentials only.
