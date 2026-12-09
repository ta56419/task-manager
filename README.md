# Task Manager

Simple task manager built with Laravel 12, Bootstrap 4 and SQLite.

## Overview of Approach

- Single `TaskController` handling resource routes (excluding `show`) plus `PATCH /tasks/{task}/status` for quick status toggling between `pending` and `completed`.
- Validation extracted to `StoreTaskRequest` and `UpdateTaskRequest`. Validation errors show up in a top alert and inline next to each field while keeping old input.
- `Task` Eloquent model with `$fillable`, status constants and an `isCompleted()` helper, ordered newest first via `latest()`.
- Blade views styled with Bootstrap 4.6.2 (CDN). Create and edit share a single `_form` partial, and deletion goes through one reusable confirmation modal populated with the selected task's title.
- Write and delete operations are wrapped in `try/catch` blocks, so unexpected errors are logged and shown as a clean alert instead of a raw stack trace.

## Assumptions Made

- Single-user local setup, so authentication and user ownership are omitted.
- SQLite is configured as the default database so the app runs locally without MySQL or PostgreSQL.
- All tasks are listed on a single page, newest first.
- Allowed statuses are `pending` and `completed`, with `pending` as the default for new tasks.

## Local Setup Instructions

Requirements: PHP 8.2+ (with `pdo_sqlite`) and Composer.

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

On Windows PowerShell, use `New-Item database/database.sqlite` instead of `touch database/database.sqlite`.

Open http://127.0.0.1:8000 (redirects to `/tasks`).

Optional: run `php artisan db:seed` to populate sample tasks, or `php artisan test` to run the test suite against an in-memory SQLite database.
