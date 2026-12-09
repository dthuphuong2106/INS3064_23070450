# Week 03 — Homework 03: Registration & Survey Form

## Task

Build a three-page PHP application that validates registration data, collects survey answers, and displays both on a summary page.

## Files

| File | Purpose |
|---|---|
| `register.php` | Validates registration fields and stores the profile in the session. |
| `survey.php` | Validates survey answers and adds them to the session. |
| `summary.php` | Displays the results and clears the session when the user starts over. |
| `style.css` | Provides consistent styling across the three pages. |

## How to Run

1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064/session_03/register.php`
3. Replace `INS3064_23070450` in the URL if your local repository folder has a different name.

## What I Built

- Registration with server-side validation and inline error messages.
- A survey that requires at least one interest.
- A session-based summary with a Start Over button.

## What I Learned

- How to receive form data with `$_POST` and preserve form values after validation errors.
- How to transfer data between pages using `$_SESSION`.
- How to redirect before sending HTML and escape displayed values with `htmlspecialchars()`.

## Problems and How I Solved Them

The summary page needs data from two separate forms. I stored registration and survey data under the same session key and checked that both entries exist before displaying the page.

## Demo Video

[Watch the Homework 03 demo](HOMEWORK_03_YOUTUBE_URL)