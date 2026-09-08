# 🩸 LifeLine Connect – Central Blood Bank Management Portal
### NIBM HDSE 26.1 – Data Management 2 (DM2) Coursework Comprehensive Project Guide (සිංහල මාර්ගෝපදේශය)

---

## 📌 1. ප්‍රොජෙක්ට් එක පිළිබඳ හැඳින්වීම (Project Overview)

මෙම Coursework එක **NIBM - Higher Diploma in Software Engineering (HDSE)** හි **Data Management 2 (DM2)** මොඩියුලය සඳහා ලබා දී ඇති තනි පුද්ගල (Individual) ඇගයීමකි. 

ඔබ මෙහිදී නිර්මාණය කළ යුත්තේ **"LifeLine Connect"** නම් වූ ප්‍රාදේශීය රුධිර බැංකු ජාලයක් (Regional Blood Bank Network) කළමනාකරණය කරන මධ්‍යම වෙබ් පද්ධතියකි (Central Management Portal). 

### 🎯 පද්ධතියේ ප්‍රධාන අරමුණ:
* **ස්වේච්ඡා රුධිර පරිත්‍යාගශීලීන් (Voluntary Donors)**, **රෝහල් රුධිර බැංකු (Hospital Blood Banks)** සහ **ලේ දන්දීමේ කඳවුරු සංවිධායක කමිටු (Organizing Committees)** එකිනෙක සම්බන්ධ කිරීම.
* ලේ දන්දීමේ කඳවුරු (Blood Donation Camps) සැලසුම් කිරීම සහ කළමනාකරණය.
* පරිත්‍යාගශීලීන් ලියාපදිංචිය සහ ඔවුන්ගේ සෞඛ්‍ය සුදුසුකම් (Health Eligibility) පරීක්ෂා කිරීම.
* රුධිර තොග (Blood Inventory - A+, B+, O+, AB+, ආදිය) කළමනාකරණය සහ කල් ඉකුත්වීම් (Expiry Tracking) නිරීක්ෂණය කිරීම.
* රෝහල් වලින් ලැබෙන රුධිර ඉල්ලීම් (Hospital Requests) සහ බෙදාහැරීම් (Distribution) කළමනාකරණය.
* **Oracle Database (Relational)** සහ **MongoDB (NoSQL)** යන දත්ත සමුදාය ද්විත්වයම (Hybrid Architecture) එකම පද්ධතියකට සාර්ථකව සම්බන්ධ කිරීම.

---

## 🏆 2. ලකුණු බෙදී යන ආකාරය (Marking Rubric Breakdown - 100%)

| අංගය (Criteria) | ලකුණු ප්‍රතිශතය | 70%+ (A සාමාර්ථයක්) ලබා ගැනීමට අවශ්‍ය දේ |
| :--- | :---: | :--- |
| **Front-end Development + ER Diagram** | **20%** | පූර්ණ ක්‍රියාකාරී, ආකර්ෂණීය Front-end එකක්, සම්පූර්ණ Normalize (3NF) කරන ලද නිවැරදි ER/EER Diagram එකක්. |
| **Database Implementation (Oracle)** | **15%** | PL/SQL මගින් සියලු Database Operations ක්‍රියාත්මක කිරීම, නිවැරදි Schema, ශක්තිමත් Security (Roles/Privileges) සහ Backup Plan එකක් තිබීම. |
| **MongoDB Incorporation** | **15%** | නිවැරදි Collections සැකසීම, අවශ්‍ය Unstructured දත්ත ගබඩා කිරීම සහ Standard / Aggregation Queries පෙන්වීම. |
| **Reports & Business Logic (PL/SQL)** | **15%** | අර්ථවත් Business Reports 5ක්, ශක්තිමත් PL/SQL Logic (Functions/Procedures/Cursors) සහ උසස් Exception Handling. |
| **Completeness of the Project** | **5%** | සියලුම Requirements සම්පූර්ණයෙන් සම්පූර්ණ කර තිබීම. |
| **Presentation & Viva** | **20%** | ගැඹුරු තාක්ෂණික දැනුම, පැහැදිලි සන්නිවේදනය සහ විශ්වාසයෙන් යුතුව Viva එකට පිළිතුරු දීම. |
| **Integration & Innovation** | **10%** | Oracle සහ MongoDB අතර ප්‍රබල සම්බන්ධතාවයක් (Hybrid Integration) සහ නවෝත්පාදන භාවිතයන් (Hybrid Analytics). |

