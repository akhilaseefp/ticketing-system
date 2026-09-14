# Ticketing System

A lightweight customer-support **ticketing system** built with **Laravel 8.7.x** (PHP). Users can create tickets, reply to them, and admins can view all tickets and change their status. Authentication is handled by Laravel Sanctum (token-based API).

## Tech Stack
- **Language:** PHP ^7.3 | ^8.0 (runtime may be 8.2)
- **Framework:** Laravel 8.7.x
- **Database:** MySQL (schema in `ticketing_db.sql`)
- **Auth:** Laravel Sanctum (personal access tokens)
- **Frontend:** None — JSON API

## What It Does
- **Users** register/login and create their own tickets.
- Users can **update** their tickets and **reply** to them (replies are blocked on closed tickets).
- **Admins** (role-based middleware) can list every ticket with its user and replies, and change a ticket's status (`open` / `in_progress` / `closed`).

## How It Works
1. `AuthController` issues Sanctum tokens on `POST /register` and `POST /login`.
2. All ticket actions are wrapped in an `auth:sanctum` middleware group.
3. `TicketController` handles create / update / close (owner-only) and admin-only `index` + `changeStatus`.
4. `ReplyController` attaches a new reply to a ticket, but only if the ticket is not closed.
5. `AdminMiddleware` checks the `role` column on the `users` table to gate admin routes.

**Setup requirement:** The `admin` middleware is referenced in `routes/api.php`, but you must register `App\Http\Middleware\AdminMiddleware::class` in `app/Http/Kernel.php` (or the default Laravel kernel's middleware configuration) or the admin route group will fail with an "Unknown middleware" error.

## Models
- **User** — `name`, `email`, `password`, `role`; has many `tickets` and `replies`.
- **Ticket** — `title`, `description`, `status`; belongs to a `user`, has many `replies`.
- **Reply** — `message`; belongs to a `ticket` and a `user`.

## File Structure
```
ticketing-system/
├── app/
│   ├── Http/Controllers/        # AuthController, TicketController, ReplyController
│   ├── Http/Middleware/AdminMiddleware.php
│   └── Models/                  # User, Ticket, Reply
├── routes/
│   └── api.php                  # All REST endpoints
└── ticketing_db.sql             # Database schema
```

## Running
```bash
cd ticketing-system
composer install
cp .env.example .env          # configure DB & app key
php artisan migrate
php artisan serve
```