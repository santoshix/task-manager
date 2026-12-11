# Task Manager

A responsive task management web application built with Laravel, Bootstrap 4, and SQLite.

Developed as a practical software development coding assessment for youbloom.

## Features

### Core Features

- Create tasks with title, description, and status.
- View tasks with their creation dates.
- Edit existing task details.
- Delete tasks using a confirmation modal.
- Mark tasks as Completed or Pending.
- Server-side and client-side form validation.
- Success messages and validation error feedback.
- Responsive Bootstrap 4 dashboard.

### Bonus Features

- Search tasks by title.
- Filter tasks by completion status.
- Pagination with 10 tasks per page.
- Drag-and-drop task reordering.
- Persistent task ordering in the database.
- Dashboard statistics.

## Technology Stack

- Laravel 13
- PHP 8.3+
- Bootstrap 4.6
- SQLite
- Eloquent ORM
- Blade Templates
- JavaScript
- PHPUnit
- Git

## Installation

### Prerequisites

- PHP 8.3 or later
- Composer
- Git
- PHP SQLite extensions

### 1. Clone the repository

```bash
git clone https://github.com/santoshix/task-manager.git
cd task-manager
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the environment

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

On macOS or Linux:

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure the database

Set the following in the .env file:

```env
DB_CONNECTION=sqlite
```

Remove any existing DB_DATABASE setting if it points to another database.

On Windows PowerShell:

```powershell
New-Item -ItemType File -Force database/database.sqlite
```

On macOS or Linux:

```bash
touch database/database.sqlite
```

Run the migrations:

```bash
php artisan migrate
```

### 5. Start the application

```bash
php artisan serve
```

Visit http://127.0.0.1:8000 in your browser.

## Architecture

The application follows Laravel's Model-View-Controller architecture.

- Model: Manages task data using Eloquent.
- Controller: Handles CRUD operations, validation, filtering, and ordering.
- Views: Reusable Blade templates styled with Bootstrap 4.
- Routes: Resource-based RESTful routing.
- Migrations: Define and manage the database structure.

## Validation

- Task title is required and limited to 255 characters.
- Description is optional and limited to 5000 characters.
- Status must be pending or completed.
- Reordering requests validate task IDs and page boundaries.

## Automated Testing

The feature test suite covers:

- Dashboard availability
- Task creation
- Required title validation
- Invalid status validation
- Task editing
- Task deletion
- Status toggling
- Search
- Status filtering
- Pagination
- Task reordering

Run the tests using:

```bash
php artisan test --filter=TaskManagerTest
```

Use an isolated SQLite testing database.

## Assumptions

- The application is designed for a single-user workspace.
- Authentication is outside the assessment scope.
- SQLite simplifies local installation and evaluation.
- Drag-and-drop ordering operates within the current page.
- Filters must be cleared before reordering.
- Internet access is required for Bootstrap CDN assets.
- Deployment is not required.

## Author

Santosh Shah

GitHub: https://github.com/santoshix