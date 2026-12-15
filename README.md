# Student Management System

A web-based Student Management System developed using PHP and MySQL. This application helps administrators manage student records through a simple and user-friendly interface.

## Features

- Admin Login and Logout
- Secure Session-Based Authentication
- Add New Student Records
- View All Student Records
- Edit Student Details
- Delete Student Records
- Search Students by Name, Email, or Course
- Input Validation
- Duplicate Email Prevention
- CSRF Protection
- Prepared Statements for Database Operations

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- XAMPP
- Visual Studio Code

## Project Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into the `htdocs` directory.
4. Create a MySQL database named `student_db.sql`.
5. Create the required `students` and `admins` tables.
6. Configure database connection details in `db.php`.
7. Open the project in your browser:

   `http://localhost/student%20management/`

## Database

Database Name: `student_db`

The students table contains:

- id
- name
- email
- phone
- course
- created_at

## Purpose

This project was developed to practice PHP, MySQL, database operations, authentication, and web application development.

## Author

GitHub: https://github.com/bteja2
### Database Setup

1. Open phpMyAdmin.
2. Create or select the `student_db` database.
3. Go to the Import tab.
4. Choose `database/student_db.sql`.
5. Click Import to create the required tables.
6. Configure `db.php` with your local database credentials.

**Note:** Create an admin account separately before logging in.

## Installation Steps

1. Install XAMPP on your computer.
2. Clone or download this repository.
3. Place the project folder inside the XAMPP `htdocs` directory.
4. Start Apache and MySQL from the XAMPP Control Panel.
5. Open phpMyAdmin at `http://localhost/phpmyadmin`.
6. Create a database named `student_db`.
7. Select the database and import the `student_db.sql` file from the project folder.
8. Check the database connection settings in `db.php`.
9. Open the project in your browser:

   `http://localhost/student%20management/login.php`

   Replace `student%20management` with your actual project folder name if it is different.

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- XAMPP
- phpMyAdmin
