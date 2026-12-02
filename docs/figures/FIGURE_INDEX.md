# Figure Index — GreenLeaf Nursery & Agro Equipment Store (Unit 09)

All figures are PNG, white background, black/dark text, palette green #2E7D32 / light green #E8F5E9 / cream #FAF7F0 / dark #1B3A1F / grey #6B7280 / amber #F9A825 / red #D32F2F. No emojis. Regenerate with the scripts in `_scripts/` (`common.py`, `diagrams.py`, `storyboards.py`, `wireframes_mockups.py`) — run each script from its own folder with Python 3 + Pillow.

## Diagrams

| File | Size (px) | Report caption (one line) |
|---|---|---|
| `use-case-diagram.png` | 1400 × 980 | Figure 1: Use case diagram for the GreenLeaf website, showing the Customer and Administrator actors and use cases UC01–UC10, including extend/include relationships. |
| `erd.png` | 1400 × 1000 | Figure 3: Crow's-foot entity–relationship diagram for users, categories, products, orders and order_items, with primary/foreign keys and 1:N relationships. |
| `architecture-diagram.png` | 1400 × 920 | Figure 2: Three-layer system architecture — browser (HTML/CSS/JS), PHP application with session and role checks, and MySQL accessed only through PDO prepared statements. |
| `sequence-order.png` | 1400 × 980 | Figure 4: Sequence diagram for placing an order (UC07), showing validation, the stock check inside one database transaction, order creation, confirmation, and the admin status update. |
| `tailwind-comparison.png` | 1400 × 820 | Figure 5: Comparison of custom CSS (used in this project) and Tailwind CSS for the same register page, with callouts on utility classes, responsive prefixes and repeated classes. |
| `hosting-workflow.png` | 1200 × 980 | Figure 6: Nine-step InfinityFree deployment workflow, from compatibility check to backup; credentials are redacted and are not shown in the report. |

## Storyboards (each sheet: numbered panels, mini wireframe + one-line caption, Alternative note)

| File | Size (px) | Report caption (one line) |
|---|---|---|
| `storyboard-1.png` | 1400 × 940 | Storyboard 1: A new customer registers, finds a plant, adds it to the cart and places a Cash on Delivery order (UC04, UC01, UC06, UC07). |
| `storyboard-2.png` | 1400 × 940 | Storyboard 2: Invalid registration input — empty fields, bad email, weak password and mismatched passwords — is corrected step by step until registration succeeds (UC04). |
| `storyboard-3.png` | 1400 × 940 | Storyboard 3: A returning customer logs in, searches for equipment, orders it and views the order in order history, with empty-cart, out-of-stock and failed-login alternatives noted (UC05, UC02, UC06, UC07, UC08). |
| `storyboard-4.png` | 1400 × 940 | Storyboard 4: An administrator updates product stock and changes an order status from Pending to Delivered (UC09, UC10). |

## Wireframes (simple black/grey boxes, every region labelled, numbered annotations + legend at the bottom of each image; easy to redraw by hand)

| File | Size (px) | Report caption (one line) |
|---|---|---|
| `wireframe-home-desktop.png` | 1200 × 800 | Wireframe 1: Home page (desktop) — hero banner, five category buttons and featured product cards. |
| `wireframe-catalogue-desktop.png` | 1200 × 800 | Wireframe 2: Catalogue page (desktop) — filter panel on the left and product grid with pagination. |
| `wireframe-catalogue-mobile.png` | 420 × 800 | Wireframe 3: Catalogue page (mobile, 420 px) — stacked filters and a one-column product list. |
| `wireframe-search-results.png` | 1200 × 800 | Wireframe 4: Search results page with the prominent NO RESULTS state panel, suggestions and category shortcuts. |
| `wireframe-product-details.png` | 1200 × 800 | Wireframe 5: Product details page — large image, price, stock, description, quantity selector and Add to cart, with the out-of-stock state shown. |
| `wireframe-register-desktop.png` | 1200 × 800 | Wireframe 6: Register page (desktop) — centred form with an error box that appears only on validation failure. |
| `wireframe-register-mobile.png` | 420 × 800 | Wireframe 7: Register page (mobile, 420 px) — full-width stacked fields and full-width Register button. |
| `wireframe-login.png` | 1200 × 800 | Wireframe 8: Log in page — email/password form with a single generic error message for failed login. |
| `wireframe-cart-desktop.png` | 1200 × 800 | Wireframe 9: Shopping cart (desktop) — cart rows with quantity controls, order summary and the empty-cart message. |
| `wireframe-cart-mobile.png` | 420 × 800 | Wireframe 10: Shopping cart (mobile, 420 px) — stacked cart cards, total and full-width checkout button. |
| `wireframe-checkout.png` | 1200 × 800 | Wireframe 11: Checkout page (Cash on Delivery) — delivery details form beside the order summary. |
| `wireframe-order-confirmation.png` | 1200 × 800 | Wireframe 12: Order confirmation page — order number, Pending status, COD payment and links to My Orders. |
| `wireframe-order-history.png` | 1200 × 800 | Wireframe 13: My Orders (order history) — newest-first order table with status labels and order details. |
| `wireframe-admin-dashboard.png` | 1200 × 800 | Wireframe 14: Admin dashboard — count cards, quick links and recent orders table (admin only). |
| `wireframe-admin-products.png` | 1200 × 800 | Wireframe 15: Admin manage-products page — search/filter, product table with Edit/Delete, and the add/edit form. |
| `wireframe-admin-orders.png` | 1200 × 800 | Wireframe 16: Admin manage-orders page — status filter, order rows and the status-change control with a success message. |

## Mockups (coloured, consistent style: green header, cream background, white cards, green buttons)

| File | Size (px) | Report caption (one line) |
|---|---|---|
| `mockup-home.png` | 1200 × 800 | Mockup 1: Home page mockup — hero banner, category row and featured product cards with coloured image tiles, prices and stock labels. |
| `mockup-catalogue.png` | 1200 × 800 | Mockup 2: Catalogue page mockup — filter panel and product grid in the GreenLeaf visual style. |
| `mockup-product.png` | 1200 × 800 | Mockup 3: Product details mockup — image tile, price, stock, description, quantity selector and Add to cart. |
| `mockup-register.png` | 1200 × 800 | Mockup 4: Register page mockup — centred card form in the GreenLeaf visual style. |
| `mockup-cart.png` | 1200 × 800 | Mockup 5: Shopping cart mockup — cart items beside the order summary card with the checkout button. |
| `mockup-admin-dashboard.png` | 1200 × 800 | Mockup 6: Admin dashboard mockup — count cards, quick links and recent orders table. |

## Shared specification used for every figure

- Brand: GreenLeaf Nursery & Agro Equipment Store.
- Use cases: UC01 Browse, UC02 Search/filter, UC03 Product details, UC04 Register, UC05 Login/logout, UC06 Cart, UC07 Place order (COD), UC08 Order history, UC09 Admin products/categories/stock, UC10 Admin orders/status.
- Database: users, categories, products, orders, order_items (users 1:N orders; categories 1:N products; orders 1:N order_items; products 1:N order_items).
- Categories: Plants, Seedlings, Gardening Tools, Watering Accessories, Agro Equipment.

## Verification

All 32 PNG files listed above exist, are non-empty, and have the dimensions shown. Checked 2026-12-02 by opening the files with Pillow and by visually inspecting the use case diagram, ERD, architecture diagram, sequence diagram, storyboard 3, home wireframe, search-results wireframe and home mockup; overlap fixes were applied to the use-case associations, the ERD orders→order_items line, the sequence self-loop label and the headers before delivery.
