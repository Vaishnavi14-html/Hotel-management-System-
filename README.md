# Hotel Landmark — Hotel Website & Booking Request System

A multi-page hotel website for Hotel Landmark, with information pages for rooms, facilities, local attractions, gallery, and hotel updates. The project is being extended with a PHP/MySQL booking-request workflow.

> **Status:** Existing multi-page website plus a new PHP/MySQL booking-request backend. The booking flow records requests as `pending`; it is not a live reservation confirmation or payment system. The database schema and backend have been added, but a clean-environment runtime test is still required before treating deployment as verified.

## Technology stack

### Frontend
- HTML5 and CSS3
- Bootstrap 5
- JavaScript
- Font Awesome and Slick Carousel (existing pages)

### Backend
- PHP 8.1+
- MySQL 8+
- MySQLi with prepared statements and UTF-8 connection settings

## Features

- Hotel home, about, rooms, gallery, blog, and local-attraction pages
- Room categories and indicative nightly rates
- Booking-request form with guest, room, and date validation
- CSRF token validation for booking submissions
- Prepared SQL statements
- Transaction-based room-row locking and overlapping-date check
- Booking reference and pending status after successful insert
- Escaped output and generic database error handling

## Project structure

```text
hotel management project/
└── hotel management project/
    ├── index.html
    ├── aboutus.html
    ├── rooms.html
    ├── booking.html                 # original static form
    ├── booking.php                  # PHP booking workflow
    ├── config/
    │   └── database.php
    ├── database/
    │   └── schema.sql
    ├── home.css
    └── assets/
```

## Local setup

1. Install XAMPP (Apache, PHP 8.1+, and MySQL).
2. Copy or clone this repository into the XAMPP `htdocs` directory.
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open phpMyAdmin and import `hotel management project/hotel management project/database/schema.sql`.
5. Configure database environment variables for PHP:
   - `DB_HOST` (default: `127.0.0.1`)
   - `DB_PORT` (default: `3306`)
   - `DB_NAME` (default: `hotel_landmark`)
   - `DB_USER` (default: `root`)
   - `DB_PASSWORD` (default: empty for a standard local XAMPP setup)
6. Open the site through Apache, not by double-clicking the PHP file:
   `http://localhost/Hotel-management-System-/hotel%20management%20project/hotel%20management%20project/booking.php`

For local XAMPP, environment variables may be configured in the Apache/PHP environment. Never commit real database passwords.

## Booking workflow

1. Guest opens `booking.php`.
2. PHP creates a session-bound CSRF token.
3. The server validates guest details, room type, and dates.
4. A database transaction locks the selected room inventory row.
5. The backend checks for overlapping pending or confirmed bookings.
6. A valid request is stored with `pending` status and a reference number.

The current schema seeds one inventory row per room category. It is a learning/demo inventory model, not a multi-room hotel inventory system. Payment processing, guest accounts, staff confirmation, email notifications, and cancellation management are not implemented.

## Security notes

- Use prepared statements for SQL input.
- Keep credentials outside tracked files.
- Use HTTPS and secure session cookie settings before deployment.
- Add rate limiting, booking abuse protection, staff authorization, and audit logging before production use.
- Do not collect or store payment card details in this application.

## Known limitations and next steps

- The original static `booking.html` remains for reference; use `booking.php` for backend booking requests.
- Some existing navigation links may still refer to the old `booke.html` filename and need a full link audit.
- Room rates are demo values in PHP and should be moved into database-backed room/rate tables.
- Add automated PHP integration tests and test the full workflow against a clean MySQL database.
- Add staff-side booking review and confirmation only after role-based authorization is implemented.

## Project status

**Status:** Website prototype with an initial PHP/MySQL booking-request backend. Not production-ready.
