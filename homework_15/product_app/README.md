# Week 15 — Homework 15: Product Management with jQuery AJAX

This version extends the Week 14 product catalog. The product list, search, category filters, pagination, and product mutations update without a full-page reload. Account management and category CRUD use the regular PHP pages.

## Setup on XAMPP

1. Start Apache and MySQL. Use PHP 8.1+ with PDO MySQL and Fileinfo.
2. In phpMyAdmin, import this project's `sql/schema.sql`. Confirm that `product_app_week15` has the `categories`, `products`, `users`, and `login_rate_limits` tables. The schema seeds the catalog. Register a local test account.
3. For the assignment URL, place `product_app` under `C:\xampp\htdocs\INS3064\` and open `http://localhost/INS3064/product_app/`. For a separate Week 15 copy, place it under `INS3064\session_15\` and open `http://localhost/INS3064/session_15/product_app/public/index.php`.
4. Keep both Apache `.htaccess` files and enable `mod_rewrite`. Apache uses these rules for the REST paths. PHP needs write access to `storage/uploads/`. Use `upload_max_filesize=2M` or higher and a larger `post_max_size`, such as `8M`.
5. The local defaults in `config/database.php` use `127.0.0.1:3306` and the XAMPP root account with an empty password. Set the applicable `PRODUCT15_DB_*` variables if your setup differs. HTTPS enables Secure cookies automatically. Set `PRODUCT15_FORCE_HTTPS=1` behind an HTTPS-terminating proxy.
6. The product dashboard loads jQuery 3.7.1 from the CDN. If JavaScript or the CDN is unavailable, the regular product list, links, and PHP forms still work.

## Source Map

| File | Responsibility |
|---|---|
| `app/controllers/ApiController.php` | Authenticated product and category JSON endpoints |
| `app/core/Router.php` | HTTP method dispatch and product ID matching |
| `app/core/JsonResponse.php` | Consistent JSON envelopes and status codes |
| `app/services/ProductService.php` | Shared validation, image handling, and product writes |
| `app/views/products/index.php` | Server-rendered list, filters, and modal form |
| `app/views/products/_product_row.php` | Product row for the regular PHP list |
| `public/js/app.js` | jQuery AJAX, rendering, delayed search, pagination, and form feedback |
| `public/css/style.css` | Responsive styling, modal, notification, and loading indicator |

## API

Paths are relative to the app's `public/` directory. Each endpoint requires a signed-in session. Mutations require a valid CSRF token in the `X-CSRF-Token` header. AJAX requests send `X-Requested-With: XMLHttpRequest`.

| Method and path | Behavior |
|---|---|
| `GET /api/products` | List products with optional `search`, `category_id`, and `page` parameters. Returns `items`, `total`, `page`, and `pages` in `data`. |
| `POST /api/products` | Create a product from multipart form data, including its optional image. Returns HTTP 201. |
| `POST /api/products/{id}` | Update a product from multipart form data. Omit the image to keep the existing file. |
| `DELETE /api/products/{id}` | Delete a product and its stored image. |
| `GET /api/categories` | List category IDs and names in `data.items`. |

Successful responses include `success`, `data`, and `message`. Errors include `success`, `errors`, and `message`. Common error statuses include 401 for an expired session, 403 for an expired form token, 404 for a missing record, 422 for invalid fields, and 500 for unexpected failures.

## Demo Checklist

1. Log in and open Products. Show the product list request in DevTools under Network → Fetch/XHR.
2. Type a product name and pause. Show that the list updates after 300 ms. Change the category while the search term is still present, then clear the search.
3. Add a demo product through the modal and attach a small JPEG or PNG. The view returns to the first page with filters cleared so the new product is visible. Edit it without selecting an image and verify that its original image remains.
4. Delete the demo product and show the row fading out. The list refills the page or moves back a page when the last row on that page is deleted.
5. Try an invalid image on the add form and show the inline error. A network or server failure displays a message and clears the loading indicator.
6. Disable JavaScript and reload. Verify the server-rendered list and regular product forms are available.

## What I Learned

The same PHP service can validate and save products for an HTML form or a JSON endpoint. jQuery renders data with text nodes, while the server-rendered fallback escapes values with the shared HTML helper.

See [SECURITY_CHECKLIST.md](SECURITY_CHECKLIST.md) for the inherited controls and AJAX-specific updates.

## Demo Video

Homework 15 demo: ADD_YOUTUBE_URL_HERE