---

## 🛠️ 3. නිර්දේශිත Tech Stack එක (Recommended Tech Stack)

ඔබගේ ඉල්ලීම පරිදි **HTML + PHP** මූලික කරගනිමින්, Campus Project එකකට ගැළපෙන හොඳම සහ ප්‍රමිතියෙන් යුතු Tech Stack එක මෙසේය:

```
[Front-End: HTML5 / CSS3 / Bootstrap 5 / JavaScript]
                    │
                    ▼
   [Back-End: PHP 8.x (Apache Server - XAMPP)]
         │                              │
         ▼ (OCI8 / PDO_OCI)             ▼ (MongoDB Driver / Composer)
[Oracle Database 19c/21c XE]    [MongoDB Community Server]
 (Relational DB & PL/SQL)         (NoSQL DB - Media, Reviews, Forum)
```

1. **Front-End**:
   * **HTML5 & CSS3**: පිරිසිදු ව්‍යුහය සහ මෝස්තර නිර්මාණය.
   * **Bootstrap 5**: Responsive සහ Modern UI එකක් ඉතා ඉක්මනින් හා ආකර්ෂණීයව සාදා ගැනීමට (Mobile & Desktop).
   * **JavaScript / jQuery / Chart.js**: Dynamic Dropdowns, Form Validation සහ Dashboard Reports වල Graphs/Charts පෙන්වීම සඳහා.

2. **Back-End**:
   * **PHP (8.1 / 8.2)**: Core logic, Session Management, Authentication සහ API/Data handling සඳහා.
   * **XAMPP / WampServer**: Local Web Server එක ලෙස.

3. **Databases (ද්විත්ව Database Architecture)**:
   * **Primary Relational DB**: **Oracle Database 19c හෝ 21c Express Edition (XE)**
     * මෙවලම (Tool): **Oracle SQL Developer**.
     * Core Transactional data, Relational Tables, Constraints, PL/SQL (Procedures, Functions, Triggers, Cursors).
   * **Secondary NoSQL DB**: **MongoDB Community Edition (Server)**
     * මෙවලම (Tool): **MongoDB Compass**.
     * Unstructured media, Camp feedback, Reviews, Ratings, Emergency blood appeal notices, Discussion forum.

4. **PHP Extensions / Connectors (අතිශය වැදගත්)**:
   * **Oracle Connection**: PHP `oci8` extension එක හෝ `pdo_oci`. (Oracle Instant Client පරිගණකයේ install කර php.ini හි enable කළ යුතුය).
   * **MongoDB Connection**: PHP `mongodb` extension එක සහ Composer හරහා `mongodb/mongodb` library එක.

5. **Version Control & Submission**:
   * **Git & GitHub**: Project එකේ Code, SQL Scripts, MongoDB Scripts සහ Documentation Upload කිරීමට.

---

## 🏗️ 4. පද්ධති ව්‍යුහය (Hybrid System Architecture)

මෙම ප්‍රොජෙක්ට් එකේ විශේෂත්වය වන්නේ **Oracle (Relational)** සහ **MongoDB (NoSQL)** යන දෙකම එකට ක්‍රියා කිරීමයි (Polyglot Persistence).

```
+-------------------------------------------------------------------------------+
|                      LifeLine Connect Web Application                         |
+---------------------------------------+---------------------------------------+
                                        |
                 +----------------------+----------------------+
                 |                                             |
                 v                                             v
    +-------------------------+                   +-------------------------+
    |     Oracle Database     |                   |         MongoDB         |
    |      (Relational)       |                   |         (NoSQL)         |
    +-------------------------+                   +-------------------------+
    | • Donors Table          |                   | • Camp Media & Posters  |
    | • Blood Inventory       |                   | • Donor Reviews/Ratings |
    | • Camps & Venues        |                   | • Emergency Appeals     |
    | • Hospital Requests     |                   | • Community Forum & Q&A |
    | • Staff & Volunteers    |                   | • Medical Guidelines    |
    | • PL/SQL Business Logic |                   | • Dynamic Comments      |
    +-------------------------+                   +-------------------------+
```

