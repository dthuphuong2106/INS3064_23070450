# Week 13 — Homework 13: Product Management Authentication

## Task

Extend the Week 12 PHP and MySQL product catalog with account registration and authentication. Product and category pages require login. The catalog retains CRUD, image uploads, search, filters, and pagination.

## Files

| Path | Purpose |
|---|---|
| `public/index.php` | Starts the session, protects routes, and checks POST form tokens. |
| `app/core/Auth.php` | Creates authenticated sessions and manages persistent login and logout. |
| `app/controllers/AuthController.php` | Handles registration, login, and logout. |
| `app/controllers/UserController.php` | Displays the profile, updates email, and changes passwords. |
| `app/models/UserModel.php` | Uses prepared statements for account and remember-token operations. |
| `app/views/auth/` and `app/views/user/` | Render authentication and account forms. |
| `sql/schema.sql` | Creates the Week 13 database, account table, and demo catalog. |

## How to Run

1. Start Apache and MySQL in XAMPP. Use PHP 8.1 or later with PDO MySQL and Fileinfo.
2. In phpMyAdmin, open **Import** and select this project's `sql/schema.sql`. Check that `product_app_week13` contains the `users`, `categories`, and `products` tables. This database is separate from the Week 12 catalog.
3. Confirm the local settings in `config/database.php`. The defaults use host `127.0.0.1`, port `3306`, user `root`, and an empty password. If your XAMPP uses another port or account, configure the corresponding `PRODUCT13_DB_*` environment values or update your local config. Keep credentials out of Git.
4. If you place `product_app` in `C:\xampp\htdocs\INS3064\`, open `http://localhost/INS3064/product_app/`. If you keep the app in the class repository under `week-13/homework/`, append `/week-13/homework/product_app/public/index.php` to the repository's localhost URL. Use an unoccupied folder if a copy of Week 12 already uses the assignment URL.
5. Click **Register** to create your test account, then log in. The schema includes demo products and categories. It does not seed user accounts.
6. Keep the Apache `.htaccess` files when copying the app and allow PHP to write to `public/uploads/` if you test uploads.

## What I Built

- Registration validates unique usernames and emails. Passwords are stored as hashes created with `password_hash()` and checked with `password_verify()`.
- Login regenerates the session ID and stores the user ID and username in the session. Shared routing redirects logged-out users to Login and logged-in users away from Login and Register.
- Remember Me uses a 30-day cookie with a random token. The database stores its SHA-256 digest and expiry. A successful persistent login rotates the token and keeps the original expiry. There is one saved token per account.
- The profile displays username, email, and registration date. It accepts an email update and a password change after current-password verification.
- Logout clears the session, cookie, and database token. A password change also revokes saved logins and invalidates other sessions when they next make a request.
- Form errors appear alongside the form. Success notices are displayed once after redirects.

## What I Learned

PHP sessions keep an authenticated user signed in across pages. A persistent cookie can establish a new session after the browser loses its session cookie. The browser stores the token while MySQL stores a digest of it.

## Problems and How I Solved Them

The same app needs to run over HTTP in XAMPP and HTTPS when deployed. I scoped the cookies to the application's public directory, enabled HttpOnly and SameSite=Lax, and enabled Secure when HTTPS is detected. Set `PRODUCT13_FORCE_HTTPS=1` when HTTPS terminates at your production proxy.

## Demo Checks

1. Open Products or Categories while logged out. Confirm that the browser redirects to Login.
2. Register a test account. Check that registration sends you to Login with a success notice. Try an incorrect password, then log in with either your username or email.
3. Update the email in Profile. Change the password and check that the new password works after logout.
4. Log in with **Remember me** selected. In the browser's storage panel, delete only the session cookie named `INS3064W13` for this app, keeping `remember_me`. Open Products and confirm that the app signs you back in and issues a new session cookie.
5. Log out. Open Products again and confirm that it sends you back to Login. In phpMyAdmin, check that the demo account's `remember_token` is NULL.

## Demo Video

Homework 13 demo: ADD_YOUTUBE_URL_HERE
