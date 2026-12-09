# Task Manager

A small Laravel 12 application for creating, editing, completing and deleting tasks.

## Overview of Approach

- **MVC:** one `TaskController` with resource routes (except `show`) and a separate `PATCH /tasks/{task}/status` route that switches a task between `pending` and `completed`.
- **Validation:** `StoreTaskRequest` and `UpdateTaskRequest` keep rules out of the controller. Errors appear in a summary alert at the top of the page and next to each field, and the form keeps the entered values.
- **Eloquent:** a single `Task` model with `$fillable`, status constants and an `isCompleted()` helper. The list is ordered newest first with `latest()`.
- **UI:** Blade views with Bootstrap 4.6.2, jQuery and Popper from the official CDN. Create and edit share one `_form` partial. Deleting goes through one reusable confirmation modal that shows the title of the selected task.
- **Error handling:** every create, update, status change and delete runs inside `try/catch`. Failures are written to the Laravel log and the user sees a short error alert instead of a stack trace. Successful actions show a success alert.

## Assumptions Made

- The app is used by one person on a local machine, so there is no authentication or user ownership of tasks.
- SQLite is the default database so the project runs without installing MySQL or PostgreSQL.
- Tasks are shown newest first. Search, filtering, pagination and reordering are out of scope.
- A task status is either `pending` or `completed`; new tasks default to `pending`.

## Local Setup Instructions

Requirements: PHP 8.2 or newer with the `pdo_sqlite` extension, and Composer.

```sh
git clone https://github.com/ta56419/task-manager.git
cd task-manager
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

On Windows PowerShell, replace `touch database/database.sqlite` with `New-Item database/database.sqlite`.

Open http://127.0.0.1:8000. The root URL redirects to the task list.

Optional: `php artisan db:seed` adds three sample tasks, and `php artisan test` runs the feature and unit tests against an in-memory SQLite database.
