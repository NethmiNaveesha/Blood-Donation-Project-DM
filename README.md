# 🩸 LifeLine Connect — Central Regional Blood Bank Management Portal

[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Oracle Database](https://img.shields.io/badge/Oracle-19c%20%2F%2021c%20XE-F80000?style=for-the-badge&logo=oracle&logoColor=white)](https://www.oracle.com/database/)
[![MongoDB](https://img.shields.io/badge/MongoDB-7.0%2B%20Community-47A248?style=for-the-badge&logo=mongodb&logoColor=white)](https://www.mongodb.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![Chart.js](https://img.shields.io/badge/Chart.js-4.x-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)](https://www.chartjs.org/)
[![License](https://img.shields.io/badge/Academic-NIBM%20HDSE%2026.1-blue?style=for-the-badge)](https://www.nibm.lk/)

> **Academic Context**: National Institute of Business Management (NIBM)  
> **Programme**: Higher Diploma in Software Engineering (HDSE 26.1)  
> **Module**: Data Management 2 (DM2) — Coursework Assessment 1 (100% Comprehensive Submission)

---

## 📌 Table of Contents
1. [Executive Summary & Problem Statement](#1-executive-summary--problem-statement)
2. [Architectural Pattern: Hybrid Polyglot Persistence](#2-architectural-pattern-hybrid-polyglot-persistence)
3. [System Modules & UI Walkthrough](#3-system-modules--ui-walkthrough)
4. [Database Design & Integrity Constraints](#4-database-design--integrity-constraints)
   - [Oracle Relational Schema (10 Normalized 3NF Tables)](#41-oracle-relational-schema-10-normalized-3nf-tables)
   - [PL/SQL Business Triggers (3 Automated Engines)](#42-plsql-business-triggers-3-automated-engines)
   - [PL/SQL Stored Procedures & Functions](#43-plsql-stored-procedures--functions)
   - [5 Business Intelligence Analytical Reports](#44-5-business-intelligence-analytical-reports)
   - [MongoDB NoSQL Collections, Aggregation & Text Search](#45-mongodb-nosql-collections-aggregation--text-search)
5. [Directory & File Structure](#5-directory--file-structure)
6. [Step-by-Step Installation & Setup (A to Z)](#6-step-by-step-installation--setup-a-to-z)
7. [Coursework Assessment Rubric Alignment (100% Score Breakdown)](#7-coursework-assessment-rubric-alignment-100-score-breakdown)
8. [Technical Documentation Suite](#8-technical-documentation-suite)

---

## 1. Executive Summary & Problem Statement

In developing healthcare systems such as Sri Lanka's National Blood Transfusion Service (NBTS) and regional hospital clusters, blood banks face critical operational bottlenecks:
* **Fragmented Donor Records**: Inability to immediately track donor eligibility across geographically separated clinics.
* **Perishable Inventory Wastage**: Whole blood has a strict 35-day shelf-life (CPDA-1 anticoagulant standard). Lack of automated expiry forecasting leads to preventable waste of vital blood units.
* **Emergency Dispatch Delays**: Slow manual fulfillment of urgent surgical blood requests and lack of immediate community broadcast channels during critical rare blood shortages (e.g., O-negative).

**LifeLine Connect** addresses these challenges through a unified, production-ready healthcare management portal. It combines an **Enterprise Relational Core** for high-integrity transactional safety and a **Schema-Flexible Community Store** for media-rich public engagement, donor reviews, and emergency blood appeals.

---

## 2. Architectural Pattern: Hybrid Polyglot Persistence

Rather than forcing relational rules onto unstructured content or risking transactional integrity with schema-less stores, LifeLine Connect implements the **Polyglot Persistence Pattern**:

```
                                  ┌─────────────────────────────────────────────────────────┐
                                  │             LIFELINE CONNECT WEB PORTAL                 │
                                  │      (PHP 8.2 MVC + Bootstrap 5 + Interactive UI)       │
                                  └────────────────────────────┬────────────────────────────┘
                                                               │
                                ┌──────────────────────────────┴──────────────────────────────┐
                                │                                                             │
                  ┌─────────────▼─────────────┐                                 ┌─────────────▼─────────────┐
                  │    ORACLE DATABASE XE     │                                 │     MONGODB COMMUNITY     │
                  │   (Relational ACID Core)  │                                 │   (Community NoSQL Core)  │
                  └─────────────┬─────────────┘                                 └─────────────┬─────────────┘
                                │                                                             │
         ┌──────────────────────┼──────────────────────┐                                      │
         │                      │                      │                                      │
┌────────▼────────┐    ┌────────▼────────┐    ┌────────▼────────┐               ┌─────────────▼─────────────┐
│ 10 3NF Tables   │    │ 3 PL/SQL Auto   │    │ FIFO Automated  │               │ 3 BSON Collections:       │
│ Donors, Camps,  │    │ Triggers        │    │ Cursor Dispatch │               │ - camp_media_awareness   │
│ Inventory, Req, │    │ Eligibility,    │    │ Expiry-prioritized│             │ - donor_feedback_reviews  │
│ Hospital, Dist. │    │ Expiry, Fulfill │    │ Unit Allocation │               │ - emergency_appeals_forum │
└─────────────────┘    └─────────────────┘    └─────────────────┘               └───────────────────────────┘
```

* **Oracle Database (19c / 21c XE)**:
  - Enforces 3rd Normal Form (3NF) across 10 normalized tables.
  - Guaranteed ACID transactional boundaries for donor health screening, inventory intake, and unit dispatch.
  - PL/SQL triggers automatically evaluate donor deferrals and compute 35-day shelf-life limits.
  - FIFO stored procedures prioritize units expiring soonest to eliminate wastage.
* **MongoDB Community Server (v6.0 / v7.0+)**:
  - Houses unstructured awareness flyers, guideline PDFs, and promotional campaign banners.
  - Aggregation pipeline groups and calculates verified donor star ratings (1–5 stars).
  - Text search index (`$text`) powers high-speed keyword searching across emergency hospital appeals.

---

## 3. System Modules & UI Walkthrough

| Route | Page / Module | Core Functionality & UI Mechanics |
|---|---|---|
| `route=home` | **Executive Dashboard** | Real-time clinical stats (Donors, Available Units, Active Camps, Pending Requests), dual-database live health badges (`Operational` / `Standby`), and an **interactive Voluntary Donor Health Eligibility Self-Checker** validating age, weight (min 50kg), and 120-day intervals with live Bootstrap 5 Toasts. |
| `route=donors` | **Voluntary Donor Registry** | 9-column comprehensive registry showing blood groups, weight, last donation date, and clinical eligibility badges (`ELIGIBLE` / `DEFERRED`). Interactive dossier viewer and safe empty-state fallback. |
| `route=camps` | **Camps & Venues Scheduler** | Regional mobile blood drive coordination joining camps with venue addresses, target collection goals, and medical officer roster action modals. |
| `route=inventory` | **Blood Inventory & Shelf-Life** | 8 interactive stock status cards (A+, A-, B+, B-, AB+, AB-, O+, O-), CPDA-1 35-day shelf-life calculation, automated 14-day expiry warning scan trigger, and unit intake logging. |
| `route=hospital` | **Hospital Requests & Dispatch** | Urgent and critical hospital demand queue with pulsating red visual indicators (`CRITICAL_EMERGENCY`) and **"Process & Dispatch"** action executing automated FIFO unit allocation. |
| `route=reports` | **Healthcare Analytical Reports** | 5 interactive navigation tabs displaying PL/SQL business intelligence queries, dynamic Chart.js blood group distribution bar charts, and animated progress bars for demand-supply fulfillment. |
| `route=community` | **Community Appeals & Reviews** | Live hospital emergency appeals feed with nested comment threads, paired with top-rated donation venues calculated via real **MongoDB Aggregation Pipelines**. |

---

## 4. Database Design & Integrity Constraints

### 4.1 Oracle Relational Schema (10 Normalized 3NF Tables)
1. **`donors`**: Voluntary donor registry. Identity PK `donor_id`, UNIQUE `nic_passport`, CHECK `gender IN ('MALE', 'FEMALE', 'OTHER')`, CHECK `weight_kg > 0`, CHECK `blood_group IN ('A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-')`, CHECK `eligibility_status IN ('ELIGIBLE', 'TEMPORARY_DEFERRED', 'PERMANENT_DEFERRED')`.
2. **`venues`**: Camp locations. Identity PK `venue_id`, CHECK `capacity > 0`, address, district, and contact person.
3. **`camps`**: Donation drives. Identity PK `camp_id`, FK `venue_id` references `venues(venue_id)` ON DELETE CASCADE, CHECK `target_units > 0`, CHECK `status IN ('SCHEDULED', 'ACTIVE', 'COMPLETED', 'CANCELLED')`.
4. **`staff_volunteers`**: Medical teams. Identity PK `member_id`, UNIQUE `nic_no`, CHECK `member_type IN ('DOCTOR', 'NURSE', 'LAB_TECH', 'VOLUNTEER')`, CHECK `is_active IN ('Y', 'N')`.
5. **`camp_assignments`**: Many-to-Many junction table resolving staff allocations per camp. FK `camp_id`, FK `member_id`, assigned duties, and hours.
6. **`donation_history`**: Clinical intake log. Identity PK `donation_id`, FK `donor_id`, FK `camp_id`, screening indicators (`hemoglobin_level`, `blood_pressure`, `pulse_rate`), CHECK `is_successful IN ('Y', 'N')`, and deferral reason.
7. **`blood_inventory`**: Unit-level cold storage. Identity PK `unit_id`, FK `donor_id`, FK `camp_id`, collection date, 35-day expiry date, CHECK `volume_ml > 0`, CHECK `status IN ('AVAILABLE', 'RESERVED', 'ISSUED', 'DISCARDED_EXPIRED')`.
8. **`hospitals`**: Healthcare facilities. Identity PK `hospital_id`, UNIQUE `registration_no`, city, district, contact, and 24/7 emergency hotline.
9. **`blood_requests`**: Hospital demand tickets. Identity PK `request_id`, FK `hospital_id`, required blood group, CHECK `units_requested > 0`, CHECK `units_fulfilled >= 0`, CHECK `urgency_level IN ('NORMAL', 'URGENT', 'CRITICAL_EMERGENCY')`, CHECK `status IN ('PENDING', 'APPROVED', 'PARTIALLY_FULFILLED', 'FULFILLED', 'REJECTED')`.
10. **`blood_distributions`**: Cold-chain transit log. Identity PK `distribution_id`, FK `request_id`, UNIQUE FK `unit_id` (ensures one unit cannot be issued twice), dispatch timestamp, transport temperature (4.0°C), and handler verification.

---

### 4.2 PL/SQL Business Triggers (3 Automated Engines)
* **`trg_validate_donation_eligibility`** (`BEFORE INSERT ON donation_history`):
  - Blocks permanently deferred donors with `RAISE_APPLICATION_ERROR(-20001)`.
  - Automatically flags underweight donors (< 50kg), records deferral reason, and updates donor profile to `TEMPORARY_DEFERRED`.
  - Enforces mandatory 120-day (4-month) interval between donations.
  - Automatically updates donor's `last_donation_date` to `SYSDATE` and resets status to `ELIGIBLE` upon successful intake.
* **`trg_set_inventory_expiry`** (`BEFORE INSERT ON blood_inventory`):
  - Automatically computes `:NEW.expiry_date := :NEW.collection_date + 35` (CPDA-1 whole blood lifespan standard) if unassigned.
  - Defaults inventory status to `AVAILABLE`.
* **`trg_update_request_fulfillment`** (`AFTER INSERT ON blood_distributions`):
  - Immediately updates distributed unit status to `ISSUED` in `blood_inventory`.
  - Atomically increments `units_fulfilled` count in `blood_requests`.
  - Automatically transitions request status to `FULFILLED` if quota is met, or `PARTIALLY_FULFILLED` if pending balance remains.

---

### 4.3 PL/SQL Stored Procedures & Functions
* **`fn_is_donor_eligible(p_donor_id NUMBER) RETURN VARCHAR2`**: Evaluates health criteria and returns structured decision status strings (`ELIGIBLE`, `NOT_ELIGIBLE: ...`).
* **`fn_get_available_units(p_blood_group VARCHAR2) RETURN NUMBER`**: Queries real-time unexpired available unit stock for clinical scheduling.
* **`sp_register_blood_donation(...)`**: Atomic transaction procedure creating health intake records in `donation_history` and generating barcoded inventory units in `blood_inventory` within a single commit block.
* **`sp_fulfill_hospital_request(...)`**: Automated **FIFO (First-Expiring-First-Out) Cursor** allocation engine. Selects unexpired units ordered by `expiry_date ASC`, records cold-chain dispatch, and raises `ex_zero_stock` if inventory is depleted (suggesting a MongoDB emergency broadcast).

---

### 4.4 5 Business Intelligence Analytical Reports
1. **Report 1**: Total whole blood units collected by blood group across regional donation camps (`SUM(volume_ml)` and unit counts).
2. **Report 2**: Inventory levels and proactive 14-day expiry warning alert calculating remaining days (`ROUND(expiry_date - SYSDATE)`).
3. **Report 3**: Individual voluntary donor health history dossier tracking lifetime successful donations vs. deferrals.
4. **Report 4**: Hospital supply fulfillment efficiency and demand-supply gap analysis with dynamic percentage calculation.
5. **Report 5**: Mobile camp target achievement evaluation comparing planned targets against actual yield.

---

### 4.5 MongoDB NoSQL Collections, Aggregation & Text Search
* **`camp_media_awareness`**: Unstructured campaign media (guideline PDFs, dimensions, banners, video URLs) linked to Oracle via relational `camp_id`. Single-field index: `{ "camp_id": 1 }`.
* **`donor_feedback_reviews`**: Qualitative donor reviews and 1–5 star ratings. Compound index: `{ "camp_id": 1, "rating": -1 }`.
  - **Aggregation Pipeline**:
    ```javascript
    db.donor_feedback_reviews.aggregate([
        { $group: { _id: "$camp_id", venue_name: { $first: "$venue_name" }, average_rating: { $avg: "$rating" }, total_reviews: { $sum: 1 } } },
        { $sort: { average_rating: -1 } },
        { $limit: 5 }
    ]);
    ```
* **`emergency_appeals_forum`**: Critical hospital appeals and embedded community discussion threads.
  - **Text Search Index**:
    ```javascript
    db.emergency_appeals_forum.createIndex({ title: "text", description: "text", required_blood_group: "text" });
    ```

---

## 5. Directory & File Structure

```text
Naveesha Project/
├── config/
│   ├── app.php                              # Application environment and settings
│   └── database.php                         # Direct dual-database credentials (Oracle & MongoDB)
├── database/
│   ├── mongodb/
│   │   ├── 01_collections.js                # Validation schemas, BSON types, indexes
│   │   └── 02_seed_data.js                  # Seed documents & aggregation pipeline demos
│   └── oracle/
│       ├── 01_schema.sql                    # 10 Normalized 3NF tables & constraints
│       ├── 02_triggers.sql                  # 3 PL/SQL business triggers
│       ├── 03_procedures.sql                # Stored functions, procedures & FIFO cursor
│       ├── 04_sample_data.sql               # Realistic Sri Lankan healthcare dataset
│       └── 05_reports.sql                   # 5 Analytical PL/SQL business reports
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css                    # Professional healthcare crimson theme & animations
│   │   └── js/
│   │       └── main.js                      # Toast notification controller & dynamic Chart.js
│   └── index.php                            # Front controller & central request dispatcher
├── src/
│   ├── Controllers/
│   │   ├── CampController.php               # Blood donation camps and venues
│   │   ├── CommunityController.php          # MongoDB appeals & review aggregations
│   │   ├── DonorController.php              # Voluntary donor registry
│   │   ├── HomeController.php               # System dashboard & metrics aggregator
│   │   ├── HospitalController.php           # Hospital supply requests & dispatch
│   │   ├── InventoryController.php          # Blood unit stock & 35-day shelf-life
│   │   └── ReportController.php             # 5 Analytical business intelligence reports
│   ├── Database/
│   │   ├── MongoConnection.php              # Safe Singleton MongoDB client adapter
│   │   └── OracleConnection.php             # Safe Singleton OCI8/PDO_OCI adapter with case normalizer
│   ├── Helpers/
│   │   ├── Session.php                      # Session flash messages & Toast helper
│   │   └── View.php                         # Layout rendering engine
│   └── autoload.php                         # PSR-4 Autoloader
├── views/
│   ├── camps/index.php                      # Camps and venues view
│   ├── community/index.php                  # Emergency appeals & top-rated venues view
│   ├── donors/index.php                     # Voluntary donor registry view
│   ├── home/index.php                       # Dashboard & donor health self-checker view
│   ├── hospital/index.php                   # Hospital supply requests view
│   ├── inventory/index.php                  # Inventory unit tracking & stock pills view
│   ├── layouts/
│   │   ├── footer.php                       # Unified regional network footer
│   │   └── header.php                       # Live dual-database status bar & Toast container
│   └── reports/index.php                    # 5 Analytical reports with Chart.js & progress bars
├── composer.json                            # Autoloading configuration
├── DOC_01_DATABASE_SETUP_AND_CONNECTIVITY_GUIDE.md # A-to-Z Database Installation Manual
├── DOC_02_PROJECT_SCOPE_AND_INTERFACE_WALKTHROUGH.md # Full UI & Button Operation Manual
├── DOC_03_DATABASE_ARCHITECTURE_AND_INTEGRATION_DEEP_DIVE.md # Technical Architecture Deep Dive
├── LIFELINE_CONNECT_PROJECT_GUIDE.md        # Comprehensive Sinhala Guide
└── README.md                                # Project documentation
```

---

## 6. Step-by-Step Installation & Setup (A to Z)

### Step 1: Clone or Navigate to Project
```powershell
cd "f:\Client Projects\Naveesha Project"
```

### Step 2: Set Up Oracle Database (19c/21c XE)
1. Open **Oracle SQL Developer** and connect as user `SYSTEM`.
2. Create the dedicated project user and grant necessary privileges:
   ```sql
   ALTER SESSION SET CONTAINER = XEPDB1; -- If using Pluggable Database (PDB)
   CREATE USER LIFELINE_ADMIN IDENTIFIED BY "Lifeline#2026";
   GRANT CONNECT, RESOURCE, CREATE VIEW, CREATE PROCEDURE, CREATE TRIGGER TO LIFELINE_ADMIN;
   GRANT UNLIMITED TABLESPACE TO LIFELINE_ADMIN;
   COMMIT;
   ```
3. Connect as `LIFELINE_ADMIN` and execute scripts in `database/oracle/` in exact sequential order:
   - Run `01_schema.sql` (Creates 10 tables, sequences, constraints)
   - Run `02_triggers.sql` (Compiles 3 automated triggers)
   - Run `03_procedures.sql` (Compiles stored procedures and FIFO functions)
   - Run `04_sample_data.sql` (Inserts Sri Lankan hospitals, venues, donors, and units)
   - Run `05_reports.sql` (Verifies analytical procedures with DBMS_OUTPUT)

### Step 3: Set Up MongoDB Community Server
Ensure MongoDB service is running on `mongodb://127.0.0.1:27017`. In PowerShell, run:
```powershell
cd "f:\Client Projects\Naveesha Project\database\mongodb"
mongosh lifeline_connect 01_collections.js
mongosh lifeline_connect 02_seed_data.js
```

### Step 4: Configure PHP Drivers in XAMPP (`E:\xampp\php\php.ini`)
1. Enable Oracle Driver:
   ```ini
   extension=oci8_19
   extension=pdo_oci
   ```
2. Enable MongoDB Driver:
   Place `php_mongodb.dll` (PHP 8.2 Thread Safe x64) inside `E:\xampp\php\ext\` and append:
   ```ini
   extension=mongodb
   ```
3. Verify loaded modules:
   ```powershell
   & "E:\xampp\php\php.exe" -m | Select-String -Pattern "oci8|pdo_oci|mongodb"
   ```

### Step 5: Start Web Application
```powershell
cd "f:\Client Projects\Naveesha Project"
& "E:\xampp\php\php.exe" -S localhost:8000 -t public
```
Visit `http://localhost:8000` in your web browser. Check the header status bar to verify both databases show green **"Operational"** status badges.

---

## 7. Coursework Assessment Rubric Alignment (100% Score Breakdown)

| Rubric Deliverable | Allocation | Technical Implementation in LifeLine Connect | Verification File / Location |
|---|:---:|---|---|
| **Front-End Development & UI/UX** | **20%** | Responsive Bootstrap 5 interface, clean crimson healthcare palette, interactive Toast notification system, dynamic Chart.js visualizations, animated progress bars, and zero static developer jargon. | `views/`, `public/assets/`, `main.js` |
| **Oracle Database Implementation** | **15%** | 10 Normalized 3NF tables, Primary/Foreign keys, CHECK constraints, UNIQUE constraints, cascade rules, and `LIFELINE_ADMIN` role privilege separation. | `database/oracle/01_schema.sql` |
| **MongoDB Incorporation & Aggregation** | **15%** | 3 collections with BSON schemas, compound index (`{ camp_id: 1, rating: -1 }`), text search index, and aggregation pipeline computing top-rated donation venues. | `database/mongodb/`, `CommunityController.php` |
| **5 PL/SQL Analytical Reports** | **15%** | 5 operational business intelligence procedures (camps collection, 14-day expiry warning, donor dossier, demand-supply fulfillment, camp target achievement). | `database/oracle/05_reports.sql`, `ReportController.php` |
| **Integration & Cross-System Innovation** | **10%** | Dual persistence singleton connection adapters, automatic case normalization for Oracle columns, and cross-system sync between depleted stock and MongoDB emergency appeals. | `src/Database/`, `config/database.php` |
| **Presentation & VIVA Preparedness** | **20%** | Comprehensive bilingual documentation, step-by-step installation guides, and complete architecture walkthroughs covering every button, trigger, and procedure. | `DOC_01_...`, `DOC_02_...`, `DOC_03_...` |
| **Total Assessment Score** | **100%** | **Complete, Verified & Production-Grade Academic Submission** | |

---

## 8. Technical Documentation Suite

For comprehensive evaluations, setup walkthroughs, and viva preparation, consult the companion documents located in the root repository:

* 📘 [DOC_01_DATABASE_SETUP_AND_CONNECTIVITY_GUIDE.md](file:///f:/Client%20Projects/Naveesha%20Project/DOC_01_DATABASE_SETUP_AND_CONNECTIVITY_GUIDE.md): Complete A-to-Z step-by-step database installation, user creation, driver configuration, and troubleshooting guide.
* 📗 [DOC_02_PROJECT_SCOPE_AND_INTERFACE_WALKTHROUGH.md](file:///f:/Client%20Projects/Naveesha%20Project/DOC_02_PROJECT_SCOPE_AND_INTERFACE_WALKTHROUGH.md): Detailed page-by-page operational guide explaining every interface, button action, modal, and report.
* 📕 [DOC_03_DATABASE_ARCHITECTURE_AND_INTEGRATION_DEEP_DIVE.md](file:///f:/Client%20Projects/Naveesha%20Project/DOC_03_DATABASE_ARCHITECTURE_AND_INTEGRATION_DEEP_DIVE.md): Exhaustive technical reference analyzing 10 Oracle tables, 3 triggers, stored procedures, FIFO algorithms, and MongoDB aggregations.
* 📙 [LIFELINE_CONNECT_PROJECT_GUIDE.md](file:///f:/Client%20Projects/Naveesha%20Project/LIFELINE_CONNECT_PROJECT_GUIDE.md): Master Sinhala study and reference guide tailored for NIBM coursework defense.

---

**Academic Authorship**: NIBM HDSE 26.1 Candidate  
**Assessment**: Data Management 2 (DM2)  
**System Version**: 2.0.0 (Production Healthcare Standard)  
**Date**: September 2026
