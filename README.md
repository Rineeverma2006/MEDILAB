# MediLab Diagnostics — Diagnostic Lab Booking System

A complete PHP/MySQL mini project using HTML5, CSS3 and vanilla JavaScript. It is designed for XAMPP/WAMP with no build step or framework.

## File tree

```text
medilab/
├── admin/ (dashboard, management CRUD, CSV export)
├── assets/css/style.css
├── assets/js/app.js
├── config/db.php
├── includes/ (header, footer, auth, shared functions)
├── logs/ (activity.log is created on use)
├── uploads/reports/ (uploaded reports)
├── about.php
├── book.php
├── cancel-booking.php
├── database.sql
├── download-report.php
├── index.php
├── login.php
├── logout.php
├── my-bookings.php
├── packages.php
├── profile.php
├── register.php
├── reports.php
├── test-detail.php
└── tests.php
```

## XAMPP setup

1. Install and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy this `medilab` folder to `C:\xampp\htdocs\medilab` (or the matching WAMP `www` directory).
3. Open phpMyAdmin at `http://localhost/phpmyadmin`, choose **Import**, and import `database.sql`. The script creates and seeds `medilab_db`.
4. Open `config/db.php`. The defaults are host `127.0.0.1`, database `medilab_db`, user `root`, blank password. Update the credentials if your local MySQL differs.
5. Ensure `uploads/reports` and `logs` are writable by the PHP/Apache process. The included directories are ready to use.
6. Open **http://localhost/medilab/**.

## Demo accounts

- Admin: `admin@medilab.com` / `Admin@123`
- Sample user: `aarav@example.com` / `User@123`
- Sample user: `ananya@example.com` / `User@123`

Passwords are stored with `password_hash`; sign-in uses `password_verify`. The SQL includes a temporary known bcrypt seed; the first PHP request replaces it with runtime-generated hashes for the three advertised demo credentials. This one-time seed upgrade makes the supplied credentials work while ensuring the active database stores hashes created by the local PHP runtime. You can register more users from the registration page.

## Feature map

- Public home, tests directory with search/category/price sorting and pagination, test detail, packages with included tests, and About/contact form.
- Registration and login with server and browser validation, session regeneration, role checks, CSRF tokens, flash notices, a rotating remember-me cookie, and activity log at `logs/activity.log`.
- Authenticated booking with multi-selection/package pricing, future-date checks, collection options, capacity lock/check in a database transaction, unique booking code, and booking-item snapshots.
- User booking history and cancellation rules, profile/password edits, reports page, and owner-checked PDF/JPG downloads.
- Admin dashboard and data sections for categories, tests, packages/test assignments, time slots, users, bookings/status/payment, report upload, contact messages, testimonials, and CSV export.
- Responsive editorial design, light and dark themes (saved between visits), CSS motion, preloader (once per session), scroll reveals/progress, sticky navigation, mobile menu, counters, FAQ accordions, testimonial controls, booking total, and reduced-motion support.
- Required common pages: `index.php` (Home), `login.php`, `register.php`, and `about.php` (About and Contact). Topic pages include test browsing/details, packages, bookings, reports, profile, and admin management.
- MySQL uses related tables for users, categories, tests, packages, bookings, booking items, reports, contact messages, and related records. Admin pages provide create, read, update, and delete controls where applicable.

## Notes

- Reports accept only server-detected PDF/JPEG MIME types and files up to 8 MB. Files are renamed to random names and served by a PHP ownership check; direct directory listing and PHP execution are denied with `.htaccess` when Apache allows overrides.
- Most report times, prices and slot capacities are demo content and can be edited from the admin area.
- The seeded sample booking dates are relative to the import date only for the upcoming example; the completed example is historical.

## Viva questions and answers

**1. What is PDO?** PDO is PHP's database access layer. This project uses prepared statements to keep user input separate from SQL commands.

**2. How are passwords protected?** Passwords are stored as one-way hashes with `password_hash()` and checked with `password_verify()`; plaintext passwords are never stored.

**3. What is a foreign key?** It enforces a relationship between tables. For example, each booking belongs to a user, and booking items refer to tests.

**4. How does the booking system prevent overbooking?** It locks the selected slot row in a transaction, counts non-cancelled bookings for the requested date and slot, then inserts only if capacity remains.

**5. What is a CSRF token?** A per-session random value included in each POST form and verified by the server to make cross-site form submissions harder.

**6. How do roles work?** The signed-in user's role is kept in the session. Admin routes call `require_admin()` before reading or changing admin data.

**7. How are report files protected?** MIME and size are checked during upload, the filename is randomized, and downloads require an authenticated booking owner (or admin upload path).

**8. What is the many-to-many table for?** `package_tests` connects packages with multiple tests, while each test can appear in multiple packages.

## Public Vercel preview

- Public preview: https://medilab-orcin.vercel.app/
- Vercel serves the interactive front-end preview from `public/`; bookings, profile, and contact demo data stay in the visitor's browser.
- The full PHP and MySQL application remains in this repository. Run it with the XAMPP setup above for persistent database-backed accounts, contact submissions, bookings, and admin CRUD.
