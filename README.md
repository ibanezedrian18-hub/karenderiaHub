# KarenderiaHub — Secure Filipino Food Ordering & Restaurant Management System

KarenderiaHub is a full-stack **PHP 8+ / MySQL (MariaDB) / Bootstrap 5** E-Commerce Food Ordering, Kitchen Inventory, Walk-In POS, and Restaurant Management System built for small Filipino restaurants and karenderias.

## Key Features
- **Two Separate Login Portals:**
  - **Customer Portal** (`/customer/login.php`, `/customer/register.php`) with secure Remember-Me tokens, password strength enforcement, and expiring single-use password reset tokens.
  - **Protected Admin & Staff Portal** (`/admin/login.php`) with no public registration, login rate-limiting, temporary lockouts, session inactivity expiration, and role-based routing.
- **Role-Based Access Control (RBAC):**
  - `Customer`: Browse menu, cart, pickup/delivery checkout (Cash on Pickup, Cash on Delivery, GCash with verification), 7-stage live order tracking, personal transaction history, and profile management.
  - `Staff / Cashier`: Operational dashboard (`/staff/dashboard.php`), incoming order queue (`/staff/orders.php`), Walk-In POS with cash/change calculation and receipt printing (`/staff/pos.php`), and cash/GCash payment recording (`/staff/payments.php`).
  - `Administrator / Owner`: Analytics dashboard with Chart.js graphs (`/admin/dashboard.php`), Food Product & Recipe management, Categories, Order Management, Kitchen Inventory with negative-stock prevention and auto-deduction, Payment & GCash Proof verification, Daily/Weekly/Monthly/Annual Sales Reports with CSV export, User & Staff Management, Administrator Permission Management, Audit Logs, and Store Settings.

## Installation Guide (XAMPP & phpMyAdmin)

1. **Place the Project in XAMPP `htdocs`**
   - Copy the `karenderiahub` folder into `C:\xampp\htdocs\karenderiahub\`.
2. **Start Apache & MySQL**
   - Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. **Import the Database**
   - Open `http://localhost/phpmyadmin`.
   - Click **Import**, select `database/karenderiahub.sql`, and click **Go**.
   - This creates the `karenderiahub` database, all 22 normalized tables, foreign keys, permissions, sample categories, 16 Filipino food dishes, ingredients, and recipes.
4. **Configure Least-Privilege Database Credentials (Recommended)**
   - By default, `config/database.php` connects using `127.0.0.1`, database `karenderiahub`, user `root`, empty password for local XAMPP convenience.
   - For production or hardened XAMPP setups, create a limited-privilege MySQL user and place credentials outside the public web directory at `C:\xampp\karenderiahub_db_config.php` (one level above `APP_ROOT`):
     ```sql
     CREATE USER 'karenderia_app'@'localhost' IDENTIFIED BY 'StrongRandomPassword!';
     GRANT SELECT, INSERT, UPDATE, DELETE ON karenderiahub.* TO 'karenderia_app'@'localhost';
     FLUSH PRIVILEGES;
     ```
     ```php
     <?php
     return [
         'host'   => '127.0.0.1',
         'dbname' => 'karenderiahub',
         'user'   => 'karenderia_app',
         'pass'   => 'StrongRandomPassword!',
     ];
     ```
5. **Initialize the First Administrator Account**
   - Visit `http://localhost/karenderiahub/admin/setup.php` in your browser (or run `php database/seed_admin.php` from the CLI).
   - Once the first administrator account is created, `admin/setup.php` **locks permanently**.
6. **Launch & Use**
   - Customer Storefront: `http://localhost/karenderiahub/`
   - Admin & Staff Portal: `http://localhost/karenderiahub/admin/login.php`

## Architecture & Testing Documentation
See [docs/ARCHITECTURE_AND_TESTING.md](docs/ARCHITECTURE_AND_TESTING.md) for the System Architecture, Use Case Diagram, Data Flow Diagram, Entity Relationship Diagram (ERD), and Security Test Matrix.
