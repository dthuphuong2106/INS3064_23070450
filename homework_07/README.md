# Week 07 — Homework 07: Advanced Bookstore SQL Queries

## Task

Use joins, aggregate functions, subqueries, and a view to analyze bookstore data.

## Files

| File | Purpose |
|---|---|
| `bookstore_queries.sql` | Contains ten documented queries and creates the `v_book_sales_summary` view. |

## How to Run

1. Start Apache and MySQL in XAMPP and open `http://localhost/phpmyadmin`.
2. Create `bookstore_db` and import the Homework 06 file `bookstore_db.sql` if the schema is not already set up.
3. Load bookstore sample records before demonstrating sales, order, or review results.
4. Select `bookstore_db` and run the statements from `bookstore_queries.sql` in the SQL tab. The account needs permission to create a view for Query 9.

## What I Built

The script includes reports for books and authors, order details, sales by book, customer spending, best-selling authors, prolific reviewers, and monthly revenue. The monthly revenue report includes every month of the current year, including months with no sales.

## What I Learned

I practiced joining multiple tables, filtering grouped results with `HAVING`, and saving a reusable query as a view.

## Problems and How I Solved Them

To include customers without orders, I used a `LEFT JOIN`. Counting order IDs returns zero for those customers, and `COALESCE` displays zero for missing spending totals.

## Demo Video

https://youtu.be/bIdFDersYoo?si=_VAeEwFqZBIFDUSW