### දත්ත බෙදාහරින ආකාරය (Why Dual Database?):
1. **Oracle Database එකට යන්නේ මොනවාද?**
   * ACID Properties අවශ්‍ය වන, දැඩි නීති (Strict Constraints, Foreign Keys) සහ මුදල්/තොග වැනි අතිශය සංවේදී ගනුදෙනු දත්ත (Transactional Data).
   * උදා: Donor ID, Blood Group Units, Hospital Requests, Donation Dates, Camp Schedules, Staff Allocations.
2. **MongoDB එකට යන්නේ මොනවාද?**
   * Schema-less, නම්‍යශීලී (Flexible), නිතර ව්‍යුහය වෙනස් විය හැකි දත්ත සහ විශාල Text / Media / Comments.
   * උදා: ලේ දන්දීමේ කඳවුරුවල Photos/Brochures metadata, Donor reviews (තරු 5න් rating සහ text feedback), හදිසි ලේ අවශ්‍යතා (Emergency Broadcast Posts), Discussion threads සහ Q&A.

---

## 📊 5. Database Design (ER/EER & Oracle Schema)

Coursework Rubric එකෙන් 20% ක්ම හිමිවන්නේ **Front-end + ER Diagram** සඳහාය. එබැවින් හොඳින් Normalize කළ (3NF) Database Design එකක් සෑදිය යුතුය.

### ප්‍රධාන Tables (Entities) සහ Attributes:

1. **`DONORS` (පරිත්‍යාගශීලීන්)**
   * `donor_id` (PK), `first_name`, `last_name`, `nic_passport`, `gender`, `dob`, `blood_group` (A+, A-, B+, B-, AB+, AB-, O+, O-), `contact_no`, `email`, `address`, `weight_kg`, `last_donation_date`, `eligibility_status` ('ELIGIBLE', 'TEMPORARY_DEFERRED', 'PERMANENT_DEFERRED'), `created_at`

2. **`VENUES` (ස්ථාන)**
   * `venue_id` (PK), `venue_name`, `address_line`, `city`, `district`, `capacity`, `contact_person`, `contact_phone`

3. **`CAMPS` (ලේ දන්දීමේ කඳවුරු)**
   * `camp_id` (PK), `camp_name`, `venue_id` (FK), `organizer_name`, `camp_date`, `start_time`, `end_time`, `target_units`, `status` ('SCHEDULED', 'ACTIVE', 'COMPLETED', 'CANCELLED')

4. **`BLOOD_INVENTORY` (රුධිර තොග)**
   * `unit_id` (PK), `donor_id` (FK), `camp_id` (FK - Optional/Nullable), `blood_group`, `collection_date`, `expiry_date` (සාමාන්‍යයෙන් collection date එකෙන් දින 35ක් හෝ 42ක්), `volume_ml` (උදා: 450ml), `status` ('AVAILABLE', 'RESERVED', 'ISSUED', 'DISCARDED_EXPIRED')

5. **`HOSPITALS` (රෝහල්)**
   * `hospital_id` (PK), `hospital_name`, `registration_no`, `city`, `district`, `contact_no`, `email`, `emergency_hotline`

6. **`BLOOD_REQUESTS` (රෝහල් ඉල්ලීම්)**
   * `request_id` (PK), `hospital_id` (FK), `blood_group_needed`, `units_requested`, `urgency_level` ('NORMAL', 'URGENT', 'CRITICAL_EMERGENCY'), `request_date`, `required_by_date`, `status` ('PENDING', 'APPROVED', 'PARTIALLY_FULFILLED', 'FULFILLED', 'REJECTED')

7. **`BLOOD_DISTRIBUTIONS` (රුධිර නිකුත් කිරීම්)**
   * `distribution_id` (PK), `request_id` (FK), `unit_id` (FK), `dispatch_date`, `received_by_staff`, `remarks`

