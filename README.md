# Student Management System

A college student management system built with Laravel 12.

## Features

- Login with three roles: **admin**, **teacher**, **student**
- Departments, students and subjects management (admin)
- Teacher accounts, and assigning teachers to subjects (admin)
- Daily attendance with percentage report (admin, teacher)
- Marks entry and result card with grade and GPA (admin, teacher)
- Student portal: students see their own results and attendance
- Admin dashboard with department-wise student and attendance charts

## Tech Stack

- PHP 8.2+, Laravel 12
- MySQL
- Bootstrap 5, Chart.js

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL (for example XAMPP)

## Setup

1. Clone the project and install packages:

```bash
git clone https://github.com/abdillahishfaqawan/student-management-system.git
cd student-management-system
composer install
```

2. Create the environment file and app key:

```bash
copy .env.example .env
php artisan key:generate
```

3. Create an empty database named `student_management` in phpMyAdmin, then edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management
DB_USERNAME=root
DB_PASSWORD=
```

4. Create the tables and the admin account:

```bash
php artisan migrate --seed
```

5. Start the server:

```bash
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.

## Default Login (for local testing only)

| Role  | Email               | Password    |
|-------|---------------------|-------------|
| Admin | admin@college.test  | password123 |

Teacher and student accounts are created by the admin from the Teachers and Students pages.
Change the admin password before using the project anywhere other than your own computer.

## Roles

| Role    | Can do                                                       |
|---------|--------------------------------------------------------------|
| Admin   | Everything                                                   |
| Teacher | Attendance and marks for the subjects assigned to them       |
| Student | View own results and own attendance                          |