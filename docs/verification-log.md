# Verification log — GreenLeaf Nursery & Agro Equipment Store (Unit 09)

Date checked: 2 December 2026. This log records what was actually checked on the
development machine, so the test report in the assignment report can be audited.
No live result is claimed here that was not observed.

## Checks actually run (passed)

- **PHP parsing:** all 24 PHP files parsed with a modern PHP parser
  (tree-sitter); no syntax errors. An older PHP 5-era parser was also tried and
  failed on valid PHP 8 syntax (nullable types `?string` and the `??`
  operator); those failures were parser limits, not code errors.
- **SQL data check:** `database.sql` was translated to SQLite preserving the
  tables, seed data and the unique-email rule, and run. Result: 2 users,
  5 categories, 16 products, 0 orders; out-of-stock Wheelbarrow (Steel),
  stock 0; low-stock Organic Compost (5kg Bag), stock 2; a duplicate email
  insert was refused; a sample total (2 x Mango Plant at Rs. 850 + 1 x
  Watering Can at Rs. 1,100) came to Rs. 2,800.00. This checks the data and
  the script's logic; it is not a substitute for a live MySQL import.
- **Passwords:** both demo bcrypt hashes in `database.sql` were verified
  against their documented demo passwords (Admin@123, Customer@123); a wrong
  password was verified to fail.
- **JavaScript:** `node --check` passed on all 3 JavaScript files. A search of
  the prototype code found no `localStorage` or `sessionStorage` use.
- **Guards and tokens:** source search confirmed `require_admin()` on all
  7 admin pages, `require_login()` on all 4 protected customer pages, and
  CSRF tokens on all 11 POST forms.
- **Diagrams and wireframes:** every figure was checked for existence, size
  and readability. The ER diagram and the registration wireframes were
  corrected and rechecked (see the defect log in the report, D-01 to D-03).
- **Hosting check:** InfinityFree features and restrictions were checked by
  web search on 2 December 2026 (PHP 8.4, MySQL 8.0 / MariaDB 11.4,
  phpMyAdmin, 5 GB disk, 50,000 daily hit limit, no remote MySQL, no SSH,
  no hosted email). No hosting account was created and no deployment was
  attempted for this submission.

## Not run — to complete on XAMPP before submission

No live XAMPP run was possible on the development machine used for this
submission: its package lists could not be completed, so PHP and MariaDB
could not be installed there. Before submitting, run the live tests in
Table 20, Part B of the assignment report on XAMPP (import `database.sql`,
follow the README quick test walkthrough, record the observed results),
record the two demonstration videos following the scripts in Appendix C of
the report, and carry out the InfinityFree deployment following
`docs/deployment.md`, adding the live URL and post-deployment evidence
when it is complete. Any defect found during the XAMPP run must be added
to the defect log with a retest, keeping the original result unchanged.
