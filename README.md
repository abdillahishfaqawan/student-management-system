# Student Management System

A web-based Student Management System developed with **Laravel 12**. The application helps a college manage students, departments, teachers, subjects, attendance, and academic results through role-based access.

## Table of Contents

- [Features](#features)
- [User Roles](#user-roles)
- [Technology Stack](#technology-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Default Admin Account](#default-admin-account)
- [Main Modules](#main-modules)
- [Middleware, Gates, and Blade Directives](#middleware-gates-and-blade-directives)
- [Screenshots](#screenshots)
- [Running the Application](#running-the-application)
- [Project Notes](#project-notes)

## Features

- User registration and login
- Login **Remember Me** option
- Role-based access for Admin, Teacher, and Student
- Department management
- Student management, including student login account linking
- Teacher account management
- Subject management and teacher assignment
- Daily attendance entry
- Attendance reports with attendance percentages
- Marks entry, grades, and GPA calculation
- Student portal for viewing personal results and attendance
- Soft deletion of student records
- Student Trash Bin with restore and permanent-delete actions
- Dashboard statistics, charts, and Recent Students table
- Responsive interface using a black-and-red visual theme
- Printable student result card

## User Roles

| Role | Main permissions |
|---|---|
| **Admin** | Manage departments, students, teachers, and subjects; access the Trash Bin; manage attendance and marks; view reports and dashboard information. |
| **Teacher** | Access attendance and marks features for the academic classes/subjects assigned to the teacher. |
| **Student** | View their own result records and attendance through the student portal. |

Access is checked on the server using middleware and Gates. Hiding a menu item in the interface is not the only access control.

## Technology Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Database:** SQLite by default in `.env.example`; MySQL can also be configured
- **Frontend:** Blade templates, HTML, CSS, Bootstrap 5.3
- **Icons:** Bootstrap Icons
- **Charts:** Chart.js
- **Typography:** Google Fonts (Inter)
- **Dependency manager:** Composer

The application layout loads Bootstrap, Bootstrap Icons, Google Fonts, and Chart.js from CDNs. The current Blade application layout does not require a Vite asset build, so Node.js/npm is not required for the normal setup described below. An internet connection is needed for the CDN-hosted frontend assets.

## Requirements

- PHP 8.2 or later
- Composer
- SQLite PHP extension (if using SQLite), or MySQL 8+/MariaDB (if using MySQL)
- A web browser

## Installation

### 1. Get the project

Clone your GitHub repository, or open the project folder you have received.

```bash
git clone https://github.com/abdillahishfaqawan/student-management-system.git
cd student-management
```

The repository URL above is the project's current GitHub remote.

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create the environment file

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

** macOS/Linux:**

```bash
cp .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

The supplied `.env.example` is configured for SQLite:

```env
DB_CONNECTION=sqlite
```

Make sure the SQLite database file exists. On Windows PowerShell:

```powershell
New-Item -ItemType File -Force database/database.sqlite
```

On macOS/Linux:

```bash
touch database/database.sqlite
```

If you prefer MySQL, create a database (for example, `student_management`) and update the database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management
DB_USERNAME=root
DB_PASSWORD=
```

Use the database username and password configured on your own computer.

### 6. Run migrations and seed the initial admin

```bash
php artisan migrate --seed
```

The database seeder creates the initial Admin account if it does not already exist. See the [Default Admin Account](#default-admin-account) section.

### 7. Start the local server

```bash
php artisan serve
```

Open the application at:

```text
http://127.0.0.1:8000
```

## Default Admin Account

For the current assignment/local demonstration setup, the seeder defines this initial account:

| Field | Value |
|---|---|
| Email | `admin@college.test` |
| Password | `password123` |

This is a demonstration credential from the current project code. Keep it for the local assignment demonstration as required, but do not use it for a public or production deployment.

If the database has already been seeded and the Admin account exists, running `php artisan migrate --seed` again will not reset that account's password.

## Main Modules

### Dashboard
- Displays student and department statistics.
- Shows department-wise student and attendance charts.
- Displays a Recent Students table and the number of students in the Trash Bin.

### Departments
- Create, view, update, and delete department records.

### Students
- Add and update student information.
- Assign department, roll number, semester, and status.
- Link a student record with a student login account.
- Move a deleted student to the Trash Bin.

### Trash Bin
- View soft-deleted student records.
- Restore a student.
- Permanently delete a student when required.

### Teachers and Subjects
- Create teacher accounts.
- Add subjects and assign teachers to subjects.
- Update a subject's assigned teacher.

### Attendance
- Select a department, semester, and date.
- Mark students Present, Absent, or Leave.
- Use the **Mark all present** action.
- Save attendance and view attendance percentage reports.

### Results
- Select a subject and enter marks out of 100.
- View student result cards with grades and GPA.
- Print the result card.

### Student Portal
- Students can view their own results.
- Students can view their own attendance history and attendance percentage.

## Middleware, Gates, and Blade Directives

The project demonstrates Laravel authorization and Blade features:

### Middleware

- **`CheckAdmin`**: checks whether the authenticated user is an Admin through the `manage-students` Gate; otherwise, access is denied.
- **`AuthorizeUser`**: checks whether the authenticated user has an active role permitted for the route. It can be used with specific roles such as `admin`, `teacher`, or `student`.

Middleware aliases are registered in `bootstrap/app.php`:

```php
'admin' => \App\Http\Middleware\CheckAdmin::class,
'authorize.user' => \App\Http\Middleware\AuthorizeUser::class,
```

### Gates

The Gates are defined in `app/Providers/AppServiceProvider.php`:

| Gate | Intended access |
|---|---|
| `manage-students` | Admin |
| `manage-academics` | Admin and Teacher |
| `view-own-records` | Student |

### Blade Directives

The Blade templates use:

- `@auth` and `@guest` to show content based on authentication status.
- `@can` to show content when the current user is authorized by a Gate.
- `@include` to reuse shared layout sections and partial views.

## Screenshots

Add screenshots of the running application to a folder named `screenshots` in the project root. Suggested filenames:

| Screenshot | Suggested filename |
|---|---|
| Register page | `screenshots/register.png` |
| Login page | `screenshots/login.png` |
| Admin dashboard | `screenshots/admin-dashboard.png` |
| Students page | `screenshots/students.png` |
| Trash Bin | `screenshots/trash-bin.png` |
| Subjects page | `screenshots/subjects.png` |
| Teachers page | `screenshots/teachers.png` |
| Attendance page | `screenshots/attendance.png` |
| Attendance report | `screenshots/attendance-report.png` |
| Marks entry | `screenshots/marks-entry.png` |
| Result card | `screenshots/result-card.png` |
| Student portal | `screenshots/student-portal.png` |

Only add screenshots that you have actually captured from the running project.

## Running the Application

For local development, run:

```bash
php artisan serve
```

To clear compiled Blade views after making view changes:

```bash
php artisan view:clear
```

To run the project's automated test suite:

```bash
php artisan test
```

The repository currently includes Laravel's example test files. Complete feature verification should also be performed manually using Admin, Teacher, and Student accounts.

## Project Notes

- Do not upload the `.env` file to GitHub. It contains machine-specific and potentially sensitive configuration.
- Keep `.env.example` in the repository so another developer can create their own environment file.
- Do not upload `vendor/`, `node_modules/`, local database files, application logs, or private Git credentials.
- Before sharing the repository, confirm that the `.gitignore` file excludes environment files and local/generated files.
- Replace the Git clone placeholder above with the real GitHub repository URL after creating the repository.

---

**Project:** Student Management System  
**Framework:** Laravel 12  
**Purpose:** Academic/assignment project