8. **`STAFF_VOLUNTEERS` (සේවක මණ්ඩලය සහ ස්වේච්ඡා සාමාජිකයන්)**
   * `member_id` (PK), `full_name`, `member_type` ('DOCTOR', 'NURSE', 'LAB_TECH', 'VOLUNTEER'), `contact_no`, `email`, `status`

9. **`CAMP_ASSIGNMENTS` (කඳවුරු රාජකාරි පැවරීම්)**
   * `assignment_id` (PK), `camp_id` (FK), `member_id` (FK), `role_in_camp`, `assigned_hours`

10. **`DONATION_HISTORY` (පරිත්‍යාග ඉතිහාසය / Health Log)**
    * `donation_id` (PK), `donor_id` (FK), `camp_id` (FK), `donation_date`, `hemoglobin_level`, `blood_pressure`, `pulse_rate`, `deferral_reason` (සුදුසුකම් නොලැබුවේ නම් හේතුව), `is_successful` ('Y', 'N')

---

## ⚙️ 6. Oracle PL/SQL Requirements & Implementation (15% Marks)

Coursework එකේ පැහැදිලිව සඳහන් කර ඇත්තේ **PL/SQL (Procedures, Functions, Triggers, Cursors with Exception Handling)** භාවිතා කළ යුතු බවයි.

### A. Triggers (ස්වයංක්‍රීය ක්‍රියාවලි):
1. **`trg_check_donor_eligibility` (Before Insert on Donation History)**:
   * පරිත්‍යාගශීලියෙකු ලේ දීමට පෙර අවසන් වරට ලේ දුන් දින සිට අවම වශයෙන් මාස 4ක් (දින 120ක්) ගතවී ඇත්දැයි සහ බර 50kg ට වැඩිදැයි පරීක්ෂා කිරීම. නැතිනම් `RAISE_APPLICATION_ERROR` මගින් වළක්වාලීම.
2. **`trg_set_blood_expiry` (Before Insert on Blood Inventory)**:
   * අලුතින් Blood Unit එකක් ඇතුළත් වන විට `expiry_date` එක ස්වයංක්‍රීයව `collection_date + 35` (හෝ 42) ලෙස සකස් කිරීම.
3. **`trg_update_request_status` (After Insert on Blood Distributions)**:
   * Unit එකක් නිකුත් කළ විට, `BLOOD_REQUESTS` හි අවශ්‍ය වූ units ගණන සම්පූර්ණ වී ඇත්නම් status එක 'FULFILLED' ලෙසත්, අඩක් නම් 'PARTIALLY_FULFILLED' ලෙසත් ස්වයංක්‍රීයව update කිරීම.

### B. Stored Procedures (පද්ධති මෙහෙයුම්):
1. **`sp_register_blood_donation`**:
   * පරිත්‍යාගශීලියාගේ සෞඛ්‍ය දත්ත පරීක්ෂා කර, `DONATION_HISTORY` එකට දත්ත දමා, සාර්ථක නම් `BLOOD_INVENTORY` එකට අලුත් unit එකක් එක් කර, Donor ගේ `last_donation_date` update කිරීම (Transaction Control: COMMIT/ROLLBACK සහ Exception Handling සහිතව).
2. **`sp_fulfill_hospital_request`**:
   * රෝහලකින් ඉල්ලූ Blood Group එකට අදාළව දැනට `AVAILABLE` තත්ත්වයේ ඇති, කල් ඉකුත්වීමට ආසන්නම (FIFO - First Expire First Out) Blood Units තෝරාගෙන `BLOOD_DISTRIBUTIONS` එකට දැමීම සහ inventory status එක `ISSUED` කිරීම.
3. **`sp_assign_staff_to_camp`**:
   * වෛද්‍යවරුන් සහ හෙදියන් ලේ දන්දීමේ කඳවුරකට අනුයුක්ත කිරීම.

### C. Functions (ගණනය කිරීම්):
1. **`fn_is_donor_eligible(p_donor_id IN NUMBER) RETURN VARCHAR2`**:
   * Donor කෙනෙකුගේ ID එක දුන් විට, ඔහුට අද දින ලේ දිය හැකිද නැද්ද ('YES'/'NO') සහ හේතුව සොයා දෙන function එකක්.
