# Security Checklist — Homework 15

The checked items describe the controls implemented in the source. The README lists the browser checks for the local XAMPP installation.

## 1. CSRF Protection

- [x] `app/core/Csrf.php` generates a 32-byte random token for the session and compares submitted values with `hash_equals()`.
- [x] All forms carry the token, including authentication, logout, profile, password change, category and product CRUD, and the product filter form.
- [x] `public/index.php` rejects missing or invalid tokens with HTTP 403 before any HTML POST or API POST/DELETE action runs. The API accepts the token in the request header and returns JSON errors.
- [x] Login regenerates the session ID and replaces the prior CSRF token.

## 2. Output Escaping

- [x] The shared `e()` helper uses `htmlspecialchars()` with `ENT_QUOTES | ENT_SUBSTITUTE` and UTF-8.
- [x] Audited `layout.php`, `error.php`, and the templates under `auth/`, `user/`, `categories/`, and `products/`. Names, titles, option labels, field values, descriptions, errors, flash notices, URLs, and image alt text are escaped. AJAX product and category labels are inserted using jQuery text nodes.

## 3. SQL Injection Prevention

- [x] Audited `UserModel.php`, `CategoryModel.php`, `ProductModel.php`, and `RateLimiter.php`. SQL text is authored in the source. User values are bound as data.
- [x] Product list and count statements use fixed SQL with optional filter parameters. Page size and offset are bound as integers.
- [x] `app/core/Database.php` sets `PDO::ATTR_EMULATE_PREPARES` to `false`.

## 4. Security Headers

- [x] `app/core/Security.php` sets `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `X-XSS-Protection: 1; mode=block`, and `Referrer-Policy: strict-origin-when-cross-origin`.
- [x] CSP keeps the sources specified by the assignment and restricts form submissions, base URLs, object embedding, and framing.
- [x] The app loads delete confirmation from a same-origin script file. The headers are set for PHP pages, redirects, error and JSON API responses, and authenticated image responses. The script policy permits the jQuery CDN.
- [x] `X-XSS-Protection` is included for the assignment. Output escaping and CSP are the application controls.

## 5. Login Rate Limiting

- [x] `RateLimiter.php` uses the server's `REMOTE_ADDR` as the client address and stores a key derived from it in `login_rate_limits`.
- [x] An InnoDB transaction serializes checks per client address. Only failures in the preceding 15 minutes are counted.
- [x] The fifth failure starts the lockout. The response uses HTTP 429, a remaining-time message, and `Retry-After`. A successful login clears that address's failure record.
- [x] Expired rows are occasionally removed in small batches.

## 6. File Upload Security

- [x] JPEG, PNG, and GIF extensions are explicitly allowed. The actual file size is capped at 2 MB.
- [x] `ImageUpload.php` uses `finfo_file()` and `getimagesize()` to check the file, then stores it under a randomized filename.
- [x] Images live in `storage/uploads/`, outside the `public/` document root. Apache rules deny direct access under an XAMPP parent directory. The product image route requires an authenticated session and resolves stored images by product ID.

## 7. Authentication Security

- [x] Account passwords use `password_hash(PASSWORD_DEFAULT)` and `password_verify()`.
- [x] Login regenerates the session ID. Sessions expire after 30 minutes of inactivity. A valid Remember Me cookie can establish a new session.
- [x] Remember Me uses a random token with a 30-day expiry. MySQL stores its hash. The token rotates after automatic login and is revoked by logout or password change.
- [x] Session and Remember Me cookies use HttpOnly, SameSite=Lax, and Secure on HTTPS.

## 8. Additional Measures

- [x] Application errors display a short message and log diagnostics on the server. Error display is disabled at bootstrap.
- [x] Database settings are in `config/database.php` with local environment overrides.
- [x] User uploads are excluded from Git. The app sends `Cache-Control: no-store` for authenticated data and images.
