BLOOD BANK MANAGEMENT SYSTEM (BMDS)
===================================

OVERVIEW
--------
BMDS is a PHP and MySQL student/demo web application with separate user, donor, and administrator roles.

TECHNOLOGIES
------------
- PHP 8.x
- MySQL / MariaDB
- HTML, CSS, Bootstrap 5
- JavaScript (Bootstrap bundle)
- XAMPP for local development

PROJECT STRUCTURE
-----------------
BMDS_Project/
|-- admin/                 Administrator dashboard and management pages
|-- config/                Database connection
|-- donor/                 Donor dashboard, submission and history
|-- includes/              Shared header, footer and helper functions
|-- user/                  User dashboard
|-- camps-hospitals.php    Camp and hospital directory
|-- database.sql           Database schema and initial stock rows
|-- index.php              Public home page
|-- login.php              Login and role-based redirect
|-- register.php           User/donor registration
|-- request.php            Blood request form
|-- search.php             Blood stock display
|-- my-requests.php        Signed-in user's requests

LOCAL INSTALLATION (XAMPP)
--------------------------
1. Copy the BMDS_Project folder into C:\xampp\htdocs\.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open http://localhost/phpmyadmin/.
4. Import database.sql. It creates/uses the bmds_db database and creates tables if they do not already exist.
5. Check config/db.php. Default local XAMPP credentials are root with an empty password.
6. Open http://localhost/BMDS_Project/ (adjust the URL if you use a parent folder).
7. Create an administrator account using a temporary, local-only setup_admin.php script if one is supplied separately. Do not publish that setup script.

IMPORTANT DATABASE NOTE
-----------------------
The SQL uses CREATE TABLE IF NOT EXISTS. It does not alter existing tables. If you already have a database, back it up before importing any modified schema. This project expects the blood_requests.location column and the blood_stock.units column.

FEATURES
--------
- User and donor registration with password_hash/password_verify authentication.
- Role-based user, donor and admin dashboards.
- Donor submissions remain pending until administrator approval. Approved donations add units to stock.
- Blood requests check recorded stock before submission. Administrator approval rechecks stock and deducts units in a transaction.
- Blood availability page and camp/hospital directory.
- CSRF tokens on form submissions and prepared SQL statements for user input.

TESTING CHECKLIST
-----------------
1. Register a donor and submit a test donation.
2. Sign in as admin and approve the pending donation.
3. Confirm the corresponding stock increases once.
4. Register/sign in as a user and submit a request within available stock.
5. Sign in as admin and approve the request.
6. Confirm stock decreases by the approved quantity.
7. Try a request exceeding stock and confirm it is rejected at submission.
8. Test navigation and role access for all three account types.

SECURITY AND LIMITATIONS
------------------------
- Never publish real user information, database credentials, private database backups or admin passwords.
- Do not publish a first-admin setup script.
- Change default database credentials before any public deployment.
- This is an educational/demo project, not a certified clinical blood inventory system. Do not use it for real medical decisions without professional validation, operational controls and a security review.
- Blood stock numbers are demo records and do not represent verified real-world availability.

RESUME DESCRIPTION
------------------
Blood Bank Management System (PHP, MySQL, Bootstrap)
- Developed a role-based blood bank web application with user, donor and administrator dashboards.
- Implemented donation approval, blood stock tracking, blood requests and stock availability checks.
- Built a camp and hospital directory with responsive Bootstrap interfaces.
GitHub: add your repository URL after publishing the reviewed project.