2. **`fn_get_available_units(p_blood_group IN VARCHAR2) RETURN NUMBER`**:
   * යම් රුධිර කාණ්ඩයක කල් ඉකුත් නොවූ, ලබාගත හැකි Units ප්‍රමාණය ගණනය කර දීම.

---

## 📈 7. PL/SQL Business Reports (විශ්ලේෂණාත්මක වාර්තා 5) - (15% Marks)

Coursework එකේ **අවම වශයෙන් වාර්තා 5ක් (At least 5 business reports)** PL/SQL Cursors සහ Logic මගින් සාදා පෙන්විය යුතු බව දක්වා ඇත.

1. **වාර්තාව 1: Total Blood Units Collected by Blood Group Across Camps**
   * විවිධ ලේ දන්දීමේ කඳවුරු අනුව එක් එක් රුධිර කාණ්ඩයෙන් (A+, B+, O-, etc.) එකතු කරගත් මුළු ලේ ඒකක (Units) ප්‍රමාණය විශ්ලේෂණය කරන වාර්තාව.
2. **වාර්තාව 2: Blood Inventory Levels & Expiring Units Within a Given Period**
   * දැනට පවතින රුධිර තොග ප්‍රමාණය සහ ඉදිරි දින 7/14 ඇතුළත කල් ඉකුත් වන රුධිර ඒකක හඳුනාගැනීම (Discard වීම වැළැක්වීමට හදිසි රෝහල් වලට ලබාදීමට).
3. **වාර්තාව 3: Individual Donor Eligibility & Donation History Summary**
   * නිශ්චිත පරිත්‍යාගශීලියෙකුගේ සම්පූර්ණ ඉතිහාසය, ඔහු දුන් වාර ගණන, පසුගිය සෞඛ්‍ය තත්ත්වයන් සහ ඉදිරියේදී නැවත ලේ දිය හැකි දිනය දැක්වෙන වාර්තාව.
4. **වාර්තාව 4: Hospital Blood Request Fulfillment & Demand-Supply Analysis**
   * රෝහල් වලින් ලැබුණු ඉල්ලීම් වලින් කීයක් සම්පූර්ණයෙන් ලබා දුන්නේද, හිඟව පවතින රුධිර කාණ්ඩ මොනවාද යන්න පෙන්වන වාර්තාව.
5. **වාර්තාව 5: Camp Performance & Volunteer Contribution Evaluation**
   * එක් එක් කඳවුර සඳහා ඉලක්ක කළ Units (Target Units) සහ සත්‍ය වශයෙන් එකතු වූ Units සසඳා සාර්ථකත්ව ප්‍රතිශතය (%) සහ සහභාගී වූ කාර්ය මණ්ඩලයේ දායකත්වය පෙන්වන වාර්තාව.

*(මේ වාර්තා PL/SQL Package එකක් හෝ Cursors සහිත Procedures මගින් සකසා, PHP Web Page එකේ Chart.js හෝ HTML Tables මගින් අලංකාරව පෙන්විය හැක).*

---

## 🍃 8. MongoDB Integration (NoSQL Implementation) - (15% Marks)

PDF එකේ දක්වා ඇති පරිදි, Unstructured Data සහ Community Interaction සඳහා **MongoDB** අනිවාර්යයෙන් භාවිතා කළ යුතුය.

### MongoDB Collections:

#### 1. `camp_media_awareness` (ප්‍රචාරක ද්‍රව්‍ය සහ මාර්ගෝපදේශ)
```json
{
  "_id": "ObjectId(...)",
  "camp_id": 101,
  "camp_name": "Colombo Mega Blood Drive 2026",
  "awareness_materials": [
    {
      "type": "guideline_pdf",
      "title": "Donor Medical Preparation Rules",
      "file_url": "uploads/guidelines/prep_rules.pdf"
    },
    {
      "type": "promotional_banner",
      "image_url": "uploads/media/camp_banner_101.jpg",
      "dimensions": "1920x1080"
    }
  ],
  "social_tags": ["#GiveBloodSaveLives", "#ColomboDonation", "#LifeLineConnect"],
  "created_at": "2026-09-01T10:00:00Z"
}
```

