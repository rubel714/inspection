# Inspection Management System

A web-based **Inspection Management System** for creating, conducting, and reporting on inspections. It features a React single-page application frontend and a PHP REST API backend backed by MySQL, with rich PDF/Excel report generation.

---

## Tech Stack

**Frontend**
- React 16 (Create React App / `react-scripts`)
- Material UI v4 (`@material-ui/*`)
- React Router v5
- Axios (HTTP client)
- Highcharts (dashboard charts)
- Reactstrap, SweetAlert, react-hook-form, react-to-print

**Backend**
- PHP 7.4 (REST API)
- MySQL (PDO)
- JWT-based authentication
- Report generation: TCPDF, FPDI, PhpSpreadsheet (PDF & Excel exports)

**Environment**
- Designed to run under XAMPP (Apache + MySQL + PHP 7.4)

---

## Project Structure

```
inspection/
├── public/                     # CRA static assets / index.html
├── src/                        # React frontend source
│   ├── actions/                # API action helpers (api.js)
│   ├── components/             # Reusable UI (tables, navbars, footers, controls)
│   ├── context/                # React context (user info)
│   ├── services/               # Service, Common, Constants, auth helpers
│   ├── views/
│   │   ├── Index.js            # App shell
│   │   └── screens/            # Feature screens (one folder per module)
│   └── index.js                # App entry + routes
├── backend/                    # PHP API
│   ├── env.php                 # DB + site configuration
│   ├── source/
│   │   ├── api/api_pages/      # REST endpoints (one file per resource)
│   │   ├── v1/pages/           # Versioned endpoints (inspection flows)
│   │   ├── classes/            # Database, JwtHandler
│   │   ├── middlewares/        # Auth middleware
│   │   └── jwt/                # JWT library
│   └── report/                 # PDF/Excel generation + vendor libraries
├── package.json
└── README.md
```

---

## Features

- **Dashboard** with charts and inspection metrics
- **Inspection Report Entry** – create inspections, fill checklists, bulk image upload/import
- **Reports** – Inspection Completion Report, Defect Description Report, Transaction Report, Bulk Report Download (PDF/Excel)
- **Master Data** – Customers, Clients, Business Lines, Branches, Departments, Designations, Teams, Categories, Checklists, Templates
- **User Management** – User entry, User roles, Role-to-menu permissions
- **System** – My Profile, Audit Log, Error Log
- **Authentication** – JWT-based login with role-based menu access

---

## Prerequisites

- [Node.js](https://nodejs.org/) (with npm)
- [XAMPP](https://www.apachefriends.org/) with **PHP 7.4** and **MySQL**
- A modern web browser

---

## Setup

### 1. Database

1. Create a database in phpMyAdmin (e.g. `inspection_db`).
2. Import the project's SQL file into that database.
3. Update the database credentials in `backend/env.php`.

Example `backend/env.php` (local):

```php
<?php
define("DB_NAME", "inspection_db");
define("DB_USER", "root");
define("DB_PASSWORD", "");
define("DB_SERVER", "localhost");
define("sitetitleeng", "Inspection Management System");
define("reportsitetitleeng", "Inspection Management System");
define("LOGIN_ONLY_ADMIN", "0"); // 0 = production mode, 1 = maintenance mode
define("STORAGE_PATH", $_SERVER['DOCUMENT_ROOT'] . '/storage/inspection/');
define("STORAGE_PATH_URL", "http://localhost/storage/inspection/");
define("DOMAIN_URL", "http://localhost/inspection/");
?>
```

> The app expects an uploads/storage directory at `http://localhost/storage/inspection/` (configurable via `STORAGE_PATH` / `STORAGE_PATH_URL`).

### 2. Backend

Place the project inside your XAMPP `htdocs` folder (e.g. `htdocs/inspection`) and start Apache + MySQL. The API will be served from:

```
http://localhost/inspection/backend/
```

### 3. Frontend

Create a `.env` file in the project root:

```env
FAST_REFRESH=false
CHOKIDAR_USEPOLLING=true
REACT_APP_BASE_NAME=/inspection
REACT_APP_API_URL=http://localhost/inspection/backend/
REACT_APP_FRONT_URL=http://localhost/inspection/
REACT_APP_STORAGE_URL=http://localhost/storage/inspection/
```

Install dependencies and start the dev server:

```bash
npm install
npm start
```

The app runs at [http://localhost:3000](http://localhost:3000) (development) and is served under the `/inspection` base path in production.

---

## Available Scripts

| Command | Description |
| --- | --- |
| `npm start` | Run the development server |
| `npm run build` | Build the production bundle into `build/` |
| `npm test` | Run tests |
| `npm run compile-sass` | Compile SCSS to CSS |
| `npm run minify-sass` | Compile and minify SCSS |

---

## Deployment

1. Set the production environment variables (see `REACT_APP_API_URL`, etc.) for your target host.
2. Build the frontend:

```bash
npm run build
```

3. Deploy the contents of `build/` together with the `backend/` directory to your web server (Apache + PHP 7.4 + MySQL).
4. Update `backend/env.php` with the production database credentials and URLs.

---

## Environment Variables

| Variable | Description |
| --- | --- |
| `REACT_APP_BASE_NAME` | Router base path (e.g. `/inspection`, empty for root) |
| `REACT_APP_API_URL` | Base URL of the PHP backend API |
| `REACT_APP_FRONT_URL` | Base URL of the frontend |
| `REACT_APP_STORAGE_URL` | Base URL for uploaded files / storage |

---

## License

Proprietary / internal use. All rights reserved.
