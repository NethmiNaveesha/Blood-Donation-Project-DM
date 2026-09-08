# LifeLine Connect — Database Architecture & Integration Deep Dive (A to Z)
**NIBM HDSE 26.1 — Data Management 2 Coursework Assessment**  
*Comprehensive Technical Reference for Oracle Relational Schema, MongoDB Collections, PL/SQL Triggers, Stored Procedures, and Web Connection Mechanics*

---

## පටුන (Table of Contents)
1. [දෙමුහුන් ගෘහ නිර්මාණ ශිල්පය (Hybrid Polyglot Architecture Overview)](#1-දෙමුහුන්-ගෘහ-නිර්මාණ-ශිල්පය)
2. [Web Application එක Database සමඟ සම්බන්ධ වන ආකාරය (Connection Layer Mechanics)](#2-web-application-එක-database-සමඟ-සම්බන්ධ-වන-ආකාරය)
   - [2.1 Configuration Mapping (`config/database.php`)](#21-configuration-mapping)
   - [2.2 Oracle Connection Singleton Handler (`OracleConnection.php`)](#22-oracle-connection-singleton-handler)
   - [2.3 MongoDB Connection Singleton Handler (`MongoConnection.php`)](#23-mongodb-connection-singleton-handler)
3. [Oracle Database — Tables 10, Constraints සහ Normalized Schema](#3-oracle-database--tables-10-constraints-සහ-normalized-schema)
   - [3.1 Entity-Relationship (ER) ආකෘතිය සහ 3NF Normalization](#31-entity-relationship-er-ආකෘතිය)
   - [3.2 Tables 10 හි සවිස්තරාත්මක Schema විග්‍රහය](#32-tables-10-හි-සවිස්තරාත්මක-schema-විග්‍රහය)
4. [Oracle PL/SQL Triggers 3 (ස්වයංක්‍රීය ව්‍යාපාරික නීති)](#4-oracle-plsql-triggers-3)
   - [4.1 `trg_validate_donation_eligibility` (පරිත්‍යාග සුදුසුකම් සත්‍යාපනය)](#41-trg_validate_donation_eligibility)
   - [4.2 `trg_set_inventory_expiry` (දින 35 ආයුකාලය ගණනය කිරීම)](#42-trg_set_inventory_expiry)
   - [4.3 `trg_update_request_fulfillment` (ඉල්ලීම් සපුරාලීම සහ ඒකක ISSUED කිරීම)](#43-trg_update_request_fulfillment)
5. [Oracle PL/SQL Stored Functions & Procedures (ගනුදෙනු පාලනය)](#5-oracle-plsql-stored-functions--procedures)
   - [5.1 `fn_is_donor_eligible` (සුදුසුකම් තීරණ ශ්‍රිතය)](#51-fn_is_donor_eligible)
   - [5.2 `fn_get_available_units` (සංචිත ගණනය කිරීමේ ශ්‍රිතය)](#52-fn_get_available_units)
   - [5.3 `sp_register_blood_donation` (පරිත්‍යාග ලියාපදිංචි කිරීමේ Procedure එක)](#53-sp_register_blood_donation)
   - [5.4 `sp_fulfill_hospital_request` (FIFO ස්වයංක්‍රීය බෙදාහැරීමේ Procedure එක)](#54-sp_fulfill_hospital_request)
6. [Oracle Analytical SQL Reports 5 (ව්‍යාපාරික බුද්ධි විමසුම්)](#6-oracle-analytical-sql-reports-5)
7. [MongoDB NoSQL Database Architecture (Collections 3, Aggregations & Text Index)](#7-mongodb-nosql-database-architecture)
   - [7.1 `camp_media_awareness` (ප්‍රචාරක මාධ්‍ය සහ BSON Schema)](#71-camp_media_awareness)
   - [7.2 `donor_feedback_reviews` (තරු ඇගයීම් සහ Aggregation Pipeline)](#72-donor_feedback_reviews)
   - [7.3 `emergency_appeals_forum` (හදිසි ඉල්ලීම් සහ Text Search Index)](#73-emergency_appeals_forum)
8. [දෙමුහුන් දත්ත සමමුහුර්තකරණය (Hybrid Polyglot Data Flow)](#8-දෙමුහුන්-දත්ත-සමමුහුර්තකරණය)

---

## 1. දෙමුහුන් ගෘහ නිර්මාණ ශිල්පය

සෞඛ්‍ය ක්ෂේත්‍රයේ රුධිර බැංකු ජාලයක අවශ්‍යතා සාමාන්‍ය තනි ඩේටාබේස් එකකින් පමණක් ඉටුකිරීම ප්‍රමාණවත් නොවේ:
1. **Relational ACID Core (Oracle Database)**:
   - රුධිර පරිත්‍යාගයක් සිදුකිරීම, රුධිර බෑගයක් Inventory එකට එකතු වීම, රෝහලකට රුධිරය නිකුත් කිරීම වැනි ක්‍රියාවලීන්හිදී **100% ACID (Atomicity, Consistency, Isolation, Durability)** ආරක්ෂාව පැවතිය යුතුය.
   - රුධිර බෑගයක් එකවර රෝහල් දෙකකට නිකුත් වීම (Double Allocation) හෝ කල් ඉකුත් වූ රුධිරය රෝගියෙකුට නිකුත් වීම වැනි බරපතල වෛද්‍ය වැරදි වැළැක්වීමට Foreign Keys, Check Constraints, සහ Database Triggers අත්‍යවශ්‍ය වේ.
2. **Flexible Unstructured Store (MongoDB NoSQL)**:
   - ප්‍රචාරක අත්පත්‍රිකා (Flyers/PDFs), පෝස්ටර් (Banners), විවිධ සමාජ මාධ්‍ය ටැග්, පරිත්‍යාගශීලීන් දක්වන නොයෙකුත් දිගැති අදහස් (Qualitative Reviews), සහ හදිසි රුධිර ඉල්ලීම් සඳහා සාමාන්‍ය ජනතාව දක්වන ප්‍රතිචාර (Nested Comments / Discussion Threads) Fixed Table Schema එකකට සීමා කළ නොහැක.
   - එබැවින්, Schema-flexible BSON Document Model එකක් සහ Text Search Indexes සහිත MongoDB Community Database එකක් ඒ සඳහා යොදාගෙන ඇත.

---

## 2. Web Application එක Database සමඟ සම්බන්ධ වන ආකාරය

LifeLine Connect පද්ධතියේ Web Application එක PHP 8.2 මඟින් ඩේටාබේස් දෙකටම සම්බන්ධ වන අභ්‍යන්තර යාන්ත්‍රණය පහත දැක්වේ:

```
[Web Application (PHP Controllers)]
        │
        ├──> OracleConnection::getInstance()  ──> config/database.php ['oracle']  ──> Oracle XE (Port 1521)
        │
        └──> MongoConnection::getInstance()   ──> config/database.php ['mongodb'] ──> MongoDB (Port 27017)
```

---

### 2.1 Configuration Mapping (`config/database.php`)
සම්බන්ධතා තොරතුරු සෘජුවම පහත PHP Array එක තුළ අඩංගු කර ඇත (`.env` ගොනු මත යැපීමක් නොමැත):

```php
<?php
return [
    'oracle' => [
        'host'     => 'localhost',
        'port'     => '1521',
        'service'  => 'XE',               // PDB එකක් නම් 'XEPDB1'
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

---

### 2.2 Oracle Connection Singleton Handler (`src/Database/OracleConnection.php`)
මෙම පන්තිය **Singleton Design Pattern** එකක් මත පදනම්ව නිර්මාණය කර ඇති අතර, පහත ප්‍රධාන කාර්යයන් ඉටුකරයි:
1. **Dual Driver Fallback**:
   - මුලින්ම PHP `oci8` ධාවකය පවතීදැයි බලයි.
   - එය නොමැති නම් ස්වයංක්‍රීයව `pdo_oci` ධාවකය හරහා සම්බන්ධ වේ.
   - කිසිදු ධාවකයක් නොමැති වුවද වෙබ් අඩවිය Crash නොවී `connected = false` ලෙස සටහන් කර "Service Standby" තත්ත්වයට පත්වේ.
2. **Column Case Normalization**:
   - Oracle Database එකෙන් සාමාන්‍යයෙන් Column Names ලැබෙන්නේ Uppercase (උදා: `DONOR_ID`, `BLOOD_GROUP`) වලිනි.
   - නමුත් අපගේ Controllers සහ Views බලාපොරොත්තු වන්නේ Lowercase keys ය (`$donor['donor_id']`).
   - එබැවින් `query()` ක්‍රමය තුළ `array_change_key_case($row, CASE_LOWER)` ක්‍රියාත්මක කර OCI8 සහ PDO_OCI දෙකේදීම Lowercase associative arrays සහතික කරයි.
3. **Stored Procedure Execution (`executeProcedure`)**:
   - PL/SQL Stored Procedures වල Bind Parameters (`IN`, `OUT`) නිවැරදිව Handle කර Transaction Integrity සුරකියි.

---

### 2.3 MongoDB Connection Singleton Handler (`src/Database/MongoConnection.php`)
1. PHP හි නිල `MongoDB\Client` ධාවකය පවතීදැයි පරීක්ෂා කරයි.
2. `mongodb://127.0.0.1:27017` හරහා `lifeline_connect` ඩේටාබේස් එක වෙත සම්බන්ධ වේ.
3. `getCollection($collectionName)` ක්‍රමය හරහා `camp_media_awareness`, `donor_feedback_reviews`, `emergency_appeals_forum` යන Collections වෙත ආරක්ෂිත ප්‍රවේශයක් ලබාදෙයි.
4. Database එක Offline වුවද `try-catch` මඟින් දෝෂය හසුකරගෙන UI එක Standby Empty State එකකට මාරු කරයි.

---

## 3. Oracle Database — Tables 10, Constraints සහ Normalized Schema

LifeLine Connect Relational Schema එක **3rd Normal Form (3NF)** දක්වා Normalise කර ඇත:
- **1NF**: සෑම Column එකකම ඇත්තේ Atomic Values පමණි (Repeating groups නොමැත).
- **2NF**: සංයුක්ත යතුරු (Composite Keys) මත Partial Dependency නොමැති අතර, සියලු Non-key attributes සම්පූර්ණ Primary Key එක මත රඳා පවතී.
- **3NF**: කිසිදු Transitive Dependency එකක් නොමැත (Non-key attributes වෙනත් non-key attributes මත රඳා නොපවතී).

---

### 3.1 Entity-Relationship (ER) සබඳතා සාරාංශය

```
[venues] 1 ────< N [camps] 1 ────< N [camp_assignments] >──── N 1 [staff_volunteers]
                     │
                     ├────< N [donation_history] >──── N 1 [donors]
                     │                                        │
                     ├────< N [blood_inventory]  >──── N 1 ───┘
                                     │ 1
                                     │
[hospitals] 1 ──< N [blood_requests] 1 ──< N [blood_distributions]
```

---

### 3.2 Tables 10 හි සවිස්තරාත්මක Schema විග්‍රහය

| අංකය | Table නම | Primary Key | Foreign Keys | ප්‍රධාන Constraints | කාර්යභාරය |
|---|---|---|---|---|---|
| 1 | `donors` | `donor_id` | නැත | `nic_passport` UNIQUE, `gender` CHECK, `weight_kg > 0`, `blood_group` CHECK | පරිත්‍යාගශීලීන්ගේ ප්‍රධාන ලේඛනය සහ සෞඛ්‍ය සුදුසුකම් |
| 2 | `venues` | `venue_id` | නැත | `capacity > 0` | රුධිර කඳවුරු පවත්වන ශාලා සහ ස්ථාන |
| 3 | `camps` | `camp_id` | `venue_id` -> `venues` | `target_units > 0`, `status` CHECK | ජංගම කඳවුරු කාලසටහන සහ ඉලක්ක |
| 4 | `staff_volunteers` | `member_id` | නැත | `nic_no` UNIQUE, `member_type` CHECK, `is_active` CHECK | වෛද්‍යවරුන්, හෙදියන් සහ ස්වේච්ඡා සේවකයින් |
| 5 | `camp_assignments` | `assignment_id` | `camp_id`, `member_id` | CASCADE ON DELETE | කඳවුරකට කාර්ය මණ්ඩලය අනුයුක්ත කිරීම (Many-to-Many) |
| 6 | `donation_history` | `donation_id` | `donor_id`, `camp_id` | `is_successful` CHECK ('Y','N') | වෛද්‍ය පරීක්ෂණ (HB, BP, Pulse) සහ Deferral හේතු |
| 7 | `blood_inventory` | `unit_id` | `donor_id`, `camp_id` | `blood_group` CHECK, `volume_ml > 0`, `status` CHECK | පරීක්ෂා කළ රුධිර බෑග් සහ දින 35 ආයුකාලය |
| 8 | `hospitals` | `hospital_id` | නැත | `registration_no` UNIQUE | ලියාපදිංචි රෝහල් ජාලය සහ හදිසි ඇමතුම් |
| 9 | `blood_requests` | `request_id` | `hospital_id` -> `hospitals` | `urgency_level` CHECK, `units_requested > 0` | රෝහල් විසින් ඉදිරිපත් කරන හදිසි රුධිර ඉල්ලීම් |
| 10 | `blood_distributions` | `distribution_id` | `request_id`, `unit_id` | `unit_id` UNIQUE (එක් ඒකකයක් එක්වරක් පමණි) | ශීත දාම ප්‍රවාහන (Cold Chain) බෙදාහැරීම් |

---

## 4. Oracle PL/SQL Triggers 3

පද්ධතියේ ආරක්ෂාව සහ දත්තවල නිවැරදිභාවය (Data Integrity) තහවුරු කිරීමට PL/SQL Triggers 3ක් භාවිතා වේ:

---

### 4.1 `trg_validate_donation_eligibility`
* **Timing & Event**: `BEFORE INSERT ON donation_history FOR EACH ROW`
* **ව්‍යාපාරික තර්කය (Business Logic)**:
  1. පරිත්‍යාගශීලියා `PERMANENT_DEFERRED` තත්ත්වයේ සිටී නම්, වහාම `RAISE_APPLICATION_ERROR(-20001)` මඟින් ගනුදෙනුව නවතා දමයි.
  2. පරිත්‍යාගශීලියාගේ ශරීර බර 50kg ට අඩු නම් (`v_weight < 50`):
     - `:NEW.is_successful := 'N';`
     - `:NEW.deferral_reason := 'Underweight deferral (Weight is below 50kg threshold)';`
     - පරිත්‍යාගශීලියාගේ තත්ත්වය `TEMPORARY_DEFERRED` බවට පත් කරයි.
  3. අවසන් පරිත්‍යාගයේ සිට දින 120ක් ගතවී නොමැති නම් (`v_days_since < 120`):
     - `:NEW.is_successful := 'N';`
     - `:NEW.deferral_reason := 'Interval deferral: Only X days elapsed (Min 120 days required)';`
     - පරිත්‍යාගශීලියාගේ තත්ත්වය `TEMPORARY_DEFERRED` බවට පත් කරයි.
  4. සියලු නීති සපුරා ඇත්නම් (`:NEW.is_successful = 'Y'`):
     - පරිත්‍යාගශීලියාගේ `last_donation_date` අද දිනය ලෙස යාවත්කාලීන කර `ELIGIBLE` තත්ත්වය තහවුරු කරයි.

---

### 4.2 `trg_set_inventory_expiry`
* **Timing & Event**: `BEFORE INSERT ON blood_inventory FOR EACH ROW`
* **ව්‍යාපාරික තර්කය**:
  - නව රුධිර බෑගයක් ඇතුළත් කිරීමේදී `expiry_date` ලබාදී නොමැති නම්, සම්මත CPDA-1 Whole Blood ආයුකාලය අනුව:
    ```sql
    :NEW.expiry_date := :NEW.collection_date + 35;
    ```
  - තත්ත්වය ස්වයංක්‍රීයව `AVAILABLE` බවට පත් කරයි.

---

### 4.3 `trg_update_request_fulfillment`
* **Timing & Event**: `AFTER INSERT ON blood_distributions FOR EACH ROW`
* **ව්‍යාපාරික තර්කය**:
  1. බෙදාහරින ලද රුධිර ඒකකය `blood_inventory` වගුවේ `status = 'ISSUED'` බවට පත් කරයි.
  2. අදාළ රෝහල් ඉල්ලීමේ `units_fulfilled` අගය එකකින් වැඩිකරයි (`units_fulfilled + 1`).
  3. ඉල්ලූ සියලු ඒකක ලබාදී අවසන් නම් (`units_fulfilled >= units_requested`):
     - රෝහල් ඉල්ලීමේ තත්ත්වය `FULFILLED` බවට පත් කරයි.
     - නැතහොත් `PARTIALLY_FULFILLED` බවට පත් කරයි.

---

## 5. Oracle PL/SQL Stored Functions & Procedures

---

### 5.1 `fn_is_donor_eligible(p_donor_id IN NUMBER) RETURN VARCHAR2`
- පරිත්‍යාගශීලියෙකුගේ සෞඛ්‍ය වාර්තා පරීක්ෂා කර තීරණාත්මක තත්ත්වය String එකක් ලෙස ලබාදෙයි:
  - `ELIGIBLE` (සුදුසුයි)
  - `NOT_ELIGIBLE: Body weight below 50.0 kg.`
  - `NOT_ELIGIBLE: Only X days since last donation. Minimum 120 days required.`
  - `NOT_ELIGIBLE: Permanently deferred for clinical safety.`

---

### 5.2 `fn_get_available_units(p_blood_group IN VARCHAR2) RETURN NUMBER`
- නිශ්චිත රුධිර කාණ්ඩයක කල් ඉකුත් නොවූ (`expiry_date > SYSDATE`) සක්‍රීය රුධිර ඒකක ගණන ලබාදෙයි.

---

### 5.3 `sp_register_blood_donation` (Atomic Transaction)
* **Parameters**:
  - `p_donor_id`, `p_camp_id`, `p_hemoglobin`, `p_blood_pressure`, `p_pulse` (IN)
  - `o_unit_id`, `o_status`, `o_message` (OUT)
* **කාර්යය**:
  - `fn_is_donor_eligible` මඟින් සුදුසුකම් සත්‍යාපනය කරයි.
  - `donation_history` වෙත වාර්තාවක් එක්කරයි.
  - `blood_inventory` වෙත දින 35 කල් ඉකුත්වීම සහිත නව ඒකකයක් සාදා එහි `unit_id` එක OUT parameter එකක් ලෙස ලබාදෙයි.
  - කිසියම් දෝෂයක් වුවහොත් `ROLLBACK` කර පද්ධතියේ අඛණ්ඩතාව සුරකියි.

---

### 5.4 `sp_fulfill_hospital_request` (FIFO Allocation)
* **Parameters**:
  - `p_request_id`, `p_dispatched_by` (IN)
  - `o_units_allocated`, `o_status`, `o_message` (OUT)
* **FIFO Cursor Mechanism**:
  - රෝහලට අවශ්‍ය රුධිර කාණ්ඩයේ ඒකක අතරින්, **කල් ඉකුත්වීමට ආසන්නතම ඒකක (Earliest Expiring First)** පිළිවෙළට තෝරාගනී:
    ```sql
    CURSOR c_available_units(cp_group VARCHAR2, cp_limit NUMBER) IS
        SELECT unit_id, expiry_date
        FROM blood_inventory
        WHERE blood_group = cp_group AND status = 'AVAILABLE' AND expiry_date > SYSDATE
        ORDER BY expiry_date ASC;
    ```
  - අවශ්‍ය ප්‍රමාණයට ඒකක Loop එකක් හරහා වෙන්කර `blood_distributions` වෙත ඇතුළත් කරයි.
  - තොග ප්‍රමාණවත් නොවේ නම් (`ex_zero_stock` Exception):
    `o_message := 'Insufficient stock for blood group ... Trigger MongoDB Emergency Broadcast.';` යනුවෙන් ප්‍රතිචාර දක්වයි.

---

## 6. Oracle Analytical SQL Reports 5

`ReportController.php` සහ `05_reports.sql` හි ක්‍රියාත්මක වන වාර්තා 5:

1. **Units by Group across Camps**:
   - `SELECT NVL(c.camp_name, 'Direct Intake'), i.blood_group, COUNT(i.unit_id), SUM(i.volume_ml) FROM blood_inventory i LEFT JOIN camps c ON i.camp_id = c.camp_id GROUP BY c.camp_name, i.blood_group`
2. **14-Day Expiring Units Alert**:
   - `SELECT unit_id, blood_group, collection_date, expiry_date, ROUND(expiry_date - SYSDATE) as days_remaining FROM blood_inventory WHERE status = 'AVAILABLE' AND expiry_date <= SYSDATE + 14`
3. **Donor Health Dossier**:
   - `SELECT d.donor_id, d.first_name, d.blood_group, d.weight_kg, COUNT(dh.donation_id) as total_donations FROM donors d LEFT JOIN donation_history dh ON d.donor_id = dh.donor_id GROUP BY ...`
4. **Hospital Supply Fulfillment**:
   - `SELECT h.hospital_name, r.blood_group_needed, SUM(r.units_requested), SUM(r.units_fulfilled), ROUND((SUM(r.units_fulfilled) / NULLIF(SUM(r.units_requested), 0)) * 100, 1) as fulfillment_pct ...`
5. **Mobile Camp Target Achievement**:
   - `SELECT c.camp_name, v.city, c.target_units, COUNT(i.unit_id) as actual_units, ROUND((COUNT(i.unit_id) / NULLIF(c.target_units, 0)) * 100, 1) as achievement_rate ...`

---

## 7. MongoDB NoSQL Database Architecture

MongoDB හි `lifeline_connect` ඩේටාබේස් එක තුළ පහත Collections 3 පවතී:

---

### 7.1 `camp_media_awareness`
* **කාර්යය**: කඳවුරු ප්‍රචාරක මාධ්‍ය සහ වෛද්‍ය මාර්ගෝපදේශ ගබඩා කිරීම.
* **Relational Link**: `camp_id` (Oracle `camps.camp_id` අගය සමඟ සම්බන්ධ වේ).
* **Document Structure**:
  ```json
  {
    "camp_id": 1,
    "camp_name": "Colombo Mega Blood Drive 2026",
    "awareness_materials": [
      {
        "type": "guideline_pdf",
        "title": "Pre-Donation Medical Preparation Guidelines",
        "file_url": "uploads/guidelines/pre_donation_rules.pdf",
        "format": "PDF",
        "file_size_kb": 450
      },
      {
        "type": "promotional_banner",
        "title": "Official Colombo Drive Social Banner",
        "image_url": "uploads/media/colombo_drive_banner.jpg",
        "dimensions": "1920x1080",
        "format": "JPG"
      }
    ],
    "social_tags": ["#GiveBloodSaveLives", "#ColomboDonation"],
    "created_at": "2026-08-01T09:00:00Z"
  }
  ```
* **Index**: `{ "camp_id": 1 }`

---

### 7.2 `donor_feedback_reviews`
* **කාර්යය**: පරිත්‍යාගශීලීන් ලබාදෙන ගුණාත්මක අදහස් සහ තරු 1-5 ඇගයීම්.
* **Validation**: `rating` (Min: 1, Max: 5), `camp_id`, `donor_name`, `feedback_text`.
* **Compound Index**: `{ "camp_id": 1, "rating": -1 }`
* **Aggregation Pipeline (Top-Rated Venues)**:
  `CommunityController.php` හි ක්‍රියාත්මක වන සැබෑ Aggregation කේතය:
  ```php
  $pipeline = [
      [
          '$group' => [
              '_id'            => '$camp_id',
              'venue_name'     => ['$first' => '$venue_name'],
              'average_rating' => ['$avg' => '$rating'],
              'total_reviews'  => ['$sum' => 1]
          ]
      ],
      ['$sort' => ['average_rating' => -1]],
      ['$limit' => 5]
  ];
  ```

---

### 7.3 `emergency_appeals_forum`
* **කාර්යය**: රෝහල් විසින් නිකුත් කරන හදිසි රුධිර ඉල්ලීම් සහ ප්‍රජා සාකච්ඡා නූල් (Discussion Threads).
* **Text Search Index**:
  ```javascript
  db.emergency_appeals_forum.createIndex({
      title: "text",
      description: "text",
      required_blood_group: "text"
  });
  ```
* **Embedded Thread Structure**:
  ```json
  {
    "type": "EMERGENCY_APPEAL",
    "required_blood_group": "O-",
    "hospital_name": "National Hospital of Sri Lanka",
    "urgency": "CRITICAL",
    "title": "Urgent Need for O Negative Blood for Emergency Surgery",
    "status": "OPEN",
    "discussion_threads": [
      {
        "comment_id": 1,
        "author_name": "Dr. Nimal Silva",
        "author_role": "Blood Bank Officer",
        "message": "1 unit dispatched. Still require 2 voluntary O- donors.",
        "timestamp": "2026-09-07T08:45:00Z"
      }
    ]
  }
  ```

---

## 8. දෙමුහුන් දත්ත සමමුහුර්තකරණය (Hybrid Polyglot Data Flow)

පද්ධතිය තුළ දත්ත ගලායන ආකාරය පිළිබඳ නිදසුනක්:

1. **රෝහල් ඉල්ලීමක් පැමිණීම**:
   - රෝහලක් විසින් `O-` ඒකක 3ක් ඉල්ලා `blood_requests` වගුවට ඉල්ලීමක් ඇතුළත් කරයි.
2. **Oracle FIFO ස්වයංක්‍රීය බෙදාහැරීම**:
   - `sp_fulfill_hospital_request` මඟින් `blood_inventory` පරීක්ෂා කරයි.
   - සංචිතයේ ඇත්තේ 1 ඒකකයක් පමණක් නම්, එම ඒකකය නිකුත් කර ඉල්ලීම `PARTIALLY_FULFILLED` කරයි.
3. **MongoDB හදිසි විකාශනය (Emergency Broadcast)**:
   - Oracle හි හිඟ වූ ඒකක 2 සඳහා, පද්ධතිය ස්වයංක්‍රීයව MongoDB හි `emergency_appeals_forum` වෙත `CRITICAL` හදිසි ඉල්ලීමක් විකාශනය කරයි.
4. **ප්‍රජා දායකත්වය**:
   - පරිත්‍යාගශීලීන් වෙබ් අඩවියේ Community Feed එක දැක රෝහල වෙත පැමිණ රුධිරය ලබාදෙයි.
   - එම පරිත්‍යාගය නැවත Oracle හි `donors`, `donation_history`, සහ `blood_inventory` වෙත එක්වේ.
5. **ප්‍රතිපෝෂණය**:
   - පරිත්‍යාගයෙන් පසු පරිත්‍යාගශීලියා MongoDB හි `donor_feedback_reviews` වෙත තරු 5ක් ලබාදෙමින් අදහස් දක්වයි.

මෙමඟින් සායනික ආරක්ෂාව (Clinical ACID Safety) සහ ප්‍රජා සන්නිවේදනය (Community Engagement) අතර **100% පරිපූර්ණ ඒකාබද්ධතාවයක්** LifeLine Connect පද්ධතිය තුළ සාක්ෂාත් කර ඇත.

---
**ලේඛනය සකස් කළේ**: LifeLine Connect Database Engineering & Architecture Team  
**අවසාන යාවත්කාලීනය**: 2026-09-08