#### 2. `donor_feedback_reviews` (පරිත්‍යාගශීලීන්ගේ අදහස් සහ තරු ලකුණු)
```json
{
  "_id": "ObjectId(...)",
  "camp_id": 101,
  "venue_name": "BMICH Hall A",
  "donor_id": 501,
  "donor_name": "Kasun Perera",
  "rating": 5,
  "feedback_text": "The medical staff was very gentle and professional. Refreshments were great!",
  "review_date": "2026-09-05T14:30:00Z",
  "verified_donor": true
}
```

#### 3. `emergency_appeals_forum` (හදිසි ලේ ඉල්ලීම්, ප්‍රජා සංවාද සහ Q&A)
```json
{
  "_id": "ObjectId(...)",
  "type": "EMERGENCY_APPEAL",
  "required_blood_group": "O-",
  "hospital_name": "National Hospital Colombo",
  "urgency": "CRITICAL",
  "title": "Urgent Need for O Negative Blood for Emergency Surgery",
  "description": "Patient undergoing critical cardiac surgery requires 3 units immediately.",
  "contact_number": "+94112691111",
  "status": "OPEN",
  "posted_date": "2026-09-07T08:00:00Z",
  "discussion_threads": [
    {
      "comment_id": 1,
      "author_name": "Dr. Nimal Silva",
      "author_role": "Blood Bank Officer",
      "message": "We have 1 unit arriving from Kandy. Need 2 more voluntary donors.",
      "timestamp": "2026-09-07T09:15:00Z"
    }
  ]
}
```

### MongoDB Queries (PDF එකේ අනිවාර්යයෙන්ම ඉල්ලා ඇති Queries):
1. **Retrieve all feedback and reviews for a specific blood donation camp or venue**:
   ```javascript
   db.donor_feedback_reviews.find({ "camp_id": 101 }).pretty();
   ```
2. **Identify top-rated donation camps based on aggregated donor feedback (Aggregation Pipeline)**:
   ```javascript
   db.donor_feedback_reviews.aggregate([
     { $group: {
         _id: "$camp_id",
         venue: { $first: "$venue_name" },
         average_rating: { $avg: "$rating" },
         total_reviews: { $sum: 1 }
       }
     },
     { $sort: { average_rating: -1 } },
     { $limit: 5 }
   ]);
   ```
3. **Search discussion threads or emergency appeals for specific keywords or required blood types**:
   ```javascript
   // Text Index සෑදීම
   db.emergency_appeals_forum.createIndex({ title: "text", description: "text", required_blood_group: "text" });
   
   // Text Query
   db.emergency_appeals_forum.find({
     $text: { $search: "O- cardiac surgery" }
   });
   ```

---

## 🔗 9. Hybrid Integration & Innovation (10% Marks)

ලකුණු සටහනේ **"Integration & Innovation (10%)"** කොටසින් උපරිම ලකුණු ලබාගැනීමට, Oracle සහ MongoDB පද්ධති දෙක හුදකලාව නොතබා **PHP යෙදුම තුළ එකිනෙක බද්ධ කළ යුතුය (Cross-System Use Cases)**:

1. **Hybrid Dashboard (Oracle + MongoDB Analytics)**:
   * කඳවුරක් තෝරාගත් විට:
     * **Oracle DB එකෙන්**: එකතු වූ Blood Units ගණන, Blood Group breakdown එක (A+, B+, etc.) සහ වියදම්/පිරිවැය.
     * **MongoDB එකෙන්**: එම කඳවුරේ Donor Rating එක (තරු ගණන), Feedback comments සහ ප්‍රචාරක ඡායාරූප.
   * මේ දෙකම එකම Web Page එකක එකට පෙන්වීම.
2. **Emergency Appeal Auto-Broadcasting**:
   * රෝහලකින් Oracle Database එකට 'CRITICAL_EMERGENCY' ඉල්ලීමක් ආ විට සහ Oracle Inventory හි තොග හිඟ නම්, ස්වයංක්‍රීයව MongoDB හි `emergency_appeals_forum` වෙත Post එකක් Publish වීම.
