# Week 02 — Homework 02: Student Grade Calculator

## Task

Calculate the average, highest score, lowest score, and letter grade for each student. Display the results in a table sorted by average score from highest to lowest.

## Files

| File | Purpose |
|---|---|
| `grade_calculator.php` | Contains the student data, PHP functions, sorting logic, HTML table, and CSS. |

## How to Run

1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064/session_02/grade_calculator.php`


## What I Built

- A ranked table with each student's scores, statistics, and color-coded letter grade.
- Sample data covering identical scores, a zero score, perfect scores, and an average of exactly 90.

## What I Learned

- How to combine indexed and associative arrays in PHP.
- How to calculate an average with a `for` loop and assign grades with `if/elseif/else`.
- How to sort results with `usort()` and render table rows with `foreach`.

## Problems and How I Solved Them

To handle grade boundaries consistently, I checked the minimum score for each grade from highest to lowest. An average of exactly 90 is assigned grade A.

## Demo Video

[Watch the Homework 02 demo](https://youtu.be/9Bgiyw_NlZc)