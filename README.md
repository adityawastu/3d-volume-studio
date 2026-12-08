
# Volume Studio
### 3D Printing Management & Finance Dashboard

Volume Studio is a web-based management application designed to support the daily operations of a 3D printing studio.

The platform brings together essential business activities in one place, including print cost estimation, order management, income tracking, expense monitoring, and business analytics.

Built to simplify operational workflows and provide better visibility into studio performance.

---

## Features

### Print Cost Calculator
- Estimate 3D printing costs based on printing requirements.
- Import supported slicer files, including `.gcode` and `.3mf`.
- Automatically retrieve printing information such as filament usage and estimated printing time.
- Preview available 3D model thumbnails.
- Generate downloadable calculation summaries.
- Automatically generate unique order references.

### Order Management
- Manage and monitor customer orders.
- Track order confirmation and cancellation statuses.
- Search orders using their reference numbers.
- Maintain an organized order history.

### Financial Management

**Income Tracking**
- Record transactions manually.
- Import Shopee income reports.
- Organize marketplace and non-marketplace transactions.
- Monitor monthly income performance.

**Expense Tracking**
- Record and categorize operational expenses.
- Organize expenses by category and reporting period.
- Search and filter financial records.
- Monitor monthly expenditure summaries.

### Business Analytics Dashboard
- View an overview of studio operations.
- Monitor confirmed orders and revenue.
- Track the printing queue.
- Review recently processed orders.

### User Authentication
- Session-based authentication.
- Role-based access management.
- Dedicated access for administrative and general users.

---

## Technology Stack

| Category | Technology |
|---|---|
| Backend | Laravel 13 |
| Programming Language | PHP 8.3+ |
| Database | SQLite, MySQL, PostgreSQL |
| Frontend | Blade Templates |
| CSS Framework | Tailwind CSS v4 |
| Build Tool | Vite |
| JavaScript | JavaScript, JSZip |
| Financial Data Processing | PhpSpreadsheet |
| Code Quality | Laravel Pint, Prettier |

---

## Requirements

Before installing the application, make sure your development environment includes:

- PHP 8.3 or higher
- Composer 2.x
- Node.js 18 or higher
- npm
- A supported database system

---

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/username/volume-studio.git

cd volume-studio
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure Environment

```bash
cp .env.example .env

php artisan key:generate
```

Configure your database connection in the `.env` file.

### 4. Run Database Migrations

```bash
php artisan migrate
```

### 5. Build Frontend Assets

```bash
npm run build
```

---

## Development

Start the local development environment:

```bash
composer run dev
```

Alternatively, run the backend and frontend development servers separately:

```bash
php artisan serve
```

```bash
npm run dev
```

The application will be available at:

`http://127.0.0.1:8000`

---

## Testing

Run the application test suite:

```bash
php artisan test
```

---

## License

This project is licensed under the [MIT License](LICENSE).