3. **Camp Recommendation Engine**:
   * Oracle හි සාර්ථකව වැඩිම Units එකතු වූ කඳවුරු සහ MongoDB හි ඉහළම Ratings ලැබූ කඳවුරු සංසන්දනය කර අනාගත කඳවුරු සඳහා හොඳම ස්ථාන (Venues) නිර්දේශ කිරීම.

---

## 💻 10. Web Application Features & Modules (PHP + HTML)

### ප්‍රධාන පරිශීලක භූමිකාවන් (User Roles):
1. **System / Blood Bank Administrator**:
   * සම්පූර්ණ Dashboard එක (Total Donors, Units in Stock, Expiring Soon, Active Camps).
   * Inventory Management (Stock In / Stock Out, Expiry Alerts).
   * PL/SQL Reports ජනනය කිරීම සහ බාගත කිරීම (PDF/Print).
2. **Hospital Representative**:
   * රුධිර ඉල්ලීම් (Blood Requests) ඉදිරිපත් කිරීම සහ එහි තත්ත්වය (Pending/Approved/Dispatched) සජීවීව බැලීම.
3. **Camp Organizing Committee**:
   * කඳවුරු ලියාපදිංචිය, Venue booking, ප්‍රචාරක බැනර්/ද්‍රව්‍ය MongoDB වෙත Upload කිරීම.
4. **Voluntary Donor / Public User**:
   * Donor Registration, සුදුසුකම් පරික්ෂාව (Online Eligibility Checker).
   * ඉදිරි කඳවුරු සෙවීම, පැවැති කඳවුරු වලට Feedback/Rating ලබාදීම.
   * හදිසි රුධිර අවශ්‍යතා පුවරුව (Emergency Appeals Board) බැලීම.

---

## 🛡️ 11. Database Administration (DBA) - Oracle Security & Backup

PDF හි Rubric එකේ **"strong security and backup mechanisms"** සඳහා ලකුණු වෙන් කර ඇති බැවින් පහත දේ ඇතුළත් කරන්න:

1. **Oracle User Roles & Privileges (Least Privilege Concept)**:
   ```sql
   -- Roles නිර්මාණය
   CREATE ROLE role_bloodbank_admin;
   CREATE ROLE role_hospital_user;
   CREATE ROLE role_camp_organizer;

   -- Admin හට සියලු Procedures run කිරීමට බලය
   GRANT EXECUTE ON sp_register_blood_donation TO role_bloodbank_admin;
   GRANT EXECUTE ON sp_fulfill_hospital_request TO role_bloodbank_admin;

   -- Hospital පරිශීලකයාට Requests දැමීමට පමණක් බලය
   GRANT INSERT, SELECT ON blood_requests TO role_hospital_user;
   ```
2. **Database Backup & Recovery Plan**:
   * **Oracle Data Pump (expdp / impdp)**: Schema එක සහ Data backup ගන්නා ආකාරය Script එකක් මගින් පෙන්වීම.
   * **MongoDB mongodump / mongorestore**: NoSQL දත්ත backup ගැනීමේ ක්‍රියාවලිය.
   * Documentation එකට Disaster Recovery Plan එකක් ඇතුළත් කිරීම.

---

## 🚀 12. පියවරෙන් පියවර වැඩ කටයුතු සැලසුම (Implementation Roadmap)

1. **පියවර 1: සැලසුම් කිරීම සහ න්‍යායාත්මක සැලැස්ම (Days 1 - 2)**
   * පද්ධතියේ Functional & Non-Functional Requirements ලැයිස්තුගත කිරීම.
   * Normalized (3NF) ER / EER Diagram එකක් Draw.io හෝ Oracle Data Modeler මගින් ඇඳීම.
2. **පියවර 2: Oracle Database Schema & Scripts සැකසීම (Days 3 - 4)**
   * Tables, Primary Keys, Foreign Keys, Constraints, Sequences නිර්මාණය කිරීම.
   * Realistic Sample Data විශාල ප්‍රමාණයක් ඇතුළත් කිරීම (Populate data).
   * PL/SQL Stored Procedures, Functions, Triggers, Cursors ලිවීම.
   * වාර්තා 5 ට අදාළ PL/SQL Reports scripts සකස් කිරීම.
