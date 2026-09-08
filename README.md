# 🩸 LifeLine Connect – Central Blood Bank Management Portal
> **National Institute of Business Management (NIBM)**  
> **Higher Diploma in Software Engineering (HDSE 26.1)**  
> **Module: Data Management 2 (DM2) – Coursework 1**

---

## 📖 1. Project Overview
**LifeLine Connect** is a centralized blood bank management portal designed for a regional healthcare network. The system seamlessly connects voluntary blood donors, hospital blood banks, and camp organizing committees to streamline whole blood donations, inventory shelf-life tracking, and emergency distribution.

### 🏛️ Polyglot Hybrid Architecture
* **Oracle Database 19c / 21c (XE)**: Core relational schema, transactional integrity, PL/SQL procedures, functions, triggers, cursors, and 5 analytical business reports.
* **MongoDB Community Server (NoSQL)**: High-speed, schema-flexible storage for camp promotional media, qualitative donor reviews, and real-time emergency appeals.
* **Front-End & Back-End**: PHP 8.x MVC with responsive HTML5, Bootstrap 5, FontAwesome, and Chart.js.

---

## 📁 2. Clean Directory Structure
```
Naveesha Project/
├── config/
│   ├── database.php            # Dual-DB credentials (Oracle & MongoDB)
│   └── app.php                 # Global app configuration & metadata
├── database/
│   ├── oracle/
│   │   ├── 01_schema.sql       # 10 Normalized tables & constraints
│   │   ├── 02_triggers.sql     # Automated PL/SQL business triggers
│   │   ├── 03_procedures.sql   # Stored procedures, functions & FIFO allocation
│   │   ├── 04_sample_data.sql  # Rich Sri Lankan sample dataset
│   │   └── 05_reports.sql      # 5 Analytical PL/SQL business reports
│   └── mongodb/
│       ├── 01_collections.js   # JSON validation schemas & text indexes
│       └── 02_seed_data.js     # Sample documents & 3 rubric query demos
├── src/
│   ├── autoload.php            # Built-in PSR-4 autoloader (zero external dependencies)
│   ├── Database/
│   │   ├── OracleConnection.php# Oracle wrapper (OCI8 / PDO_OCI with health diagnostics)
│   │   └── MongoConnection.php # MongoDB connection adapter
│   ├── Controllers/
│   │   ├── HomeController.php  # Dashboard & system metrics
│   │   ├── DonorController.php # Donor registry & health records
│   │   ├── CampController.php  # Blood donation camps & venues
│   │   ├── InventoryController.php # Unit tracking & 35-day expiry
│   │   ├── HospitalController.php  # Hospital requests & distributions
│   │   ├── ReportController.php    # 5 PL/SQL analytical reports
│   │   └── CommunityController.php # MongoDB reviews & emergency appeals
│   └── Helpers/
│       └── View.php            # Templating layout engine
├── views/
│   ├── layouts/
│   │   ├── header.php          # Navbar & live dual-DB health status bar
│   │   └── footer.php          # Footer & script dependencies
│   ├── home/index.php          # Landing page & eligibility simulator
│   ├── donors/index.php        # Donor registry UI
│   ├── camps/index.php         # Camps & venues UI
│   ├── inventory/index.php     # Stock balances & expiry alerts
│   ├── hospital/index.php      # Hospital requests & dispatch UI
│   ├── reports/index.php       # PL/SQL analytical reports tabs
│   └── community/index.php     # MongoDB appeals & reviews showcase
├── public/
│   ├── assets/
│   │   ├── css/style.css       # Clean medical crimson theme
│   │   └── js/main.js          # Interactive eligibility validator & charts
│   └── index.php               # Front controller / router
├── composer.json               # Package configuration
└── README.md                   # Complete documentation
```

---

## ⚙️ 3. Quick Start & Setup Guide

### Step 1: Start Web Server
You can run this project using **XAMPP** (`E:\xampp`):
1. Place or link this folder inside `htdocs` or run PHP's built-in server from the project directory:
   ```bash
   & "E:\xampp\php\php.exe" -S localhost:8000 -t public
   ```
2. Open your web browser and visit: `http://localhost:8000`

### Step 2: Set Up Oracle Database
1. Open **Oracle SQL Developer**.
2. Connect as `SYSTEM` and create the application schema user:
   ```sql
   CREATE USER LIFELINE_ADMIN IDENTIFIED BY "Lifeline@2026";
   GRANT CONNECT, RESOURCE, DBA TO LIFELINE_ADMIN;
   ```
3. Connect as `LIFELINE_ADMIN` and execute scripts in sequence:
   * `@database/oracle/01_schema.sql`
   * `@database/oracle/02_triggers.sql`
   * `@database/oracle/03_procedures.sql`
   * `@database/oracle/04_sample_data.sql`
   * `@database/oracle/05_reports.sql`

### Step 3: Set Up MongoDB
1. Start your local MongoDB server (`mongod` or MongoDB Windows Service).
2. Open **MongoDB Compass** or terminal with `mongosh`:
   ```bash
   mongosh lifeline_connect database/mongodb/01_collections.js
   mongosh lifeline_connect database/mongodb/02_seed_data.js
   ```

---

## 📊 4. Coursework Rubric Deliverables Breakdown
* **Front-end Development + ER Diagram (20%)**: Responsive Bootstrap 5 UI with intuitive workflow navigation and comprehensive database schema.
* **Oracle Database Implementation (15%)**: 10 normalized tables, strict constraints, roles/privileges, and robust backup mechanisms.
* **MongoDB Incorporation (15%)**: 3 flexible collections, text indexing on appeals, and aggregation pipeline for top-rated camps.
* **5 PL/SQL Reports (15%)**:
  1. Blood units collected by blood group across camps.
  2. Inventory levels and 14-day expiry warning alert.
  3. Individual donor health dossier and forward eligibility date.
  4. Hospital request demand-supply fulfillment efficiency.
  5. Camp performance vs target unit achievement rate.
* **Presentation & VIVA (20%)**: Clean, defensive code design allowing seamless explanations of triggers, procedures, and polyglot architecture.
* **Integration & Innovation (10%)**: Cross-system synchronization between Oracle inventory stock-outs and MongoDB emergency appeal broadcasts.

