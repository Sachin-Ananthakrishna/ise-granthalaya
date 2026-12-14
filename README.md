# MITE Granthalaya — Departmental Library Management System

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap_4.4.1-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white)
![TCPDF](https://img.shields.io/badge/PDF_Reports-TCPDF-E34F26?style=for-the-badge)
![PhpSpreadsheet](https://img.shields.io/badge/Excel_Import-PhpSpreadsheet-217346?style=for-the-badge&logo=microsoftexcel&logoColor=white)
![Status](https://img.shields.io/badge/Status-Active_Departmental_Use-brightgreen?style=for-the-badge)
![NAAC](https://img.shields.io/badge/NAAC_Inspection-Supported-blue?style=for-the-badge)

---

## What the Project Does

**MITE Granthalaya** is a full-stack web application built to digitize and manage departmental library operations for the Department of Information Science & Engineering (ISE), MITE. It centralizes book inventory, student and admin accounts, book issuing and returns, due-date tracking, automated overdue fine calculation, bulk Excel imports, and PDF report generation in one place.

---

## Why the Project Is Useful

- **Replaces Manual Registers:** Digitizes physical library ledgers into a searchable, structured MySQL database.
- **NAAC Inspection Ready:** Generates clean, formatted PDF reports of the complete book catalog and issue/return history for institutional audits and **NAAC accreditation** reviews.
- **Automated Fine & Due Tracking:** Automatically tracks expected vs. actual return dates and calculates overdue fines (`₹2/day`) without manual effort.
- **Fast Catalog Onboarding:** Supports bulk `.xlsx`/`.xls` spreadsheet imports that automatically create missing authors, publishers, and sources.
- **Role-Based Access Control:** Separates student self-service portals from administrative catalog, circulation, and reporting controls.

---

## Tech Stack

- **Backend:** PHP (procedural & modular architecture, `mysqli`)
- **Database:** MySQL / MariaDB (`Granthalaya` schema, UTF-8)
- **Frontend:** HTML5, CSS3, Bootstrap 4.4.1, jQuery
- **PDF Generation:** TCPDF (`admin/tcpdf/`)
- **Excel Import:** PhpSpreadsheet (`phpoffice/phpspreadsheet` via Composer)
- **Web Server:** Apache (`.htaccess` HTTPS redirect support)

---

## Key Features

### Student / User Portal
- **Authentication & Registration:** Student sign-up with USN, email, and mobile number (`signup.php`, `register.php`), login (`index.php`), and session-based logout (`logout.php`).
- **Profile Management:** View profile (`view_profile.php`), update personal details (`edit_profile.php`), and change password (`change_password.php`, `update_password.php`).
- **User Dashboard:** Overview of total available books and currently issued books (`user_dashboard.php`).
- **Catalog Browsing:** View all registered books with details (`user_regbooks.php`).
- **Due Tracking & Fine Calculation:** View currently issued books, issue/return dates, and automatically calculated overdue fines at ₹2/day (`view_issued_book.php`).

### Admin Portal (`admin/`)
- **Admin Authentication & Access Control:** Dedicated admin login (`admin/indexad.php`, `admin/admin_login.php`), profile management, password updates, and ability to add new admin accounts (`admin/add_admin.php`).
- **Admin Dashboard:** Live counts of registered users, total books, categories, authors, and currently issued books (`admin/admin_dashboard.php`, `admin/functions.php`).
- **Book & Catalog Management:**
  - Add, edit, delete, and manage books with book number, edition, price, author, publisher, and source (`admin/add_book.php`, `admin/edit_book.php`, `admin/delete_book.php`, `admin/manage_book.php`, `admin/Regbooks.php`).
  - Manage authors (`admin/add_author.php`, `admin/edit_author.php`, `admin/delete_author.php`, `admin/manage_author.php`).
  - Manage categories (`admin/add_cat.php`, `admin/edit_cat.php`, `admin/delete_cat.php`, `admin/manage_cat.php`, `admin/Regcat.php`).
- **Bulk Book Import:** Upload Excel spreadsheets (`.xlsx` / `.xls`) to bulk-import books, automatically creating missing authors, publishers, and sources (`admin/import_books.php`).
- **Book Issuing & Returns:**
  - Issue books by selecting Book Number (with auto-filled Book Name & Edition via `admin/get_book_details.php`) and Student USN (`admin/issue_book.php`).
  - Track all currently issued books (`admin/view_issued_book.php`).
  - Process book returns with remarks and archive transactions into issue history (`admin/return_book.php`, `admin/issue_history.php`).
- **NAAC-Ready PDF Reporting:**
  - Generate formatted PDF reports of the complete book catalog (`admin/generate_pdf.php`).
  - Generate formatted PDF reports of complete issue & return history (`admin/generate_issue_history_pdf.php`).

---

## Project Structure

```text
Granthalaya/
├── index.php                  # User login page
├── signup.php / register.php  # Student registration
├── user_dashboard.php         # Student dashboard
├── user_regbooks.php          # Browse registered books
├── view_issued_book.php       # Student issued books & fine calculation
├── view_profile.php           # Student profile view
├── edit_profile.php           # Student profile edit
├── change_password.php        # Password change form
├── update_password.php        # Password update handler
├── logout.php                 # Session logout
├── db_config.php              # MySQL database connection (localhost)
├── .htaccess                  # HTTPS rewrite rules
├── bootstrap-4.4.1/           # Bootstrap 4.4.1 & jQuery assets
└── admin/                     # Admin portal
    ├── indexad.php            # Admin login portal
    ├── admin_dashboard.php    # Admin dashboard
    ├── functions.php          # Dashboard metric helpers
    ├── add_book.php           # Add book
    ├── manage_book.php        # Manage books
    ├── edit_book.php          # Edit book
    ├── delete_book.php        # Delete book
    ├── import_books.php       # Bulk Excel import (PhpSpreadsheet)
    ├── add_author.php / manage_author.php / edit_author.php / delete_author.php
    ├── add_cat.php / manage_cat.php / edit_cat.php / delete_cat.php
    ├── issue_book.php         # Issue book to student
    ├── get_book_details.php   # AJAX book lookup
    ├── view_issued_book.php   # Active issued books
    ├── return_book.php        # Return book & log history
    ├── issue_history.php      # Historical issue/return records
    ├── generate_pdf.php       # Book catalog PDF export (TCPDF)
    ├── generate_issue_history_pdf.php # Issue history PDF export (TCPDF)
    ├── add_admin.php          # Create new admin
    ├── Regusers.php / Regbooks.php / Regcat.php
    ├── composer.json          # PHP dependencies (phpoffice/phpspreadsheet)
    └── tcpdf/                 # TCPDF library
```

---

## Setup & Installation

### Prerequisites
- PHP 8.x (or PHP 7.4+) with `mysqli`, `gd`, `mbstring`, and `zip` extensions enabled
- MySQL / MariaDB
- Apache web server (e.g., XAMPP, WAMP, or LAMP)
- [Composer](https://getcomposer.org/) (for `phpoffice/phpspreadsheet`)

### Steps
1. **Clone the repository:**
   ```bash
   git clone https://github.com/Sachin-Ananthakrishna/ise-granthalaya.git
   cd ise-granthalaya
   ```
2. **Install PHP dependencies:**
   ```bash
   cd admin
   composer install
   cd ..
   ```
3. **Configure the database:**
   - Create a MySQL database named `Granthalaya` and import your schema (`users`, `admins`, `books`, `authors`, `category`, `publishers`, `sources`, `issued_books`, `issue_history`).
   - Update `db_config.php` if your database host, username, password, or database name differs from the default local setup:
     ```php
     $connection = mysqli_connect("localhost", "root", "", "Granthalaya");
     ```
4. **Run the application:**
   - Place the project folder in your web server root (e.g., `htdocs/Granthalaya` for XAMPP).
   - Start Apache and MySQL, then open `http://localhost/Granthalaya/` in your browser.
   - Access the Admin Portal at `http://localhost/Granthalaya/admin/indexad.php`.


---

## Who Maintains and Contributes

This project is developed and maintained by **Sachin Ananthakrishna** ([@Sachin-Ananthakrishna](https://github.com/Sachin-Ananthakrishna)).

### Contributing
Contributions, bug reports, and feature suggestions are welcome!

1. **Fork** the repository.
2. **Create a feature branch:**
   ```bash
   git checkout -b feature/your-feature-name
   ```
3. **Commit your changes** with clear, descriptive messages:
   ```bash
   git commit -m "Add: brief description of your change"
   ```
4. **Push** to your fork and **open a Pull Request** describing what was changed and why.
