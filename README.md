# CargoTrace — Global Shipment Visibility & Tracking Platform

**Web Programming 2 • UAS Final Project**

CargoTrace is a full-stack Laravel & MySQL logistics visibility platform designed to centralize shipment tracking, enforce strict shipment lifecycle transitions, evaluate ETA delays against configurable thresholds, manage exceptions, and provide role-based dashboards for Administrators, Logistics Operators, and Customers.

---

## Key Features

- **Public Landing Page & Shipment Lookup:** Headline *"Every Shipment. One Clear View."* with real-time database lookup by tracking number.
- **Role-Based Access Control (RBAC):** Server-side authorization via `RoleMiddleware` and controller checks for `admin`, `operator`, and `customer` roles.
- **Shipment Lifecycle & Strict Status Transitions:** Enforces `Created → Booked → Picked Up → In Transit → Delivered` in `TrackingService` with chronological event validation.
- **ETA & Delay Evaluation:** `EtaService` compares `estimated_arrival` against `expected_arrival` using a configurable `delay_threshold_hours` (default: **12 hours**, editable in Admin Settings).
- **Interactive Map & External API Integration:**
  - **Leaflet.js + OpenStreetMap** plotting origin, transit checkpoints, and destination coordinates (clearly labeled as demo/recorded coordinates).
  - **Laravel HTTP Client** integrating **Open-Meteo** (checkpoint weather) and **OpenStreetMap Nominatim** (geocoding) with timeout and error handling.
- **Exception Management & Notifications:** Tracks `customs_hold`, `weather_delay`, `port_congestion`, `damaged`, `misrouted`, and `documentation_issue` with `open → in_progress → resolved` workflow and in-app notifications.
- **Reports & Analytics:** Chart.js visualizations, On-Time Delivery Rate, Average Delay Duration, Average Exception Resolution Time, date filtering, and CSV export.
- **Admin Panel:** User & Role management, Carrier management, Location management, Audit Logs, and Platform Settings.
- **REST API (Laravel Sanctum):** Token-authenticated endpoints for shipments, tracking events, carriers, locations, and exceptions.

---

## Tech Stack

- **Backend:** PHP 8.0+, Laravel 8.83+, Laravel Sanctum, Laravel Breeze
- **Database:** MySQL (XAMPP) / SQLite (in-memory for PHPUnit)
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js, Chart.js, Leaflet.js + OpenStreetMap

---

## Architecture

CargoTrace separates HTTP request handling from business logic using a Service Layer:
- `app/Services/ShipmentService.php` — Shipment creation, cargo manifest items, updates
- `app/Services/TrackingService.php` — Strict status transition & chronological validation
- `app/Services/EtaService.php` — Configurable delay threshold evaluation
- `app/Services/ExceptionService.php` — Exception reporting, timeline integration & resolution
- `app/Services/NotificationService.php` — Stakeholder in-app alerts
- `app/Services/AuditService.php` — Security and operational audit trail
- `app/Services/ExternalLogisticsService.php` — Open-Meteo & Nominatim HTTP Client integration

---

## Local Setup (XAMPP + MySQL)

1. Copy `.env.example` to `.env` and configure MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cargo_trace
   DB_USERNAME=root
   DB_PASSWORD=
   CARGOTRACE_DELAY_THRESHOLD_HOURS=12
   ```
2. Create the database in MySQL:
   ```sql
   CREATE DATABASE cargo_trace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Install PHP dependencies and generate key (if not already done):
   ```bash
   composer install
   php artisan key:generate
   ```
4. Run migrations and seeders (Southeast Asia → Europe demo dataset):
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Start the local server:
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

## Deploying to Railway

1. Push this project to a GitHub repository and create a Railway project from that repository. Railway will build the included `Dockerfile`.
2. Add a Railway MySQL service. In the Laravel app service, set these variables using Railway's MySQL service references:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY` to a generated Laravel key (`php artisan key:generate --show`)
   - `APP_URL` to the Railway public URL
   - `DB_CONNECTION=mysql`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` to the MySQL service's corresponding values
3. Generate a public domain for the app service. The container runs pending migrations on startup; do not run the demo seeders on a public deployment.

Keep `.env` and all generated secrets out of GitHub. Demo accounts use a shared default password and must not be used on a public deployment.

---

## Demo Accounts

Password for all demo accounts: `password`

| Role | Email | Access Scope |
|---|---|---|
| **Administrator** | `admin@cargotrace.test` | Full system, users, carriers, locations, audit logs, settings |
| **Logistics Operator** | `operator@cargotrace.test` | Shipments, tracking events, exceptions, reports |
| **Customer 1** | `customer@cargotrace.test` | Own shipments only (`PT Nusantara Export`) |
| **Customer 2** | `customer2@cargotrace.test` | Own shipments only (`EuroTrade Imports BV`) |

---

## Running Automated Tests

Tests run against an isolated in-memory SQLite database configured in `phpunit.xml`:

```bash
php artisan test
```

---

## Documentation

- Database ERD & Data Dictionary: [docs/DATABASE_ERD.md](docs/DATABASE_ERD.md)
- REST API Reference: [docs/API_DOCUMENTATION.md](docs/API_DOCUMENTATION.md)
- Postman Collection: [docs/CargoTrace.postman_collection.json](docs/CargoTrace.postman_collection.json)

---

## Attribution

- [Laravel Framework](https://laravel.com) (MIT License)
- [Tailwind CSS](https://tailwindcss.com) & [Alpine.js](https://alpinejs.dev)
- [Leaflet.js](https://leafletjs.com) & [OpenStreetMap](https://www.openstreetmap.org/copyright)
- [Chart.js](https://www.chartjs.org)
- [Open-Meteo Weather API](https://open-meteo.com)
