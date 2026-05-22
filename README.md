# MediTrust Pharmacy

MediTrust Pharmacy is a PHP and MySQL/MariaDB web application for an online pharmacy. It includes product browsing, product search, cart management, customer registration/login, prescription upload, checkout/order creation, and an admin panel for products, inventory, customers, and prescriptions.

## Features

- Customer registration and login
- Product catalogue with category filtering and search
- Product details page
- Session-based shopping cart
- Checkout flow with order and order item creation
- Prescription upload for logged-in customers
- Admin login and admin dashboard
- Admin product, inventory, prescription, and customer management pages
- Docker Compose setup for quick local running
- Makefile commands for setup, linting, and serving

## Tech Stack

- PHP 8.x
- MySQL/MariaDB
- PDO database access
- HTML, CSS, JavaScript
- Bootstrap 5
- Docker / Docker Compose support

## Project Structure

```text
MediTrust_GitHub_Ready/
├── public/                 # Web root served by Apache/PHP
│   ├── admin/              # Admin pages
│   ├── assets/             # CSS, JS, images, vendor files
│   ├── backend/            # Database connection and PHP classes
│   ├── partials/           # Shared header and footer
│   ├── uploads/            # Runtime uploads, ignored by Git
│   └── index.php
├── database/               # Database schema and SQL dumps
│   ├── e_med.sql
│   └── schema.sql
├── Dockerfile
├── docker-compose.yml
├── Makefile
├── .env.example
├── .gitignore
└── README.md
```

## Quick Start with Docker

> Recommended for GitHub reviewers because it avoids manual XAMPP/WAMP setup.

1. Clone the repository.
2. Open a terminal inside the project folder.
3. Run:

```bash
make up
```

4. Open the app:

```text
http://localhost:8080
```

5. Open phpMyAdmin:

```text
http://localhost:8081
```

Docker database details:

```text
Host: db
Database: e_med
Username: emed_user
Password: emed_password
```

To stop the project:

```bash
make down
```

## Manual Setup with XAMPP/WAMP

1. Copy the project into your web server folder.
2. Set the web root to the `public` folder, or open the app using a URL that points to the `public` folder.
3. Create a MySQL database named `e_med`.
4. Import:

```text
database/e_med.sql
```

5. Copy `.env.example` to `.env` and update database settings:

```bash
cp .env.example .env
```

Example for default XAMPP:

```text
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=e_med
DB_USERNAME=root
DB_PASSWORD=
```

6. Start Apache and MySQL, then open the project in the browser.

## Local PHP Built-in Server

For a quick PHP-only test, run:

```bash
make serve
```

Then open:

```text
http://localhost:8000
```

You still need a running MySQL/MariaDB database and a correct `.env` file for database pages.

## Demo Credentials

### Admin panel login

URL:

```text
/Admin_login.php
```

Demo admin users:

```text
admin1@example.com / Admin@123
admin2@example.com / Admin@456
```

### Staff login through normal login page

URL:

```text
/login.php
```

Seeded database users:

```text
admin@emed.com / admin123
pharmacist@emed.com / pharm123
```

For customer login, register a new customer using the Register page.

## Makefile Commands

```bash
make help       # Show available commands
make setup      # Create .env from .env.example if missing
make serve      # Run PHP built-in server
make lint       # Check PHP syntax
make up         # Start Docker containers
make down       # Stop Docker containers
make logs       # Follow app logs
make shell      # Open app container shell
make db-shell   # Open database shell
make clean      # Remove runtime uploaded files
```

## GitHub Notes

The repository is ready to push to GitHub. Runtime uploads and local environment files are ignored by `.gitignore`, while required folder placeholders are kept using `.gitkeep`.

Recommended Git commands:

```bash
git init
git add .
git commit -m "Prepare MediTrust Pharmacy for GitHub"
git branch -M main
git remote add origin YOUR_GITHUB_REPOSITORY_URL
git push -u origin main
```

## Security Notes

This is a development/academic project. Before production deployment:

- Remove or change all demo credentials.
- Do not use real card details; the card section is only a UI demo.
- Add stronger validation and CSRF protection for forms.
- Store uploads outside the public web root or protect them with access rules.
- Use HTTPS and secure session settings.

## Validation Completed

- PHP files were linted with `php -l`.
- Missing admin route files were created under `public/admin/`.
- Database connection was centralized and made configurable via `.env` or Docker environment variables.
- Checkout now has a working `process_checkout.php` flow.
- Upload handling now requires a logged-in customer and avoids undefined session access.
