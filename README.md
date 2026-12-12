# CampusHub — Student Management System

A responsive, beginner-friendly full-stack student management application built with **HTML, CSS, JavaScript, PHP, and MySQL**.

## Features
- Secure administrator login with PHP sessions and password hashing
- Dashboard with student, course, enrollment, and grade totals
- Student CRUD (create, read, update, delete), search, and validation
- Course CRUD
- Student-course enrollment management
- Grade recording for enrolled students
- Prepared SQL statements, HTML output escaping, and CSRF tokens
- Responsive layout for desktop, tablet, and mobile

## Requirements
- PHP 8.0+ with PDO MySQL enabled
- MySQL 5.7+ or MariaDB
- Laragon, XAMPP, or another PHP/MySQL local server
- A modern browser

## Install with Laragon
1. Extract the ZIP file.
2. Copy the `student_management_system` folder into `C:\laragon\www\`.
3. Start **Apache/Nginx** and **MySQL** in Laragon.
4. Open phpMyAdmin or HeidiSQL.
5. Import `database.sql`. It creates the `student_management_system` database and its tables.
6. Open `config/config.php` and check the database settings:
   - `DB_HOST`: usually `localhost`
   - `DB_NAME`: `student_management_system`
   - `DB_USER`: usually `root`
   - `DB_PASS`: usually blank in a default Laragon installation
   - `BASE_URL`: `/student_management_system` if you kept the folder name
7. Visit `http://localhost/student_management_system/setup.php`.
8. Create your first administrator account. Use a strong password of at least 8 characters.
9. **Delete `setup.php` from the project folder after creating the administrator.**
10. Open `http://localhost/student_management_system/login.php` and sign in.

## Install with XAMPP
1. Copy the folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql`, then follow steps 6–10 above.

## First use
1. Sign in as the administrator.
2. Add courses from **Courses**.
3. Add student records from **Students**.
4. Create enrollments from **Enrollments**.
5. Record grades from **Grades**.

## Important notes
- The first account created by `setup.php` has the `admin` role.
- Only administrators can add/edit/delete courses, create enrollments, record grades, and delete students. Other signed-in roles can view pages. This starter project does not yet include separate self-service teacher/student dashboards or account management.
- This is an educational portfolio starter. Before public deployment, add rate limiting, password reset, audit logging, stricter authorization for each record, production HTTPS/cookie settings, and environment-based secrets. Do not publish database credentials.
- If your folder name differs, update `BASE_URL` in `config/config.php`.

## Project structure
```text
student_management_system/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/config.php
├── includes/
│   ├── auth.php
│   ├── header.php
│   └── footer.php
├── students/
├── courses/
├── enrollments/
├── grades/
├── database.sql
├── setup.php
├── login.php
├── logout.php
├── dashboard.php
└── README.md
```
