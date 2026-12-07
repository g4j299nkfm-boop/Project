VELOR - backend update (Cart excluded)

INSTALL (XAMPP / MariaDB)
1. Back up the existing folder and database. Extract into a NEW folder under htdocs, e.g. VELOR_Updated.
2. Copy the original assets/logos and assets/products folders into assets/. The original images were not supplied. Keep existing paths.
3. Start Apache and MySQL. db.php uses database Velora, as in your uploaded connection file; change only $dbname if your actual database is called l or something else.
4. If the database is already imported, DO NOT import Velora.sql again. For an empty new database only, create/select it and import Velora.sql.
5. Import backend_upgrade.sql into the same database. It adds password_hash to users and delivery contact columns to orders. No existing tables are removed. The script uses MariaDB ADD COLUMN IF NOT EXISTS.
6. Open http://localhost/VELOR_Updated/index.php (adjust folder name).
7. Register a new account, then log in. Existing users without a password hash cannot sign in until a password is set; use a new account for this demo.
8. For an admin, register an account first. In phpMyAdmin, select users and set role to admin ONLY for your own admin account. Example: UPDATE users SET role='admin' WHERE email='YOUR_REGISTERED_EMAIL'; Replace the example email. Sign in, then open admin/index.php.

FEATURES
- auth/: register/login/logout/profile; users and password hashes, sessions and role checks.
- shop/: PHP catalogue, category filter, search, product details. Original JS shop remains and reads SQL via catalogue.php.
- techmatch/: budget/use/type filter in PHP. Original form submits to PHP results.
- tech-battle/: compare products using PHP and SQL specs. Original comparison remains interactive; button opens PHP results.
- build-setup/: choose/check/save/load/delete setups for the signed-in user using the original setups and setup_items tables. Original JS draft remains local; use Check and save to MySQL to transfer its selected components to PHP. No new guest tables needed. setup_extension.sql is retained for legacy reference only, do not import for this version.
- checkout/: index redirects to the original checkout UI; place-order.php validates browser cart, reads prices/stock from SQL, saves orders/order_items/payments and updates stock in a transaction. No real payments, delivery, or purchases. The cart clears only after a successful response. Orders are attached to the signed-in user.
- orders/: authenticated customer's order list/details, ownership checked.
- admin/: role-protected dashboard, product add/edit/archive, category add/edit/disable, orders list/status update (details.php), user list. Archive/disable avoids breaking historical FK references. Status changes do not automatically restock cancelled orders. Product admin edits core fields, not image or spec uploads.
- Cart: NO new cart folder/files, no carts/cart_items writes; existing JavaScript cart remains localStorage. Normal checkout reads it and clears it after success.
- Original CSS unchanged. PHP views use the same dark theme/classes, but aren't pixel-identical to the original JS views. Contact and newsletter are still frontend demo features (outside the supplied structure).
- config/ and includes/ provide compatible shared entry points; root legacy files retained. assets/css and assets/js mirror original root css/js paths for the requested structure. Use root js/app.js and css/styles.css as the active files (if editing, update copies too).

LECTURE STYLE
Procedural mysqli_connect, mysqli_query, mysqli_fetch_array, while, for, arrays, IF, SELECT, INSERT. Additional security: SQL escaping, password_hash/password_verify, sessions, CSRF tokens, transactions, JSON bridge. UPDATE/DELETE/JOIN are needed for the project. Never remove the security checks just to shorten code.

TEST CHECKLIST (on your XAMPP)
- Products loaded from MySQL banner; shop category and product details.
- Register -> check users; sign in with correct/incorrect password; log out; edit profile.
- Add an item to existing browser cart -> Checkout -> verify orders, order_items, payments and product stock. Try ordering more than available stock; no order should be created.
- My Orders -> view order details; another user must not see the order.
- Admin login -> products add/edit/archive, category edit, orders status, users list. Customer must receive access denied for admin pages.
- TechMatch submit; Tech Battle compare; Build Setup check, save, load, delete.

VALIDATION LIMITS
PHP and JS syntax checked; database schema inspected. No live MariaDB/MySQL server or mysqli extension in this environment, so full database/browser integration must be tested on XAMPP. Original image files not included.
