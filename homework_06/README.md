# Week 06 — Homework 06: Bookstore Database Design

## Task

Design a bookstore database and document its entities, keys, and relationships in an entity-relationship diagram.

## Files

| File | Purpose |
|---|---|
| `bookstore_erd.md` | Describes the entities, attributes, keys, and relationship cardinalities. |
| `bookstore_db.sql` | Defines the ten-table bookstore schema and explains the normalization approach. |

## How to Run

1. Start Apache and MySQL in XAMPP and open `http://localhost/phpmyadmin`.
2. Create an empty database named `bookstore_db`.
3. Select the database and import `bookstore_db.sql`.
4. Check that all ten tables were created. Open `bookstore_erd.md` to review their relationships.
5. Load sample records separately if you want to populate the tables. The current SQL file creates the schema.

## What I Built

The schema covers books, authors, publishers, categories, customers, orders, order items, and reviews. The `book_authors` and `book_categories` junction tables link books to authors and categories.

## What I Learned

I practiced translating an ERD into SQL and separating book, publisher, author, and category information to reduce duplication.

## Problems and How I Solved Them

A book can have several authors and categories. I used two junction tables with composite primary keys so each book-author or book-category pair can appear only once.

## Demo Video

https://youtu.be/hbGU6_6IQCU?si=BDaBa_ljxI5tN-fY