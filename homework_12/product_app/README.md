# Week 12 — Homework 12: Product Management System

## Task

Build an MVC application for managing product categories, products, and product images in PHP and MySQL.

## Files

| Path | Purpose |
|---|---|
| `public/index.php` | Front controller and route registration |
| `app/core/` | Routing, PDO connection, form helpers, and image validation |
| `app/controllers/` | Category and product CRUD, form validation, and redirects |
| `app/models/` | Prepared SQL statements, searching, filtering, and pagination |
| `app/views/` | Shared layout and category and product screens |
| `public/css/style.css` | Responsive application styles |
| `public/uploads/` | Local image storage with Apache access rules |
| `config/database.php` | Local database settings |
| `sql/schema.sql` | Database schema and sample catalog |

## How to Run

1. Start Apache and MySQL in XAMPP. PHP 8.1 or later with PDO MySQL and Fileinfo is required.
2. Open `http://localhost/phpmyadmin` and import `sql/schema.sql`. An empty installation starts with three categories and 12 products.
3. Place `product_app` in `C:\xampp\htdocs\INS3064\` and open `http://localhost/INS3064/product_app/`. If you run the copy inside your course repository, add the repository and week folder names to the URL, then open `product_app/public/index.php`.
4. If your local MySQL settings differ from the XAMPP defaults, update your local settings in `config/database.php` or set `PRODUCT_DB_HOST`, `PRODUCT_DB_PORT`, `PRODUCT_DB_NAME`, `PRODUCT_DB_USER`, and `PRODUCT_DB_PASSWORD` as needed. Keep local credentials out of Git.
5. Keep the supplied Apache configuration files when copying the project. Enable Apache mod_rewrite and allow the upload directory's `.htaccess` rules, and PHP must be able to write to `public/uploads/`. For a 2 MB image, `upload_max_filesize` should be at least `2M` and `post_max_size` should be larger, such as `8M`.

## What I Built

- Category and product CRUD, a product detail page, and a category dropdown.
- Optional JPEG, PNG, and GIF images up to 2 MB. Editing a product can keep or replace its current image.
- Partial-name search and category filtering that work together, with ten products per page.
- Field errors, success notices, and redirects after successful form submissions.

## What I Learned

I used the router to dispatch actions, the controllers to validate requests, the models to query MySQL, and the views to render escaped output. Pagination uses the same filters for the count query and the list query.

## Problems and How I Solved Them

Deleting a category can leave products without a category. The foreign key uses `ON DELETE SET NULL`, so those products remain in the catalog and appear as Uncategorized. Image uploads are checked against the extension, detected MIME type, and maximum size before they are saved with a random filename.

## Demo Checks

1. Create a product with a small JPEG or PNG and open its detail page. It should show the same image as the list.
2. Edit the product without choosing an image to keep the current one. Then replace it with a different allowed image.
3. Try an image larger than 2 MB or a file with a mismatched format. The form should show an error.
4. Use Next to reach page 2. Apply a name and category filter together and check that both stay selected.
5. Delete a demo category linked to a product and check that the product is still listed as Uncategorized.

## Demo Video

Homework 12 demo: ADD_YOUTUBE_URL_HERE
