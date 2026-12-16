# Student Management System

A web-based Student Management System developed using PHP and MySQL to manage student records efficiently.

## Project Overview

This application allows an administrator to securely manage student information through a simple and user-friendly dashboard.

## Features

- Admin Login and Logout
- Session-based Authentication
- Add New Student Records
- View All Students
- Edit and Delete Student Records
- Search Students by Name, Email, and Course
- Input Validation
- Duplicate Email Prevention
- Prepared SQL Statements
- CSRF Protection
- Dashboard with Total Student Count
- Recently Added Students Section
  
- ## Screenshots

### Admin Login
![Admin Login](screenshots/login.png)

### Dashboard
![Dashboard](https://github.com/bteja2/Student-management-system/raw/refs/heads/main/Screenshot%202026-12-16%20204041.png)

### View Students
![View Students](screenshots/view_students.png)

### Add Student
![Add Student](screenshots/add_student.png)

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- XAMPP
- Visual Studio Code
- Git and GitHub

## Installation Steps

1. Install and start XAMPP.
2. Start Apache and MySQL.
3. Clone or download this repository into the `htdocs` folder.
4. Open phpMyAdmin.
5. Create the database using the `student_db.sql` file.
6. Copy `config.local.example.php` to `config.local.php`.
7. Update the database credentials in `config.local.php`.
8. Open the project in your browser:

   `http://localhost/student%20management/login.php`

## Database Configuration

The project uses a separate local configuration file to store database connection details.

- `db.php` handles the database connection.
- `config.local.php` stores local database credentials.
- `config.local.example.php` provides a sample configuration.

Do not upload your actual `config.local.php` file to GitHub.

## Default Admin Account

Create an administrator account using the project's admin setup process. Do not publish real admin passwords in this repository.

## Project Purpose

This project was developed to practice PHP, MySQL database connectivity, CRUD operations, authentication, and basic web application security.

## Author

**Teja**

GitHub: https://github.com/bteja2
