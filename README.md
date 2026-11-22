# CIC-IMS — Inventory Management System

A full-stack web-based Inventory Management System built with PHP and MySQL for tracking organizational assets, property assignments, inter-user transfers, archiving, and role-based access control.

🔗 **Live Demo:** [inventorysystem.kesug.com](https://inventorysystem.kesug.com)

## Key Features
- **Inventory & Asset Tracking:** Manage property numbers, categories, articles, locations, units, acquisition dates, estimated life, and stock counts.
- **Asset Assignments & Transfers:** Assign inventory items to end-users and track item transfers across personnel with full history logs.
- **Archiving System:** Archive retired inventory records and completed assignments without losing historical audit trails.
- **Role-Based Access Control (RBAC):** Granular module permissions (`can_access`, `can_create`, `can_read`, `can_update`, `can_delete`) per user role.
- **Audit Trail:** Automated logging of system transactions and inventory updates.

## Tech Stack
- **Backend:** PHP (Object-Oriented `mysqli`)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, JavaScript

## Local Setup
1. Clone this repository into your local web server directory (e.g., `C:\xampp\htdocs\CIC-IMS`).
2. Create a MySQL database named `cic_ims` and import `cic_ims.sql`.
3. Open `global/model.php` and update the database credentials (`$server`, `$username`, `$password`, `$dbname`) with your local MySQL details.
4. Start Apache and MySQL, then visit `http://localhost/CIC-IMS` in your browser.
