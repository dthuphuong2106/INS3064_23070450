# Week 10 — Homework 10: Contact Manager with PDO

## Task

Build a PHP application that lists, searches, adds, edits, and deletes contacts stored in MySQL.

## Files

| File | Purpose |
|---|---|
| `contact_manager/index.php` | Lists contacts, displays the total count, and provides a search form. |
| `contact_manager/add.php` | Validates and inserts a new contact. |
| `contact_manager/edit.php` | Loads and updates an existing contact. |
| `contact_manager/delete.php` | Displays a confirmation page and deletes the selected contact after confirmation. |
| `contact_manager/config.php` | Creates the PDO connection to the `contact_manager` database. |
| `contact_manager/style.css` | Styles the contact list and forms. |

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Check that the `contact_manager` database and its `contacts` table exist. The current Week 10 `setup.sql` is empty. For a fresh local setup, use `database.sql` from the Homework 11 Contact Manager project.
3. Check the local database settings in `contact_manager/config.php`.
4. Add a demo contact, search for it, edit it, and delete it after confirming.

## What I Built

The contact manager displays a list and total count and provides separate pages for adding, editing, and deleting contacts.

## What I Learned

I practiced using PDO prepared statements for database operations and validating form data before saving it.

## Problems and How I Solved Them

I used the contact ID to load and update a specific record. The add and edit pages also check for duplicate email addresses before saving.

## Demo Video

https://youtu.be/4Y1Vk04RysE?si=PwLsJ8OpBzrZyCV0