3. **පියවර 3: MongoDB Database Setup (Day 5)**
   * MongoDB Compass/Shell මගින් Database සහ Collections සෑදීම.
   * Sample JSON Documents ඇතුළත් කිරීම.
   * අවශ්‍ය Aggregation Pipeline සහ Search Queries පරීක්ෂා කිරීම.
4. **පියවර 4: PHP + HTML Web Application එක ගොඩනැගීම (Days 6 - 9)**
   * Bootstrap 5 ආධාරයෙන් Clean, Medical/Blood Bank Theme UI එකක් නිර්මාණය කිරීම.
   * PHP Database Connection Helpers සෑදීම (Oracle OCI8 Helper + MongoDB Connection Helper).
   * Donor Management, Camp Scheduling, Inventory, Requests යන Module වල CRUD Operations ලිවීම.
   * PL/SQL Procedures PHP හරහා Execute කරවීම.
   * MongoDB එකෙන් Feedback සහ Emergency Appeals UI එකට සම්බන්ධ කිරීම.
5. **පියවර 5: Hybrid Integration & Business Reports Dashboards (Day 10)**
   * වාර්තා 5 Dashboard එකට Chart.js මගින් සම්බන්ධ කිරීම.
   * Oracle + MongoDB දත්ත එකට පෙන්වන Hybrid Views සකස් කිරීම.
6. **පියවර 6: Documentation, Git Push & Viva Preparation (Days 11 - 12)**
   * Code එක GitHub Repository එකකට Push කිරීම (Clean commits, README.md සහිතව).
   * PowerPoint Presentation එක සකස් කිරීම.
   * Viva එකට සූදානම් වීම.

---

## 🎤 13. Presentation & Viva එකට ඉහළ ලකුණු ගන්නා ආකාරය (20% Marks)

Viva එකේදී Lecturers ලා ප්‍රධාන වශයෙන් අසන ප්‍රශ්න:
1. *"ඇයි ඔයා Oracle සහ MongoDB දෙකම පාවිච්චි කළේ? එකකින් කරන්න බැරිද?"*
   * **පිළිතුර**: Oracle යොදාගත්තේ ACID compliance, දැඩි Constraints සහ Data Integrity අත්‍යවශ්‍ය වන Inventory, Requests සහ Donations සඳහායි. MongoDB යොදාගත්තේ නම්‍යශීලී (Unstructured) වන Reviews, Media files metadata, Discussion threads වැනි දත්ත වේගයෙන් Read/Write කිරීමටයි (Polyglot Persistence).
2. *"ඔයාගේ PL/SQL Trigger එකක් හෝ Procedure එකක් Explain කරන්න."*
   * ලේ දීමට සුදුසුකම් පරික්ෂා කරන Trigger එක (`trg_check_donor_eligibility`) හෝ රෝහල් ඉල්ලීම් සම්පූර්ණ කරන FIFO Procedure එක කේතය මගින් පෙන්වා පැහැදිලි කරන්න.
3. *"MongoDB Aggregation Pipeline එක වැඩ කරන්නේ කොහොමද?"*
   * $group, $avg, $sort පියවරයන් පැහැදිලි කර කඳවුරුවල ratings සාමාන්‍ය ගණනය කරන ආකාරය පෙන්වන්න.
4. *"PL/SQL Exception handling කළේ කොහොමද?"*
   * `NO_DATA_FOUND`, `DUP_VAL_ON_INDEX`, සහ User-defined Exceptions (`RAISE_APPLICATION_ERROR`) පෙන්වන්න.

---

> 💡 **සටහන**: ඔබ මෙම කටයුතු ආරම්භ කරන විට, මුලින්ම අවශ්‍ය වන්නේ **ER Diagram එක සහ Oracle SQL Script එක (Tables + Triggers + Procedures)** නිර්මාණය කර ගැනීමයි. ඊළඟට MongoDB Collections සහ PHP Web Application එක පහසුවෙන්ම එකතු කළ හැකිය.

