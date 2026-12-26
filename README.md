# Training Center Management System

Laravel assignment application for managing training courses and student registrations.

## Features

- Dashboard with total courses and students.
- Course CRUD with students count and course details page.
- Student CRUD with course dropdown.
- One-to-many relationship: a course has many students; a student belongs to one course.
- Server-side validation, unique student email, and deletion protection for courses with registered students.
- Student search by name, filtering by course, and pagination (10 students per page).
- Blade + Bootstrap 5 responsive interface.

## Requirements

- PHP 8.2 or newer
- Composer
- MySQL (XAMPP works locally)

## Local setup

1. Create a MySQL database named `training_center_management_system`.
2. Copy `.env.example` to `.env` and set the MySQL connection values.
3. Install dependencies and generate the application key:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
```

4. Run with XAMPP/Apache by opening the project's `public` directory, for example:

```text
http://localhost/training-center-management-system/public/
```

Or use Laravel's development server:

```bash
php artisan serve
```

## Tests

```bash
php artisan test
```

The application starts empty; add courses first, then register students.

## Notes

- Course deletion is blocked while students are registered in the course.
- Student email addresses are stored in lowercase and must be unique.
- The web root should point to the `public` directory in production. The included root `.htaccess` is for the local XAMPP subfolder setup and blocks direct access to application files outside `public`.
- Keep `.env` private and set `APP_DEBUG=false` outside local development.
