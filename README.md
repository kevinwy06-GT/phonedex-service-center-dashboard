# PhoneDex — Smartphone Dashboard & Service Center Management System

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Flowbite](https://img.shields.io/badge/Flowbite-2.3-1C64F2?style=flat-square)
![Deployment](https://img.shields.io/badge/Deployment-Hostinger_(Archived)-673DE6?style=flat-square&logo=hostinger&logoColor=white)

**PhoneDex** is a web-based smartphone catalog and service center management system built with **Laravel** and **MySQL**. Designed to replace error-prone paper-based repair tracking, it combines a **977-model master smartphone specification catalog** with an end-to-end repair ticketing workflow and **Pre-Service vs. Post-Service device health diagnostics comparison**.

> **Deployment Status:** Previously deployed live to production on **Hostinger Shared Hosting** (`khaki-chough-385610.hostingersite.com` — hosting subscription expired/archived). Full production deployment architecture and local setup steps are documented below.

---

## Key Features (Role-Based Access Control)

The application enforces strict role-based middleware (`admin`, `staff`, `customer`) across routes and views:

### 1. Admin
- **Business Analytics Dashboard:** Tracks total revenue from completed repairs, active repair queue (`pending` & `in_progress`), completed/cancelled ticket counts, and the 5 most recent service activities.
- **Master Smartphone Catalog (Full CRUD):** Browse, multi-keyword search, view detailed hardware specs (5G, NFC, IR Blaster, CPU, RAM/ROM, Display, Battery, Cameras), add new models, edit existing entries, and bulk-delete records.
- **User Management:** View all registered accounts, update user roles (`admin`, `staff`, `customer`), and delete accounts.

### 2. Staff (Technician)
- **Customer Device Registration:** Register physical customer units linked to the master smartphone catalog along with unique **IMEI number** and physical color, plus search/view each device's service history.
- **Service Ticket Lifecycle:** Create repair tickets (`pending` → `in_progress` → `completed` / `cancelled`), record technician `repair_notes`, and calculate repair `total_fee`.
- **Pre-Service & Post-Service Diagnostics:** Log structured hardware health metrics before and after repair:
  - RAM Usage (MB)
  - CPU Usage (%)
  - Battery Health (%)
  - Storage Used (GB)
  - Device Temperature (°C)
- **Before vs. After Comparison Dashboard:** Side-by-side comparison of pre-service and post-service diagnostic metrics to transparently prove repair effectiveness to customers.
- **Printable Service Invoice:** Dedicated invoice view generated for completed repair transactions.

### 3. Customer
- **Smartphone Catalog Browser:** Search and inspect technical specifications across the 977-device catalog.
- **My Devices (`Perangkat Saya`):** View all personally registered devices and track end-to-end repair history and current ticket status (protected by ownership authorization).

### UI & UX Highlights
- Responsive sidebar layout powered by **Tailwind CSS** and **Flowbite**.
- Built-in **Dark / Light Mode** toggle persisted via `localStorage`.

---

## System Architecture

### Database Schema (ERD)

```mermaid
erDiagram
    USERS ||--o{ CUSTOMER_DEVICES : "owns (customer)"
    USERS ||--o{ SERVICE_TRANSACTIONS : "handles (staff/admin)"
    SMARTPHONES ||--o{ CUSTOMER_DEVICES : "spec reference"
    CUSTOMER_DEVICES ||--o{ SERVICE_TRANSACTIONS : "has repair history"
    CUSTOMER_DEVICES ||--o{ DEVICE_METRICS : "logs performance"
    SERVICE_TRANSACTIONS ||--o{ DEVICE_METRICS : "pre/post diagnostics"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, staff, customer"
    }

    SMARTPHONES {
        bigint id PK
        string brand_name
        string model
        int price
        float rating
        int has_5g
        int has_nfc
        int has_ir_blaster
        string processor_brand
        int ram_capacity
        int internal_memory
        int battery_capacity
        float screen_size
        string os
    }

    CUSTOMER_DEVICES {
        bigint id PK
        bigint user_id FK
        bigint smartphone_id FK
        string imei_number UK
        string color
    }

    SERVICE_TRANSACTIONS {
        bigint id PK
        bigint customer_device_id FK
        bigint handled_by_id FK
        text issue_description
        text repair_notes
        enum status "pending, in_progress, completed, cancelled"
        decimal total_fee
    }

    DEVICE_METRICS {
        bigint id PK
        bigint customer_device_id FK
        bigint service_transaction_id FK
        enum stage "pre-service, post-service"
        int ram_usage_mb
        int cpu_usage_percent
        int battery_health_percent
        double storage_used_gb
        double temperature_celsius
        timestamp logged_at
    }
```

### End-to-End Service Workflow

```mermaid
flowchart TD
    A["Customer arrives at Service Center"] --> B{"Device registered?"}
    B -- No --> C["Staff registers device (IMEI, Color, Model)<br/>→ customer_devices"]
    B -- Yes --> D["Staff opens device history"]
    C --> E["Create Service Ticket (status: pending)<br/>→ service_transactions"]
    D --> E
    E --> F["Pre-Service Diagnostic Check<br/>→ device_metrics (stage: pre-service)"]
    F --> G["Technician performs repair & updates<br/>repair_notes, total_fee, status → completed"]
    G --> H["Post-Service Diagnostic Check<br/>→ device_metrics (stage: post-service)"]
    H --> I["Show Before vs. After Comparison Dashboard"]
    I --> J["Generate Service Invoice & Hand-off"]
```

---

## Production Deployment History (Hostinger Shared Hosting)

This project was previously deployed and verified live in a shared hosting environment (**Hostinger**, Apache + PHP + MySQL) rather than running only in local containers:

- **`public_html` Security Configuration:** Separated core Laravel application files from the public web root (`public_html`) and configured `.htaccess` URL rewriting so sensitive files (`.env`, `app/`, `vendor/`) remain inaccessible from the web.
- **Production Environment Setup:** Configured production `.env` (`APP_ENV=production`, `APP_DEBUG=false`), database credentials, and database-backed sessions (`SESSION_DRIVER=database`).
- **Database Provisioning:** Migrated all relational tables and seeded the 977-row `smartphones` master catalog into Hostinger's MySQL server.
- **Lightweight Asset Strategy:** Served dashboard styling via Tailwind CSS & Flowbite CDN alongside pre-built Vite auth assets (`public/build`) to keep deployment fast and reliable on shared hosting without Node.js runtime requirements.

*(Note: The original live URL `khaki-chough-385610.hostingersite.com` is no longer active because the hosting plan has expired.)*

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (PHP 8.3+) |
| **Authentication** | Laravel Breeze (Session-based Auth) & Custom Role Middleware |
| **Database** | MySQL 8.x (Eloquent ORM & Schema Migrations) |
| **Frontend UI** | Blade Templates, Tailwind CSS (CDN), Flowbite 2.3 |
| **Local Dev Environment** | Laragon (Apache + PHP 8.3 + MySQL 8.4) |
| **Production Hosting** | Hostinger Shared Hosting *(previously deployed)* |

---

## Local Installation & Setup

### Prerequisites
- PHP >= 8.3 & Composer
- MySQL >= 8.0 (or Laragon / XAMPP)
- Node.js & npm *(required to build auth view assets)*

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/kevinwy06-GT/phonedex-service-center-dashboard.git
   cd phonedex-service-center-dashboard
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Create a MySQL database named `smartphone_db` and verify your `.env` credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smartphone_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Import the Smartphone Master Catalog & run migrations**
   - Import `smartphone_db.sql` into the `smartphone_db` database (loads the 977 smartphone specification records).
   - Run the remaining migrations and seed the default admin account:
     ```bash
     php artisan migrate --seed
     ```

5. **Run the application**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser (it redirects directly to `/login`).

---

## Default Demo Account

After running `php artisan db:seed`, you can sign in with:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `password` |

To test the **Staff** and **Customer** roles locally:
1. Register new accounts through the `/register` page (defaults to `customer`).
2. Log in as **Admin**, navigate to **User Management**, and assign the `staff` role to one of the test accounts.

---

## Author

**Kevin William Yuwono**  
- GitHub: [@kevinwy06-GT](https://github.com/kevinwy06-GT)
