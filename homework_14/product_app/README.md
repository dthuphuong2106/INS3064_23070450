# Week 14 — Homework 14: Product Management Security

Week 14 retains the Week 13 catalog and account features. This version adds centralized CSRF validation, security headers, a database-backed login limiter, fixed parameterized product queries, and authenticated image delivery.

## Setup on XAMPP

1. Start Apache and MySQL. Use PHP 8.1+ with PDO MySQL and Fileinfo.
2. Import this project's `sql/schema.sql` with phpMyAdmin. Confirm that `product_app_week14` contains `categories`, `products`, `users`, and `login_rate_limits`. The schema includes sample catalog data. Use Register to create a Week 14 account.
3. Check the local database settings in `config/database.php`. The defaults are host `127.0.0.1`, port `3306`, user `root`, and an empty password. The `PRODUCT14_DB_*` environment variables can override the defaults.
4. To use the assignment URL, place `product_app` under `C:\xampp\htdocs\INS3064\` and open `http://localhost/INS3064/product_app/`. For a separate homework copy, place it under `INS3064\session_14\` and open `http://localhost/INS3064/session_14/product_app/public/index.php`.
5. Keep the supplied Apache `.htaccess` files. Use Apache with `mod_rewrite` enabled and make `storage/uploads/` writable by PHP. Set `upload_max_filesize` to at least `2M` and `post_max_size` to a larger value such as `8M`. On a deployment with a custom document root, point it at `public/`.
6. For local HTTP, Secure is off. HTTPS automatically enables Secure. If HTTPS terminates at a production proxy, set `PRODUCT14_FORCE_HTTPS=1`. Set `display_errors=Off` and `log_errors=On` in the production PHP configuration.

## Source Map

| File | Purpose |
|---|---|
| `app/core/Csrf.php` | Session-bound form token |
| `app/core/Security.php` | Security response headers |
| `app/core/RateLimiter.php` | Per-IP rolling login limit backed by MySQL |
| `app/core/Auth.php` | Credential verification and session management |
| `app/core/ImageUpload.php` | File validation, private storage, and authenticated streaming |
| `app/models/ProductModel.php` | Fixed prepared statements for filtering and pagination |
| `public/index.php` | Route protection and global POST validation |
| [SECURITY_CHECKLIST.md](SECURITY_CHECKLIST.md) | Implemented controls and audited files |

## Browser Checks

- Register a demo account, sign in, and add a sample product. Check that its thumbnail and detail image both display. Try a valid JPEG, PNG, or GIF under 2 MB and verify that an oversized image is rejected.
- Confirm the five assignment headers in DevTools under Network → Response Headers. Check the Login page, one redirect, and a protected page after login.
- On a demo account, confirm that five failed sign-ins trigger the waiting message. Confirm the HTTP 429 status and `Retry-After` in DevTools. A successful login before the limit is reached clears prior failures. After lockout, wait for the window to reopen before trying correct credentials.
- Open a protected page after logout and confirm it redirects to Login. Refresh the redirected page after a successful form submission and verify that the action is not repeated.

## What I Learned

Centralized form and route checks cover every controller action. Output escaping belongs in the views. Query parameters and image validation belong at the data and upload boundaries.

## Demo Video

Homework 14 demo: ADD_YOUTUBE_URL_HERE
