# Week 09 — Homework 09: PHP Calculator with Exception Handling

## Task

Build a PHP calculator that validates input, handles calculation errors, and keeps a history of successful calculations.

## Files

| File | Purpose |
|---|---|
| `calculator.php` | Contains the calculator form, arithmetic logic, custom exceptions, and session history. |
| `.htaccess` | Configures Apache to deny direct web access to the error log. |
| `calculator_errors.log` | Records calculator errors when PHP can write to the file. |

## How to Run

1. Start Apache in XAMPP.
2. Open `calculator.php` through localhost. 
3. Try `12 + 3` to check the result and history, then try `10 / 0` to check the error message.

## What I Built

The calculator supports addition, subtraction, multiplication, division, modulo, and exponentiation. Successful calculations appear in the session history.

## What I Learned

I practiced throwing and catching custom exceptions, storing history in `$_SESSION`, and recording errors in a local log.

## Problems and How I Solved Them

I used separate exception classes for division by zero, invalid operators, and invalid input so the calculator can display a specific error message.

## Demo Video

https://youtu.be/i3VFxziJsGs?si=PfnEWq-6cogzOYdl