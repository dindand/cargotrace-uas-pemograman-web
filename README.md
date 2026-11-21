# CargoTrace — Global Shipment Visibility & Supply Chain Risk Intelligence Platform

[![Laravel Version](https://img.shields.io/badge/Laravel-v13-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.5+-777BB4?style=flat&logo=php)](https://www.php.net/)
[![Automated Tests](https://img.shields.io/badge/Tests-19%20Passed%20(64%20Assertions)-10b981?style=flat&logo=githubactions)](tests)
[![Design System](https://img.shields.io/badge/Theme-Dark%20Cyber--Maritime%20Intelligence-00d8f6)](resources/views)
[![License](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

> **Web Programming 2 — Final Project (UAS)**  
> **Portfolio-Grade Software Engineering Project** — Designed, engineered, verified, and documented according to strict enterprise standards.

---

## 1. Executive Summary & Problem Statement

In contemporary global logistics, supply chain visibility is frequently fragmented across siloed carrier networks, legacy spreadsheets, and disconnected customs portals. Consignees and logistics operators face multiple critical operational hazards:
* **Unpredictable Weather Disruptions**: Monsoon storms and squalls cause slow-steaming at sea, delaying vessel arrivals without centralized notice.
* **Geopolitical & Tariff Volatility**: Canal blockades, port strikes, and regional conflicts spike risk and container demurrage costs.
* **Deterministic SLA Drift**: Without automated delay computation, logistics coordinators cannot proactively notify stakeholders before delivery thresholds are breached.
* **Currency Volatility**: Fluctuating exchange rates (USD/IDR, EUR) impact customs clearance and declared freight duties in real-time.

### The Solution: CargoTrace
**CargoTrace** is a multi-tier freight intelligence platform that combines **multimodal shipment lifecycle tracking** (Ocean 🚢, Air ✈️, Land 🚚) with an **algorithmic multi-factor supply chain risk engine**. Built strictly with **Laravel 13**, **MySQL/SQLite**, **Leaflet.js**, **Chart.js**, and **Tailwind CSS**, it features full separation of concerns through an enterprise Service Layer.

---

## 2. System Architecture

CargoTrace strictly isolates HTTP transport from domain business logic as mandated by the engineering guidelines:

```
[ Web Browser / REST API Client ]
                │
                ▼
      [ Routes & Middleware ]
      ├── Authenticate (Session / Sanctum Token)
      ├── CheckRole (admin, staff, customer)
      └── Request Rate Limiter
                │
                ▼
         [ Controllers ]
   (Slim HTTP Request & Response Handlers)
                │
                ▼
       [ Business Service Layer ]
  ├── ShipmentService     (State machine & lifecycle transitions)
  ├── TrackingService     (Chronological waypoint validator)
  ├── EtaService          (Deterministic delay & threshold calculation)
  ├── ExceptionService    (Incident management & customer alerts)
  ├── RiskEngineService   (Weighted econometric multi-factor scoring)
  ├── SentimentService    (Lexicon-based PHP natural language parser)
  └── ExternalApiService  (Open-Meteo, World Bank, ExchangeRate, GNews)
                │
        ┌───────┴─────────────────┐
        ▼                         ▼
 [ Eloquent ORM / MySQL ]   [ External Public APIs ]
 (18 Tables & Relationships) (Weather, Rates, Geocoding)
```

---

## 3. Core Features & Business Rules

### A. Strict State Machine & Lifecycle Transitions
Status transitions cannot be modified arbitrarily; they are enforced by backend validation rules:
$$\text{CREATED} \longrightarrow \text{BOOKED} \longrightarrow \text{PICKED\_UP} \longrightarrow \text{IN\_TRANSIT} \longrightarrow \text{DELIVERED}$$
* **Terminal State Rule**: Once a shipment reaches `DELIVERED`, it is permanently locked and cannot transition back to preliminary states without administrative authorization.
* **Cancellation**: Non-terminal shipments may transition to `CANCELLED`.

### B. Deterministic ETA & Delay Engine
Unlike black-box AI approximations, CargoTrace computes delay deterministically against contractual SLA deadlines:
$$\text{Delay Duration} = \max\left(0, \frac{\text{Estimated Arrival} - \text{Expected Arrival}}{60\text{ minutes}}\right)$$
* **Severity Classification**:
  * $0\text{ to }6\text{ hours}$: `LOW`
  * $>6\text{ to }24\text{ hours}$: `MEDIUM`
  * $>24\text{ hours}$: `HIGH`
* **Configurable Thresholds**: Support for unique group scenarios ($12\text{h}$, $18\text{h}$, $24\text{h}$) with dynamic re-evaluation.

### C. Multimodal Fleet Radar (Leaflet.js + CartoDB Dark Tiles)
* **Visual Icon Differentiation**:
  * 🚢 **Ocean Freight**: Container Vessel icon on maritime corridors.
  * ✈️ **Air Cargo**: Cargo Airplane on great-circle flight paths.
  * 🚚 **Land Trucking**: Freight Truck icon on highway route waypoints.
* **Filter Tabs**: Instant filtering by mode (`ALL`, `SEA`, `AIR`, `LAND`) and status without full-page reloads.

### D. Multi-API Risk Intelligence Platform
Integrates 7 free public external data providers via Laravel HTTP Client:
1. **Open-Meteo API**: Live weather at origins, destinations, and waypoints (no API key required).
2. **World Bank API**: Macro-economic metrics (GDP, Inflation, Population, Exports/Imports).
3. **REST Countries API**: Country metadata (ISO codes, capital, currencies).
4. **ExchangeRate API**: Real-time USD/IDR, EUR, and SGD foreign exchange conversions.
5. **World Port Index Dataset**: Global maritime hub coordinates, water depth, and congestion.
6. **GNews API**: Maritime trade and logistics news feeds.
7. **Leaflet.js + OpenStreetMap**: Dark-themed vector geospatial rendering.

### E. Lexicon-Based Sentiment Analysis in Pure PHP
As specified in Document 2, CargoTrace does not depend on costly external LLM APIs for sentiment:
* Uses database-backed `positive_words` and `negative_words` dictionaries.
* Tokenizes news headlines and calculates positive vs negative ratios to assess regional geopolitical instability.

### F. Weighted Risk Scoring Engine
$$\text{Total Risk Score} = (30\% \times \text{Weather}) + (20\% \times \text{Inflation}) + (40\% \times \text{News Sentiment}) + (10\% \times \text{Currency FX})$$
* Yields reproducible risk classifications: `LOW` ($<30$), `MEDIUM` ($30-60$), and `HIGH` ($>60$).

---

## 4. Role-Based Access Control (RBAC)

All endpoints and views enforce server-side role validation:

| Capability | Administrator (`admin`) | Logistics Staff (`staff`) | Customer (`customer`) |
| :--- | :---: | :---: | :---: |
| View Global Fleet Radar & Map | ✅ | ✅ | ✅ (Own Shipments Only) |
| Create / Register New Shipment | ✅ | ✅ | ❌ |
| Transition Shipment Lifecycle | ✅ | ✅ | ❌ |
| Add Waypoints & Tracking Events | ✅ | ✅ | ❌ |
| Report & Resolve Exceptions | ✅ | ✅ | ❌ |
| Adjust Delay Threshold Parameters | ✅ | ✅ | ❌ |
| View Geopolitical Risk Intelligence | ✅ | ✅ | ✅ |
| Access Interactive Simulator Console | ✅ | ✅ | ❌ |
| Inspect Compliance Audit Trails | ✅ | ❌ | ❌ |

---

## 5. Database Schema & Data Dictionary

The relational schema comprises **18 normalized tables**:

```mermaid
erDiagram
    users ||--o{ shipments : "places / owns"
    users ||--o{ tracking_events : "logs"
    users ||--o{ notifications : "receives"
    users ||--o{ audit_logs : "triggers"
    users ||--o{ watchlists : "saves"
    carriers ||--o{ shipments : "transports"
    locations ||--o{ shipments : "origin / destination"
    locations ||--o{ tracking_events : "checkpoint"
    shipments ||--o{ shipment_items : "contains"
    shipments ||--o{ tracking_events : "records"
    shipments ||--o{ shipment_exceptions : "encounters"
    countries ||--o{ risk_scores : "evaluates"
    countries ||--o{ watchlists : "monitored_in"
```

### Table Breakdown:
1. `users`: Authentication identities, password hashes, and RBAC roles (`admin`, `staff`, `customer`).
2. `carriers`: Logistics operators, transport modes (`SEA`, `AIR`, `LAND`), and active dispatch states.
3. `locations`: Origins, destinations, ports, and airports with decimal coordinates and timezones.
4. `countries`: Sovereign macro-economic data (GDP, inflation, population, currency).
5. `ports`: World Port Index maritime hubs, harbor depth, size, and congestion metrics.
6. `shipments`: Core master table containing consignment numbers, statuses, weights, SLA timestamps, and delay flags.
7. `shipment_items`: Line-item breakdown with declared values in USD and HS tariff codes.
8. `tracking_events`: Immutable chronological event logs with geo-coordinates and observer notes.
9. `shipment_exceptions`: Operational incident alerts (`CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`) with resolution timestamps.
10. `positive_words` & `negative_words`: PHP lexicon dictionaries for natural language scoring.
11. `news_articles`: Cached maritime news feed with tokenized sentiment scores.
12. `risk_scores`: Multi-factor weighted econometric risk calculations.
13. `watchlists`: User-curated country watchlists.
14. `notifications`: In-app system alerts dispatched on exceptions and schedule breaches.
15. `audit_logs`: Regulatory trail tracking user IDs, actions, IP addresses, and JSON state diffs.

---

## 6. Installation & Local Development Setup

### Prerequisites
* **PHP**: `8.3` or `8.5+` (verified on PHP 8.5)
* **Composer**: `2.x`
* **MySQL** or **SQLite** (bundled by default)

### 1. Clone & Install Dependencies
```bash
git clone https://github.com/your-username/cargotrace.git
cd project_akhir

composer install
```

### 2. Configure Environment
```bash
copy .env.example .env
php artisan key:generate
```

### 3. Run Migrations & Comprehensive Seeders
```bash
php artisan migrate:fresh --seed
```
*Seeds pre-configured multimodal shipments, global ports, lexicon dictionaries, and test accounts.*

### 4. Launch Development Server
```bash
php artisan serve
```
Open **[http://localhost:8000](http://localhost:8000)** in your browser.

---

## 7. Demo Accounts & Examiner Credentials

Use the **interactive role-selection cards** on the login page to sign in with 1-click:

| Role | Email Address | Password | Intended Test Purpose |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@cargotrace.com` | `password` | Audit trails, carrier management, full system access |
| **Logistics Staff** | `staff@cargotrace.com` | `password` | Dispatching, waypoint logging, reporting/resolving exceptions |
| **Customer** | `customer@cargotrace.com` | `password` | Client shipment tracking, ETA review, isolated visibility |

---

## 8. Automated Test Suite & Verification Evidence

All 19 automated feature tests pass with 64 verified assertions:

```bash
php artisan test
```

### Test Coverage Highlights:
* `AuthenticationTest`:
  * Valid credentials generate session and redirect to `/dashboard`.
  * Invalid passwords rejected with session error.
  * Unauthenticated requests redirected to `/login`.
  * REST API login generates valid Laravel Sanctum bearer tokens.
* `ShipmentLifecycleTest`:
  * Verifies forward progression: `CREATED` $\rightarrow$ `BOOKED` $\rightarrow$ `PICKED_UP` $\rightarrow$ `IN_TRANSIT` $\rightarrow$ `DELIVERED`.
  * Verifies that `DELIVERED` terminal status cannot transition backwards.
  * Rejects illegal status skips.
  * Verifies customer data isolation (403 Forbidden when accessing another client's cargo).
* `EtaAndDelayRuleTest`:
  * Asserts `is_delayed = false` for on-time cargo.
  * Verifies `LOW` severity ($0-6\text{h}$), `MEDIUM` severity ($6-24\text{h}$), and `HIGH` severity ($>24\text{h}$).
* `MultiApiIntelligenceTest`:
  * Tests lexicon tokenizer against negative disruption texts.
  * Tests lexicon tokenizer against positive growth texts.
  * Verifies weighted multi-factor risk formula calculation ($30\% + 20\% + 40\% + 10\%$).
  * Validates JSON contracts for `/api/countries`, `/api/ports`, and `/api/currency`.

---

## 9. Deployment Guide (InfinityFree & Cloud)

### A. Deploying to InfinityFree (Shared cPanel)
Because InfinityFree does not offer terminal access (SSH), use the following structure:
1. **Local Preparation**:
   * Run `composer install --no-dev --optimize-autoloader` locally.
   * Export the seeded database schema from local phpMyAdmin as an `.sql` file.
2. **File Mapping on InfinityFree FTP**:
   * Place the entire Laravel application (except `public/`) inside a directory **outside** `htdocs`, e.g., `/home/username/cargotrace_core`.
   * Copy the contents of Laravel's `public/` directory directly into `/home/username/htdocs/`.
   * In `htdocs/index.php`, adjust paths to autoload and bootstrap:
     ```php
     require __DIR__.'/../cargotrace_core/vendor/autoload.php';
     $app = require_once __DIR__.'/../cargotrace_core/bootstrap/app.php';
     ```
3. **Database Configuration**:
   * Create a MySQL database and user in InfinityFree Control Panel.
   * Import the exported `.sql` file using phpMyAdmin.
   * Update `/home/username/cargotrace_core/.env` with InfinityFree database credentials.

### B. Modern Cloud Alternative (Recommended)
For native CI/CD deployment with automatic migrations:
* **Railway / Render**: Deploy directly from GitHub repository. Set build command to `composer install` and start command to `php artisan serve --port=$PORT`.

---

## 10. Postman Collection Documentation

A ready-to-import Postman collection is included in the root directory:
* **File**: [`cargotrace_postman_collection.json`](cargotrace_postman_collection.json)
* **Includes**:
  * `POST /api/login` (generates Bearer Token)
  * `GET /api/user`
  * `GET /api/shipments` (with `mode` and `status` query filters)
  * `POST /api/shipments`
  * `GET /api/shipments/{id}/tracking`
  * `POST /api/shipments/{id}/exceptions`
  * `PATCH /api/exceptions/{id}`
  * `GET /api/countries`, `/api/risk`, `/api/ports`, `/api/news`, `/api/currency`

---

## 11. Code Ownership & Defense Interview FAQ (Slide 19)

1. **Why is the relationship between `Shipment` and `TrackingEvent` `hasMany`?**
   * *Answer:* Shipments undergo a chronological series of sequential checkpoints over time. Using `hasMany` ensures historical immutability—new check-ins append records without overwriting past events.
2. **How does the system prevent invalid status transitions?**
   * *Answer:* Transitions are governed by `ShipmentService::$allowedTransitions`. Attempting to transition from `CREATED` directly to `DELIVERED` or from terminal `DELIVERED` backwards throws a `ValidationException` at the backend service layer before hitting the database.
3. **How do you adjust the delay threshold during an interview demo?**
   * *Answer:* Visit the **Demonstration & Simulation Console** (`/simulator`). Under *Adjust Delay Threshold*, select a target shipment and switch the parameter (e.g., from $12\text{h}$ to $24\text{h}$). The system recalculates `delay_severity` and dispatches alerts in real-time.
4. **Why is the Lexicon Sentiment Analysis built in PHP instead of calling an external AI API?**
   * *Answer:* To satisfy the project brief's strict constraint (*"Fitur AI / Data Science Tanpa AI Berbayar"*), the algorithm tokenizes input texts using pure PHP array utilities and compares tokens against local normalized `positive_words` and `negative_words` tables.

---

## 12. Open Source Attributions
* **Laravel Framework**: MIT License © Taylor Otwell
* **Leaflet.js**: BSD-2-Clause License © Vladimir Agafonkin
* **CartoDB Dark Matter Tiles**: OpenStreetMap & CARTO
* **Lucide Icons**: ISC License
* **Chart.js**: MIT License © Chart.js Contributors
* **Open-Meteo API**: Open-Meteo Weather API (Non-commercial open data)
* **World Bank Open Data**: CC BY-4.0
* **REST Countries API**: Mozilla Public License 2.0
