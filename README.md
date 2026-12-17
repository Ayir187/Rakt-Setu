# Rakt-Setu (Blood Donation Management System)

A web-based DBMS project built with PHP, MySQL (XAMPP), HTML, CSS, and JavaScript.

## Features
- **Role-based login** (`admin`, `donor`, and `user`) via `index.php`, routing to `admin.php`, `donor_form.php`, and `user_form.php`
- **Donor registration & eligibility check** requiring age 18+ and weight 45kg+, with automatic matching to existing blood requests by blood group and city
- **Donor appreciation certificate** with Print and PDF download support (`html2pdf.js`)
- **Admin dashboard** showing donor and user counts, registered users, donor removal, and donor-patient matches
- **Blood group & city matching** via `match.php`

## Local Setup (XAMPP)
1. Install and open **XAMPP Control Panel**, then start **Apache** and **MySQL**.
2. Place this folder inside `C:\xampp\htdocs\blood-donation`.
3. Open `http://localhost/phpmyadmin`, create a database named `BloodDonation`, and import `database.sql`.
4. Open `http://localhost/blood-donation/index.php` in your browser.

## Note
This project is built as a local academic demo using default XAMPP credentials (`localhost`, `root`, empty password) and direct SQL queries. It is not hardened for public internet hosting as-is.