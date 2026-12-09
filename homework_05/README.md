# Week 05 — Homework 05: University SQL Queries

## Task

Write ten SQL queries to retrieve and summarize information from the university database created in Homework 04.

## Files

| File | Purpose |
|---|---|
| `university_queries.sql` | Contains ten queries with comments explaining their purpose and expected results. |

## How to Run

1. Start Apache and MySQL in XAMPP and open `http://localhost/phpmyadmin`.
2. Create `university_db` and import the Homework 04 file `university_db.sql` if the database is not already set up.
3. Select `university_db` and open the SQL tab.
4. Copy and run a query from `university_queries.sql`. Compare the result with the comments in the file.

## What I Built

The queries list and rank students, filter courses, retrieve the top three enrollment grades, search course titles, count students by department, and join tables to display instructor and enrollment details.

## What I Learned

I practiced `WHERE`, `LIKE`, `ORDER BY`, `LIMIT`, `JOIN`, `GROUP BY`, and `HAVING`.

## Problems and How I Solved Them

To find students enrolled in multiple courses, I grouped enrollment rows by student and used `HAVING` to keep groups with more than one enrollment.

## Demo Video

(https://youtu.be/2ZhzUVsvGLQ?si=T4YSaHGJO5frArMH)