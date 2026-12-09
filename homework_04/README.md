

# Week 04 — Homework 04: University Database

## Task

Build a relational database that stores university departments, students, instructors, courses, semesters, and enrollments.

## Files

| File | Purpose |
|---|---|
| `university_db.sql` | Creates six tables, loads sample records, and defines keys, indexes, and foreign key constraints. |
| `video_link.txt` | Stores the demonstration video URL. |

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/phpmyadmin`.
3. Create and select an empty database named `university_db`.
4. Open the Import tab and import `university_db.sql`.
5. Open the `students` and `enrollments` tables to check that the sample records were loaded.

## What I Built

The `enrollments` table connects a student to a course and a semester and stores the grade for that enrollment. Foreign keys connect related tables, such as students to departments and courses to instructors.

## What I Learned

I practiced using primary keys, foreign keys, and an enrollment table to represent relationships between students and courses.

## Problems and How I Solved Them

The SQL export assumes that a target database is already selected. I create and select `university_db` in phpMyAdmin before importing the file.

## Demo Video

[Watch the Homework 04 demo](https://youtu.be/2ZhzUVsvGLQ)