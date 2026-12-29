# VIVAN 1.0 — Open Source PHP CRUD Framework

**VIVAN 1.0** (Created & Published by **VN WEB SOLUTION**) is an open-source PHP 8.4 & 8.5 CRUD Framework with a clean Blue Theme Bootstrap 5 Admin Panel, first-time setup wizard, automatic database migrations, and a **No-Code Menu Builder** that creates SQL tables, sidebar navigation, and live CRUD pages without writing code.

---

## Key Features

- **Confirmation-Based Admin Panel Setup**: Prompts the user when not yet configured or if the database is missing (never creates missing databases silently), derives the database name from the Company Name (appending `_1`, `_2`, ... if unavailable), and runs migrations automatically.
- **No-Code Menu & Table Builder**: Click **Menu Builder** at the bottom of the admin sidebar, enter a menu name and add fields (`text`, `number`, `decimal`, `email`, `date`, `textarea`, `select`, `toggle`, `file`). VIVAN 1.0 creates the MySQL table, saves a migration file, adds the menu to the sidebar, and gives you the direct clickable link.
- **Auto-Migration Engine**: Automatically detects and executes pending migration files in `app/migrations/` whenever the application starts.
- **Bootstrap 5 Blue Admin Panel**: Includes Login, Logout, Dashboard, Categories CRUD, Products CRUD, Users Management, Settings (including Company Name & Logo editor), and Help Guide.
- **Built-In Security & Protection**:
  - **CSRF Protection**: `random_bytes(32)` tokens via `formOpen()` / `csrfToken()` validated with `hash_equals()` on POST and AJAX requests.
  - **XSS Protection & Escaping**: `xssClean()` input sanitization and `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` output encoding.
  - **Authentication & RBAC**: `password_hash()` / `password_verify()`, session auth (`afterLogin()`, `requireAjaxAuth()`), and Admin/Staff/User permissions (`getPagePermissions()`).
  - **Database, Upload & Folder Guards**: `utf8mb4` MySQLi escaping, integer ID casting, prepared migrations, `deleted_at` soft deletes, extension-allowlisted uploads with `index.html` folder guards, `app/.htaccess` deny rules, `APP_FOLDER` checks, and daily error logs in `app/logs/`.
- **PHP 8.4 & 8.5 Compatible**: `utf8mb4` MySQLi support with daily production error logging in `app/logs/`.

---

## Quick Start

1. Place this folder inside your web server root (e.g., `C:\xampp\htdocs\framework`).
2. Ensure Apache (`mod_rewrite` enabled) and MySQL/MariaDB are running with **PHP 8.4** or **PHP 8.5**.
3. Visit `http://localhost/framework/` in your browser.
4. If Admin Panel setup is shown, enter your Company Name, optional Logo, and Admin Login ID / Password (the database is created automatically from your Company Name, with a numeric suffix if that name is unavailable).
5. Explore the Blue Admin Panel, click **Menu Builder** in the sidebar or footer to create custom tables without code, or open **Help**.

---

## License

Licensed under the [MIT License](LICENSE).
