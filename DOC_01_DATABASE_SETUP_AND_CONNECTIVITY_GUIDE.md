# LifeLine Connect — Database Setup & Connectivity Guide (A to Z)
**NIBM HDSE 26.1 — Data Management 2 Coursework Assessment**  
*Comprehensive Sinhala & English Step-by-Step Technical Setup Manual*

---

## පටුන (Table of Contents)
1. [හැඳින්වීම සහ පද්ධති අවශ්‍යතා (Introduction & System Requirements)](#1-හැඳින්වීම-සහ-පද්ධති-අවශ්‍යතා)
2. [Oracle Database ස්ථාපනය සහ Schema Setup (Oracle Setup Step-by-Step)](#2-oracle-database-ස්ථාපනය-සහ-schema-setup)
   - [2.1 Oracle Database XE බාගත කිරීම සහ Install කිරීම](#21-oracle-database-xe-බාගත-කිරීම-සහ-install-කිරීම)
   - [2.2 Oracle SQL Developer ස්ථාපනය කර සම්බන්ධ වීම](#22-oracle-sql-developer-ස්ථාපනය-කර-සම්බන්ධ-වීම)
   - [2.3 Database User (LIFELINE_ADMIN) සෑදීම](#23-database-user-lifeline_admin-සෑදීම)
   - [2.4 SQL Scripts 5 පිළිවෙළින් Run කිරීම](#24-sql-scripts-5-පිළිවෙළින්-run-කිරීම)
3. [MongoDB Database ස්ථාපනය සහ Data Setup (MongoDB Setup Step-by-Step)](#3-mongodb-database-ස්ථාපනය-සහ-data-setup)
   - [3.1 MongoDB Community Server & Mongosh බාගත කිරීම](#31-mongodb-community-server--mongosh-බාගත-කිරීම)
   - [3.2 MongoDB Collections & Validation Schema සකස් කිරීම](#32-mongodb-collections--validation-schema-සකස්-කිරීම)
   - [3.3 Sample Seed Data සහ Aggregation Scripts Run කිරීම](#33-sample-seed-data-සහ-aggregation-scripts-run-කිරීම)
   - [3.4 MongoDB Compass මඟින් තහවුරු කරගැනීම](#34-mongodb-compass-මඟින්-තහවුරු-කරගැනීම)
4. [PHP Driver Extension Setup (XAMPP PHP Configuration)](#4-php-driver-extension-setup-xampp-php-configuration)
   - [4.1 Oracle OCI8 / PDO_OCI Driver සක්‍රීය කිරීම](#41-oracle-oci8--pdo_oci-driver-සක්‍රීය-කිරීම)
   - [4.2 MongoDB PHP Extension සක්‍රීය කිරීම](#42-mongodb-php-extension-සක්‍රීය-කිරීම)
   - [4.3 Drivers නිවැරදිව Load වී ඇත්දැයි තහවුරු කිරීම](#43-drivers-නිවැරදිව-load-වී-ඇත්දැයි-තහවුරු-කිරීම)
5. [Web Application Configuration & Database Integration](#5-web-application-configuration--database-integration)
   - [5.1 `config/database.php` සැකසීම](#51-configdatabasephp-සැකසීම)
   - [5.2 Web Server එක Run කිරීම](#52-web-server-එක-run-කිරීම)
   - [5.3 Live Connection Badges සත්‍යාපනය කිරීම](#53-live-connection-badges-සත්‍යාපනය-කිරීම)
6. [පොදු දෝෂ සහ විසඳුම් (Troubleshooting & Common Errors)](#6-පොදු-දෝෂ-සහ-විසඳුම්-troubleshooting)

---

## 1. හැඳින්වීම සහ පද්ධති අවශ්‍යතා

LifeLine Connect පද්ධතිය නිර්මාණය කර ඇත්තේ **Hybrid Polyglot Persistence Architecture** එකක් මතය:
1. **Oracle Database (19c / 21c Express Edition)**: රුධිර පරිත්‍යාගශීලීන්, කඳවුරු, රුධිර බෑග් සංචිත (Inventory), රෝහල් ඉල්ලීම් සහ බෙදාහැරීම් පිළිබඳ සියලුම ගනුදෙනු (ACID Transactions) සහ 3NF Relational Tables 10 පාලනය කරයි.
2. **MongoDB Community Server (v6.0 / v7.0+)**: ප්‍රචාරක මාධ්‍ය (Banners, Guidelines), පරිත්‍යාගශීලීන්ගේ තරු 1-5 සමාලෝචන (Reviews & Ratings) සහ හදිසි රුධිර ඉල්ලීම් සාකච්ඡා (Emergency Appeals & Discussion Threads) පාලනය කරයි.
3. **PHP 8.2 (XAMPP)**: Front Controller MVC Architecture මත පදනම් වූ Web Application එක.

### මූලික පද්ධති අවශ්‍යතා:
* **Operating System**: Windows 10 / 11 (64-bit)
* **RAM**: අවම 8 GB (16 GB නිර්දේශිතයි)
* **Storage**: අවම 10 GB නිදහස් ඉඩක්
* **PHP Runtime**: PHP 8.2+ (ස්ථාපිත මාර්ගය: `E:\xampp\php\php.exe`)

---

## 2. Oracle Database ස්ථාපනය සහ Schema Setup

### 2.1 Oracle Database XE බාගත කිරීම සහ Install කිරීම
1. **Oracle Database Express Edition බාගත කරන්න**:
   - නිල වෙබ් අඩවියට පිවිසෙන්න: [Oracle Database XE Downloads](https://www.oracle.com/database/technologies/xe-downloads.html)
   - **Oracle Database 21c Express Edition for Windows x64** (හෝ 19c) බාගත කරන්න (ZIP file එකක් ලෙස ලැබේ).
2. **Installation එක සිදුකරන්න**:
   - බාගත වූ ZIP ගොනුව Extract කර `setup.exe` මත Right Click කර **Run as Administrator** දෙන්න.
   - License Agreement එක Accept කරන්න.
   - **Database Password එක ඇතුළත් කරන්න**: මෙහිදී `SYS`, `SYSTEM`, සහ `PDBADMIN` සඳහා මුරපදයක් (Password) ලබාදෙන්න (උදාහරණයක් ලෙස: `Oracle123` හෝ `Manager123`). **මෙම Password එක හොඳින් මතක තබාගන්න.**
   - Install පියවර අවසන් වන තෙක් රැඳී සිටින්න.
3. **ස්ථාපනය තහවුරු කරගැනීම**:
   - Windows Services (`services.msc`) විවෘත කර `OracleServiceXE` සහ `OracleOraDB21Home1TNSListener` සක්‍රීයව (Running) පවතීදැයි පරීක්ෂා කරන්න.

---

### 2.2 Oracle SQL Developer ස්ථාපනය කර සම්බන්ධ වීම
1. **SQL Developer බාගත කරන්න**:
   - [Oracle SQL Developer Download](https://www.oracle.com/tools/downloads/sqldev-downloads.html) වෙත ගොස් **Windows 64-bit with JDK included** බාගත කරගන්න.
   - ZIP එක Extract කර `sqldeveloper.exe` ධාවනය කරන්න.
2. **SYSTEM පරිශීලකයා ලෙස මුලින්ම Connect වන්න**:
   - SQL Developer හි වම්පස ඇති **Connections (+)** ලකුණ ක්ලික් කරන්න.
   - **Name**: `Local_System`
   - **Username**: `system`
   - **Password**: Install කිරීමේදී ලබාදුන් Password එක (උදා: `Oracle123`)
   - **Hostname**: `localhost`
   - **Port**: `1521`
   - **Service Name**: `XE` (හෝ `XEPDB1`)
   - **Test Connection** ක්ලික් කර **Success** ලැබුණු පසු **Connect** වන්න.

---

### 2.3 Database User (LIFELINE_ADMIN) සෑදීම
SQL Developer හි `system` connection එක විවෘත කර පහත SQL විධානයන් Run කරන්න (F5 ඔබන්න):

```sql
-- Pluggable Database එකකට සම්බන්ධ වන්නේ නම් (Oracle 19c/21c):
ALTER SESSION SET CONTAINER = XEPDB1;

-- LifeLine Connect සඳහා නව Database User කෙනෙකු සෑදීම
CREATE USER LIFELINE_ADMIN IDENTIFIED BY "Lifeline#2026";

-- අවශ්‍ය පූර්ණ බලතල (Grants) ලබාදීම
GRANT CONNECT, RESOURCE, CREATE VIEW, CREATE PROCEDURE, CREATE TRIGGER TO LIFELINE_ADMIN;
GRANT UNLIMITED TABLESPACE TO LIFELINE_ADMIN;

COMMIT;
```

> **සටහන**: ඔබ සාමාන්‍ය Container Database (CDB) භාවිතා කරන්නේ නම් Service Name එක `XE` ලෙසද, Pluggable Database (PDB) භාවිතා කරන්නේ නම් `XEPDB1` ලෙසද භාවිතා වේ.

---

### 2.4 SQL Scripts 5 පිළිවෙළින් Run කිරීම
දැන් SQL Developer හි `LIFELINE_ADMIN` පරිශීලකයා සඳහා අලුත් Connection එකක් සාදාගන්න:
* **Connection Name**: `LifeLine_Admin_XE`
* **Username**: `LIFELINE_ADMIN`
* **Password**: `Lifeline#2026`
* **Port**: `1521`
* **Service Name**: `XE` (හෝ `XEPDB1`)

සම්බන්ධ වූ පසු, ව්‍යාපෘතියේ `database/oracle/` ෆෝල්ඩරයේ ඇති ගොනු **පහත නිශ්චිත අනුපිළිවෙළට** Run කරන්න:

#### පියවර 1: `01_schema.sql` ධාවනය කරන්න
* SQL Developer හි File -> Open ගොස් `database/oracle/01_schema.sql` විවෘත කරන්න.
* **Run Script (F5)** ඔබන්න.
* **සිදුවන දේ**: `donors`, `venues`, `camps`, `staff_volunteers`, `camp_assignments`, `donation_history`, `blood_inventory`, `hospitals`, `blood_requests`, `blood_distributions` යන Normalized 3NF Tables 10 සහ Constraints සෑදේ.

#### පියවර 2: `02_triggers.sql` ධාවනය කරන්න
* `database/oracle/02_triggers.sql` විවෘත කර Run කරන්න (F5).
* **සිදුවන දේ**: 
  1. `trg_validate_donation_eligibility` (බර < 50kg හා දින 120 පරතරය පරික්ෂා කිරීම)
  2. `trg_set_inventory_expiry` (දින 35 කල් ඉකුත්වීම ස්වයංක්‍රීයව ගණනය කිරීම)
  3. `trg_update_request_fulfillment` (ඒකක ISSUED කිරීම හා ඉල්ලීම් FULFILLED කිරීම) සාර්ථකව Compile වේ.

#### පියවර 3: `03_procedures.sql` ධාවනය කරන්න
* `database/oracle/03_procedures.sql` විවෘත කර Run කරන්න (F5).
* **සිදුවන දේ**: 
  - `fn_is_donor_eligible` (පරිත්‍යාගශීලී සුදුසුකම් සත්‍යාපනය)
  - `fn_get_available_units` (රුධිර සංචිත ගණනය)
  - `sp_register_blood_donation` (පරිත්‍යාග ලියාපදිංචි කිරීමේ Transaction Procedure)
  - `sp_fulfill_hospital_request` (FIFO Cursor එක මඟින් කල් ඉකුත්වීමට ආසන්න ඒකක ස්වයංක්‍රීයව වෙන්කිරීම) සාර්ථකව Compile වේ.

#### පියවර 4: `04_sample_data.sql` ධාවනය කරන්න
* `database/oracle/04_sample_data.sql` විවෘත කර Run කරන්න (F5).
* **සිදුවන දේ**: ශ්‍රී ලංකාවේ ප්‍රධාන රෝහල් 5ක්, ශාලා 4ක්, පරිත්‍යාගශීලීන් 6 දෙනෙකු, කඳවුරු 3ක්, කාර්ය මණ්ඩලය 4ක්, සහ රුධිර බෑග් ඒකක දත්ත පද්ධතියට ඇතුළත් වී COMMIT වේ.

#### පියවර 5: `05_reports.sql` ධාවනය කරන්න
* `database/oracle/05_reports.sql` විවෘත කර Run කරන්න (F5).
* **සිදුවන දේ**: ව්‍යාපාරික විශ්ලේෂණ වාර්තා 5 ට අදාළ PL/SQL Procedures 5 සෑදෙන අතර DBMS_OUTPUT හරහා ඒවායේ නිවැරදිභාවය තහවුරු කෙරේ.

---

## 3. MongoDB Database ස්ථාපනය සහ Data Setup

### 3.1 MongoDB Community Server & Mongosh බාගත කිරීම
1. **MongoDB Community Server බාගත කරන්න**:
   - [MongoDB Community Server Download](https://www.mongodb.com/try/download/community) වෙත පිවිසෙන්න.
   - Version: **7.0 (Current)**, Platform: **Windows x64**, Package: **MSI** තෝරා Download කරන්න.
   - Installer එක Run කර **Complete** installation තෝරන්න.
   - **"Install MongoDB as a Service"** ටික් එක තබා Next කරන්න (Service Name: `MongoDB`, Port: `27017`).
   - "Install MongoDB Compass" ටික් එකද තබන්න (GUI එකක් ලෙස දත්ත බැලීමට පහසු වේ).
2. **MongoDB Shell (`mongosh`) බාගත කරන්න**:
   - [MongoDB Shell Download](https://www.mongodb.com/try/download/shell) වෙතින් ZIP එක බාගත කර `C:\Program Files\MongoDB\mongosh\` වැනි ස්ථානයකට දමා Windows PATH එකට එක්කරන්න.

---

### 3.2 MongoDB Collections & Validation Schema සකස් කිරීම
PowerShell හෝ Command Prompt විවෘත කර ඔබගේ ව්‍යාපෘතිය ඇති ෆෝල්ඩරයට පිවිසෙන්න:

```powershell
cd "f:\Client Projects\Naveesha Project\database\mongodb"
```

පහත විධානය ධාවනය කරන්න:
```powershell
mongosh lifeline_connect 01_collections.js
```
* **ප්‍රතිඵලය**: `lifeline_connect` ඩේටාබේස් එක තුළ `$jsonSchema` වලංගුකරණය (Validation) සහ Indexes සහිතව:
  1. `camp_media_awareness`
  2. `donor_feedback_reviews` (Index: `{ camp_id: 1, rating: -1 }`)
  3. `emergency_appeals_forum` (Text Index: `title`, `description`, `required_blood_group`) සෑදේ.

---

### 3.3 Sample Seed Data සහ Aggregation Scripts Run කිරීම
දෙවන Script එක ධාවනය කරන්න:
```powershell
mongosh lifeline_connect 02_seed_data.js
```
* **ප්‍රතිඵලය**:
  - Sample Guidelines PDFs, Promotional Banners, 5-Star Donor Reviews, සහ NHSL / Karapitiya හදිසි රුධිර ඉල්ලීම් ඇතුළත් වේ.
  - Coursework Rubric එකට අදාළ **MongoDB Aggregation Pipeline** (සාමාන්‍ය තරු අගය ගණනය කිරීම) සහ **Text Search Index Query** ක්ෂණිකව Run වී ප්‍රතිඵල Console එකේ පෙන්වයි.

---

### 3.4 MongoDB Compass මඟින් තහවුරු කරගැනීම
1. **MongoDB Compass** විවෘත කරන්න.
2. Connection String එක ලෙස `mongodb://127.0.0.1:27017` ලබාදී **Connect** වන්න.
3. වම්පස ලැයිස්තුවේ `lifeline_connect` ඩේටාබේස් එක සහ ඒ යටතේ Collections 3 සාර්ථකව සෑදී දත්ත ඇතුළත්ව ඇති බව දැකගත හැක.

---

## 4. PHP Driver Extension Setup (XAMPP PHP Configuration)

LifeLine Connect පද්ධතිය PHP මඟින් Oracle සහ MongoDB සමඟ සන්නිවේදනය කිරීමට අදාළ PHP Driver Extensions සක්‍රීය කළ යුතුය.

### 4.1 Oracle OCI8 / PDO_OCI Driver සක්‍රීය කිරීම
1. **`php.ini` ගොනුව විවෘත කරන්න**:
   - ගොනු මාර්ගය: `E:\xampp\php\php.ini`
2. **පහත පේළි සොයා ඉදිරියෙන් ඇති සෙමිකෝලනය (`;`) ඉවත් කරන්න**:
   ```ini
   extension=oci8_19    ; Oracle Database 19c/21c සඳහා
   extension=pdo_oci    ; PDO Oracle ධාවකය සඳහා
   ```
3. **Oracle Instant Client ස්ථාපනය (අවශ්‍ය නම්)**:
   - Oracle Database XE ඔබේ පරිගණකයේම ස්ථාපිත බැවින් එහි `bin` ෆෝල්ඩරය (උදා: `C:\app\user\product\21c\dbhomeXE\bin`) Windows System `PATH` එකෙහි තිබිය යුතුය. නැතහොත් [Oracle Instant Client Basic 64-bit](https://www.oracle.com/database/technologies/instant-client/winx64-64-downloads.html) බාගත කර `C:\instantclient_19_23` ලෙස Extract කර PATH එකට එක්කරන්න.

---

### 4.2 MongoDB PHP Extension සක්‍රීය කිරීම
1. **`php_mongodb.dll` බාගත කරන්න**:
   - PECL නිල වෙබ් අඩවියට පිවිසෙන්න: [PECL MongoDB Releases](https://pecl.php.net/package/mongodb)
   - ඔබගේ PHP අනුවාදයට ගැලපෙන DLL එක තෝරන්න:
     - PHP Version: **8.2**
     - Thread Safety: **Thread Safe (TS)**
     - Architecture: **x64**
2. **DLL ගොනුව Copy කරන්න**:
   - බාගත කළ ZIP එකෙන් `php_mongodb.dll` ගොනුව Extract කර `E:\xampp\php\ext\` ෆෝල්ඩරය තුළට Paste කරන්න.
3. **`php.ini` වෙත Extension එක එක්කරන්න**:
   - `E:\xampp\php\php.ini` ගොනුවේ අගට පහත පේළිය එක්කර Save කරන්න:
     ```ini
     extension=mongodb
     ```

---

### 4.3 Drivers නිවැරදිව Load වී ඇත්දැයි තහවුරු කිරීම
PowerShell එකක් විවෘත කර පහත විධානය ධාවනය කරන්න:

```powershell
& "E:\xampp\php\php.exe" -m | Select-String -Pattern "oci8|pdo_oci|mongodb"
```

* **බලාපොරොත්තු වන ප්‍රතිඵලය**:
  ```text
  mongodb
  oci8
  pdo_oci
  ```
මෙම නම් 3ම දිස්වේ නම්, ඔබගේ PHP පරිසරය Database දෙක සමඟම සන්නිවේදනයට 100% සූදානම්ය!

---

## 5. Web Application Configuration & Database Integration

### 5.1 `config/database.php` සැකසීම
ව්‍යාපෘතියේ `config/database.php` ගොනුව පරීක්ෂා කරන්න. ඔබගේ Oracle සහ MongoDB Credentials සෘජුවම පහත පරිදි සකසා ඇත:

```php
<?php
return [
    'oracle' => [
        'host'     => 'localhost',
        'port'     => '1521',
        'service'  => 'XE',               // PDB එකක් නම් 'XEPDB1' ලෙස යොදන්න
        'username' => 'LIFELINE_ADMIN',
        'password' => 'Lifeline#2026',
        'charset'  => 'AL32UTF8'
    ],
    'mongodb' => [
        'uri'      => 'mongodb://127.0.0.1:27017',
        'database' => 'lifeline_connect'
    ]
];
```

> **සටහන**: කිසිදු `.env` ගොනුවක් අවශ්‍ය නොවේ. සියල්ල සෘජු PHP Array එකකින් පාලනය වේ.

---

### 5.2 Web Server එක Run කිරීම
ව්‍යාපෘතිය Run කිරීමට PHP Built-in Web Server එක භාවිතා කිරීම පහසුම සහ ආරක්ෂිතම ක්‍රමයයි:

```powershell
cd "f:\Client Projects\Naveesha Project"
& "E:\xampp\php\php.exe" -S localhost:8000 -t public
```

දැන් ඔබගේ Web Browser එක විවෘත කර පහත ලිපිනයට පිවිසෙන්න:
```text
http://localhost:8000
```

---

### 5.3 Live Connection Badges සත්‍යාපනය කිරීම
වෙබ් අඩවිය විවෘත වූ පසු ඉහළ Navigation Bar (Header) සහ Home Dashboard එක පරීක්ෂා කරන්න:
1. **Header Navigation Status**:
   - `Enterprise Relational Core: Operational` (කොළ පැහැති Badge එකක් දිස්විය යුතුය).
   - `Community Database: Operational` (කොළ පැහැති Badge එකක් දිස්විය යුතුය).
2. **Home Dashboard Core Cards**:
   - Enterprise Relational Engine කොටසෙහි "Online & Synchronized" පෙන්වයි.
   - Community NoSQL කොටසෙහි "Online & Synchronized" පෙන්වයි.
   - Quick Stats Cards තුළ සැබෑ Registered Donors (6), Available Units (5), Camps (3), Pending Requests (1) සංඛ්‍යාවන් පෙන්වයි.

---

## 6. පොදු දෝෂ සහ විසඳුම් (Troubleshooting)

| අංකය | දෝෂය (Error) | ඇතිවීමට හේතුව | විසඳුම (Resolution) |
|---|---|---|---|
| 1 | **ORA-12541: TNS:no listener** | Oracle Listener Service එක ක්‍රියාත්මක නොවීම | Windows Services (`services.msc`) විවෘත කර `OracleOraDB...TNSListener` සේවාව **Start** කරන්න. |
| 2 | **ORA-01017: invalid username/password** | `LIFELINE_ADMIN` මුරපදය වැරදි වීම | SQL Developer වෙත SYSTEM ලෙස ගොස් `ALTER USER LIFELINE_ADMIN IDENTIFIED BY "Lifeline#2026";` Run කරන්න. |
| 3 | **ORA-12514: TNS:listener does not currently know of service** | Service Name එක `XE` වෙනුවට `XEPDB1` වීම හෝ අනෙක් පැත්ත | `config/database.php` හි `'service' => 'XEPDB1'` ලෙස මාරු කර බලන්න. |
| 4 | **Call to undefined function oci_connect()** | PHP OCI8 ධාවකය Load වී නොමැත | `php.ini` හි `extension=oci8_19` සක්‍රීය කර Apache / PHP Server එක Restart කරන්න. |
| 5 | **Class 'MongoDB\Driver\Manager' not found** | `php_mongodb.dll` ගොනුව නොමැති වීම | `E:\xampp\php\ext\` තුළට නිවැරදි DLL එක දමා `php.ini` හි `extension=mongodb` එක්කරන්න. |
| 6 | **Standby Mode (Grey Badge) පෙන්වීම** | Database Server එක ක්‍රියාත්මක නොවීම | Oracle හෝ MongoDB සේවාවන් Windows Services හරහා Start වී ඇත්දැයි බලන්න. LifeLine Connect පද්ධතිය කිසිවිටෙකත් Crash නොවී User-friendly ලෙස Standby පෙන්වයි. |

---
**ලේඛනය සකස් කළේ**: LifeLine Connect System Engineering Team  
**අවසාන යාවත්කාලීනය**: 2026-09-08

