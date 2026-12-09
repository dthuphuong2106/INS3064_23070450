CAMPUS BOOKING - INS3064 MIDTERM

Topic:
Campus Services Booking

Vertical slice:
Main table = resources (full CRUD)
Related table = bookings (sample data only)

Files:
- database.sql
- dashboard.php
- db.php
- stats.sql

Setup:
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin.
3. Import/run database.sql.
4. Put all PHP files in:
   C:\xampp\htdocs\campus_booking\
5. Open:
   http://localhost/campus_booking/dashboard.php

Interface:
- Responsive dashboard layout with sidebar and top navigation.
- Summary cards for total resources, available resources, maintenance and bookings.
- Clear create/edit form with validation messages.
- Resource directory table with status badges.
- Client-side search and status filtering.
- Responsive desktop/tablet/mobile layout.
- Plain CSS/JavaScript only; no external frameworks or internet assets.

Security / requirements:
- PDO is used for all database access.
- Prepared statements are used for user-input queries.
- Server-side validation checks required fields, numbers and duplicate resource codes.
- htmlspecialchars() is used when displaying values.
- Delete uses JavaScript confirm().
- A resource with bookings cannot be deleted because the foreign key uses ON DELETE RESTRICT.
