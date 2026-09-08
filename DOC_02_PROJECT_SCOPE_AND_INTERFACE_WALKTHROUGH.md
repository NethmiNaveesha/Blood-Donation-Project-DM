# LifeLine Connect — Project Scope & Comprehensive Interface Walkthrough (A to Z)
**NIBM HDSE 26.1 — Data Management 2 Coursework Assessment**  
*Detailed Operational Guide to System Scope, User Interfaces, Buttons, Actions & Reports*

---

## පටුන (Table of Contents)
1. [ව්‍යාපෘතියේ විෂය පථය සහ පසුබිම (Project Scope & Objectives)](#1-ව්‍යාපෘතියේ-විෂය-පථය-සහ-පසුබිම)
   - [1.1 ව්‍යාපෘතියේ අරමුණ (Problem Statement & Solution)](#11-ව්‍යාපෘතියේ-අරමුණ)
   - [1.2 දෙමුහුන් ගෘහ නිර්මාණ ශිල්පය (Hybrid Polyglot Architecture)](#12-දෙමුහුන්-ගෘහ-නිර්මාණ-ශිල්පය)
2. [පරිශීලක අතුරුමුහුණත් සහ ක්‍රියාකාරීත්වය A to Z (Interface Walkthrough)](#2-පරිශීලක-අතුරුමුහුණත්-සහ-ක්‍රියාකාරීත්වය-a-to-z)
   - [2.1 Home Dashboard (ප්‍රධාන පාලක පුවරුව)](#21-home-dashboard-ප්‍රධාන-පාලක-පුවරුව)
   - [2.2 Voluntary Donor Registry (පරිත්‍යාගශීලීන්ගේ ලේඛනය)](#22-voluntary-donor-registry-පරිත්‍යාගශීලීන්ගේ-ලේඛනය)
   - [2.3 Blood Donation Camps & Venues (රුධිර කඳවුරු සහ ස්ථාන)](#23-blood-donation-camps--venues-රුධිර-කඳවුරු-සහ-ස්ථාන)
   - [2.4 Blood Inventory & Expiry Management (රුධිර සංචිත සහ කල් ඉකුත්වීම්)](#24-blood-inventory--expiry-management-රුධිර-සංචිත-සහ-කල්-ඉකුත්වීම්)
   - [2.5 Hospital Requests & Blood Distribution (රෝහල් ඉල්ලීම් සහ බෙදාහැරීම්)](#25-hospital-requests--blood-distribution-රෝහල්-ඉල්ලීම්-සහ-බෙදාහැරීම්)
   - [2.6 Healthcare Network Analytical Reports (ව්‍යාපාරික විශ්ලේෂණ වාර්තා 5)](#26-healthcare-network-analytical-reports-ව්‍යාපාරික-විශ්ලේෂණ-වාර්තා-5)
   - [2.7 Community Engagement & Emergency Appeals (ප්‍රජා සහයෝගය සහ හදිසි ඉල්ලීම්)](#27-community-engagement--emergency-appeals-ප්‍රජා-සහයෝගය-සහ-හදිසි-ඉල්ලීම්)
3. [Interactive Toast Notifications සහ Client-side Logic](#3-interactive-toast-notifications-සහ-client-side-logic)

---

## 1. ව්‍යාපෘතියේ විෂය පථය සහ පසුබිම

### 1.1 ව්‍යාපෘතියේ අරමුණ
ශ්‍රී ලංකාවේ ජාතික රුධිර පාරවිලයන සේවය (NBTS) සහ ප්‍රාදේශීය රෝහල් ජාලය මුහුණ දෙන ප්‍රධාන අභියෝග කිහිපයක් පවතී:
1. **දත්ත විසිරී පැවතීම (Fragmented Data)**: රුධිර පරිත්‍යාගශීලීන්ගේ තොරතුරු සහ කඳවුරු විස්තර විවිධ රෝහල්වල වෙන වෙනම සටහන් වීම නිසා ජාතික මට්ටමේ ඒකාබද්ධ දත්ත පද්ධතියක් නොමැති වීම.
2. **රුධිරය අපතේ යාම (Wastage due to Shelf-life Expiry)**: සම්පූර්ණ රුධිරයේ (Whole Blood) ආයු කාලය දින 35ක් වන අතර, කල් ඉකුත්වීමට ආසන්න ඒකක කල්තියා හඳුනාගෙන අවශ්‍ය රෝහල් වෙත කඩිනමින් බෙදා නොහැරීම නිසා රුධිරය විනාශ වීම.
3. **හදිසි අවස්ථාවලදී රුධිරය සපයා ගැනීමේ ප්‍රමාදය**: හදිසි අනතුරු හෝ ශල්‍යකර්ම සඳහා ක්ෂණිකව රුධිරය අවශ්‍ය වූ විට, ප්‍රජාව සම්බන්ධ කරගත හැකි ඉක්මන් සන්නිවේදන මාධ්‍යයක් නොමැති වීම.

**LifeLine Connect** මඟින් මෙම අභියෝග සඳහා පූර්ණ ඩිජිටල් විසඳුමක් සපයයි:
- පරිත්‍යාගශීලීන්ගේ සෞඛ්‍ය සුදුසුකම් ස්වයංක්‍රීයව පරීක්ෂා කිරීම.
- FIFO (First-Expiring-First-Out) පදනම මත රුධිර ඒකක රෝහල් වෙත වෙන්කිරීම.
- රෝහල් ඉල්ලීම් සහ ප්‍රවාහන උෂ්ණත්වය (Cold Chain) නිරීක්ෂණය කිරීම.
- මහජනතාව සඳහා විවෘත හදිසි රුධිර ඉල්ලීම් සංසදයක් සහ කඳවුරු ඇගයීම් පද්ධතියක් පවත්වාගෙන යාම.

---

### 1.2 දෙමුහුන් ගෘහ නිර්මාණ ශිල්පය (Hybrid Polyglot Architecture)
මෙම ව්‍යාපෘතිය NIBM Data Management 2 නිර්ණායකයන්ට අනුකූලව දත්ත සමුදායන් දෙකක (Dual Database) එකතුවක් ලෙස ක්‍රියා කරයි:
* **Oracle Enterprise Relational Database (19c/21c XE)**: 3rd Normal Form (3NF) දක්වා Normalise කරන ලද Tables 10ක් හරහා මූලික සායනික දත්ත, පරිත්‍යාග ඉතිහාසය, රුධිර බෑග් සංචිත, රෝහල් ඉල්ලීම් සහ බෙදාහැරීම් ගනුදෙනු (ACID Transactions) පාලනය කරයි.
* **MongoDB NoSQL Community Database**: සාමාන්‍ය Relational Tables තුළ ගබඩා කිරීමට අපහසු Unstructured මාධ්‍ය (Guideline PDFs, Event Banners), සමාජ මාධ්‍ය ටැග්, පරිත්‍යාගශීලීන්ගේ තරු 1-5 සමාලෝචන සහ හදිසි සංසද සාකච්ඡා (Discussion Threads) කාර්යක්ෂමව ගබඩා කරයි.

---

## 2. පරිශීලක අතුරුමුහුණත් සහ ක්‍රියාකාරීත්වය A to Z

LifeLine Connect පද්ධතියේ සෑම පිටුවක්ම, එහි ඇති Button එකක් පාසා සිදුවන ක්‍රියාවලිය පහත විස්තර කෙරේ:

---

### 2.1 Home Dashboard (ප්‍රධාන පාලක පුවරුව)
* **URL**: `index.php?route=home`
* **පාලකයා**: `App\Controllers\HomeController`
* **අතුරුමුහුණතේ අඩංගු කොටස්**:

#### 1. Hero Welcome Banner:
- ජාතික රුධිර ජාලයේ මෙහෙවර විස්තර කරන ආකර්ෂණීය Header එකක්.
- **"Register Donor" Button**: ක්ලික් කළ විට සෘජුවම Voluntary Donor Registry (`route=donors`) පිටුවට යොමු කරයි.
- **"View Camps" Button**: ඉදිරි රුධිර කඳවුරු ලැයිස්තුව (`route=camps`) වෙත යොමු කරයි.
- **"Analytical Reports" Button**: ව්‍යාපාරික බුද්ධි තොරතුරු වාර්තා (`route=reports`) වෙත යොමු කරයි.

#### 2. Quick Real-Time Stats Cards (සංඛ්‍යාන කාඩ්පත් 4):
- **Registered Donors**: Oracle `donors` වගුවේ ඇති සක්‍රීය පරිත්‍යාගශීලීන් සංඛ්‍යාව සජීවීව පෙන්වයි.
- **Available Units**: `blood_inventory` වගුවේ `AVAILABLE` තත්ත්වයේ පවතින පරීක්ෂා කළ රුධිර බෑග් සංඛ්‍යාව පෙන්වයි.
- **Active / Sched. Camps**: සංවිධානය කර ඇති සහ දැනට ක්‍රියාත්මක කඳවුරු සංඛ්‍යාව පෙන්වයි.
- **Hospital Requests**: රෝහල් විසින් ඉදිරිපත් කර ඇති `PENDING` තත්ත්වයේ හදිසි ඉල්ලීම් ගණන පෙන්වයි.

#### 3. Enterprise vs Community Infrastructure Cards (තත්ත්ව පුවරු 2):
- **Enterprise Relational Core (Oracle)**: ඩේටාබේස් එක සම්බන්ධ වී ඇත්නම් කොළ පැහැති **"Operational"** ලාංඡනයද, නොමැති නම් අළු පැහැති **"Standby Mode"** ලාංඡනයද පෙන්වයි. Normalised Entities 10, FIFO Dispatch, සහ වාර්තා 5 පිළිබඳ තාක්ෂණික සාරාංශයක් දක්වයි.
- **Community Database (MongoDB)**: NoSQL Cluster එක සම්බන්ධ වී ඇත්නම් **"Operational"** ලාංඡනය පෙන්වයි. Campaign Media, Feedback Ratings, සහ Emergency Appeals නාලිකා පිළිබඳ සාරාංශයක් දක්වයි.

#### 4. Voluntary Donor Health Eligibility Self-Checker Widget:
- පරිත්‍යාගශීලියෙකුට රුධිරය දීමට සුදුසුදැයි ක්ෂණිකව පරික්ෂා කරගත හැකි සජීවී Widget එකකි.
- **Inputs**:
  - `Donor Age (Years)`: වයස අවුරුදු (18 - 65 අතර විය යුතුය).
  - `Weight (kg)`: ශරීර බර (අවම 50 kg විය යුතුය).
  - `Months Since Last Donation`: අවසන් වරට රුධිරය දුන් පසු ගතවූ මාස ගණන (අවම මාස 4ක් හෙවත් දින 120ක් විය යුතුය).
- **"Check Eligibility" Button**:
  - ක්ලික් කළ විට JavaScript මඟින් NBTS වෛද්‍ය නීති පරීක්ෂා කරයි.
  - සුදුසු නම්: කොළ පැහැති සාර්ථක පණිවිඩයක් සමඟ **Interactive Toast Notification** එකක් දිස්වේ.
  - නුසුදුසු නම් (උදා: බර 48kg නම්): රතු/කහ පැහැති අවවාදාත්මක පණිවිඩයක් සමඟ නුසුදුසු වීමට නිශ්චිත හේතුව පෙන්වයි.

---

### 2.2 Voluntary Donor Registry (පරිත්‍යාගශීලීන්ගේ ලේඛනය)
* **URL**: `index.php?route=donors`
* **පාලකයා**: `App\Controllers\DonorController`

#### ප්‍රධාන අංග සහ Buttons:
1. **"Register New Donor" Button**:
   - ක්ලික් කළ විට: `"Please complete the donor health assessment questionnaire."` යනුවෙන් Interactive Toast Alert එකක් විවෘත වේ.
2. **Donors Data Table (තීරු 9)**:
   - `Donor ID`: පරිත්‍යාගශීලියාගේ පද්ධති අංකය (උදා: `#D1`).
   - `Full Name`: සම්පූර්ණ නම (`Kasun Perera`).
   - `NIC / Passport`: අනන්‍ය ජාතික හැඳුනුම්පත් අංකය.
   - `Blood Group`: රතු පැහැති කැපී පෙනෙන Badge එකක් ලෙස (`O+`, `A+`, `AB-`).
   - `Gender`: ස්ත්‍රී/පුරුෂ භාවය (`MALE`, `FEMALE`).
   - `Weight`: ශරීර බර (`68.5 kg`).
   - `Last Donation`: අවසන් වරට රුධිරය ලබාදුන් දිනය.
   - `Status`: සෞඛ්‍ය තත්ත්වය අනුව කොළ පැහැති `ELIGIBLE` හෝ කහ පැහැති `DEFERRED` ලාංඡනය.
   - **Actions ("View Dossier" ඇස ලකුණ සහිත Button එක)**:
     - ක්ලික් කළ විට: `"Opening medical history for #D..."` යනුවෙන් Toast එකක් හරහා එම පරිත්‍යාගශීලියාගේ සායනික ඉතිහාසය විවෘත වීමේ ක්‍රියාවලිය පෙන්වයි.
3. **Empty State Handing**:
   - ඩේටාබේස් එක සම්බන්ධ නොමැති විට හෝ දත්ත නොමැති විට කිසිදු දෝෂයක් (Error) නොපෙන්වා, පිරිසිදු `fa-users-slash` අයිකනය සහිත "No voluntary donor records currently registered" පණිවිඩය පෙන්වයි.

---

### 2.3 Blood Donation Camps & Venues (රුධිර කඳවුරු සහ ස්ථාන)
* **URL**: `index.php?route=camps`
* **පාලකයා**: `App\Controllers\CampController`

#### ප්‍රධාන අංග සහ Buttons:
1. **"Schedule New Camp" Button**:
   - නව කඳවුරක් සැලසුම් කිරීම සඳහා වන Action Button එක. ක්ලික් කළ විට Venue Booking සහ Medical Team Roster එක ලබාදෙන ලෙස Toast එකක් දිස්වේ.
2. **Camps Data Table (තීරු 8)**:
   - `Camp ID`: කඳවුරු අංකය (`#C1`).
   - `Camp Name`: කඳවුරේ නම (`Colombo Mega Blood Drive 2026`).
   - `Venue & City`: ශාලාව සහ නගරය Relational Join එකක් මඟින් එකතු කර පෙන්වයි (`BMICH Exhibition Hall A (Colombo)`).
   - `Date & Time`: පැවැත්වෙන දිනය සහ වේලාව.
   - `Organizer`: සංවිධායක මණ්ඩලය (`Lions Club Colombo Central`).
   - `Target Units`: එකතු කිරීමට බලාපොරොත්තු වන ඉලක්කගත රුධිර ඒකක ගණන (`100 Units`).
   - `Status`: කඳවුරේ තත්ත්වය (`SCHEDULED`, `ACTIVE`, `COMPLETED`).
   - **Actions ("View Details" Button)**:
     - ක්ලික් කළ විට: අදාළ කඳවුර සඳහා අනුයුක්ත කර ඇති වෛද්‍යවරුන් සහ හෙදියන්ගේ ලැයිස්තුව (Staff Roster) පිළිබඳ තොරතුරු Toast එකක් මඟින් සක්‍රීය කරයි.

---

### 2.4 Blood Inventory & Expiry Management (රුධිර සංචිත සහ කල් ඉකුත්වීම්)
* **URL**: `index.php?route=inventory`
* **පාලකයා**: `App\Controllers\InventoryController`

#### ප්‍රධාන අංග සහ Buttons:
1. **8 Blood Group Stock Pills (රුධිර කාණ්ඩ 8 හි සජීවී සංචිත)**:
   - පිටුවේ ඉහළින් `A+`, `A-`, `B+`, `B-`, `AB+`, `AB-`, `O+`, `O-` යන කාණ්ඩ 8 ම සඳහා වෙන වෙනම කුඩා කාඩ්පත් 8ක් පවතී.
   - Oracle `blood_inventory` වගුවේ ඇති සැබෑ ඒකක සංඛ්‍යාව `GROUP BY blood_group` මඟින් ගණනය කර ක්ෂණිකව පෙන්වයි (උදා: O+ = 1, A+ = 1, B+ = 1).
2. **"Expiry Alert Scan" Button**:
   - රතු/කහ පැහැති අවවාදාත්මක බොත්තමකි. ක්ලික් කළ විට: දින 14ක් ඇතුළත කල් ඉකුත්වන රුධිර ඒකක හඳුනාගැනීමේ Scan එකක් ක්‍රියාත්මක කර Toast එකක් පෙන්වයි.
3. **"Log New Unit" Button**:
   - සායනාගාර පරීක්ෂණ අවසන් වූ පසු නව රුධිර බෑගයක් පද්ධතියට ඇතුළත් කිරීමේ Action එක සක්‍රීය කරයි.
4. **Blood Units Table (තීරු 7)**:
   - `Unit ID`: බාර්කෝඩ් අංකය (`#U1`).
   - `Blood Group`: රුධිර කාණ්ඩය.
   - `Donor ID`: රුධිරය ලබාදුන් පරිත්‍යාගශීලියාගේ ID එක (`#D1`).
   - `Collection Date`: රුධිරය ලබාගත් දිනය.
   - `Expiry Date`: දින 35 සම්මත ආයුකාලය අවසන් වන දිනය (රතු පැහැයෙන් පෙන්වයි).
   - `Volume`: පරිමාව (`450 ml`).
   - `Status`: තත්ත්වය (`AVAILABLE`, `ISSUED`).

---

### 2.5 Hospital Requests & Blood Distribution (රෝහල් ඉල්ලීම් සහ බෙදාහැරීම්)
* **URL**: `index.php?route=hospital`
* **පාලකයා**: `App\Controllers\HospitalController`

#### ප්‍රධාන අංග සහ Buttons:
1. **"Submit Emergency Request" Button**:
   - රෝහලකින් නව හදිසි රුධිර ඉල්ලීමක් ලියාපදිංචි කිරීමේ බොත්තම. ක්ලික් කළ විට හදිසි මට්ටම තෝරාගැනීමට Toast Alert එකක් ලබාදෙයි.
2. **Requests & Distribution Table (තීරු 8)**:
   - `Request ID`: ඉල්ලුම් අංකය (`#R1`).
   - `Hospital Name`: ඉල්ලුම් කළ රෝහල සහ නගරය (`National Hospital of Sri Lanka (Colombo)`).
   - `Blood Group Needed`: අවශ්‍ය රුධිර කාණ්ඩය (`O-`).
   - `Units`: ඉල්ලූ ඒකක ගණන.
   - `Urgency Level`: 
     - සාමාන්‍ය අවස්ථා: `URGENT`, `NORMAL` (කහ පැහැති Badge).
     - අතිශය හදිසි අවස්ථා: `CRITICAL_EMERGENCY` අවස්ථාවලදී **Flashing Red Pulse Animation Badge** එකක් ලෙස පෙන්වයි.
   - `Request Date`: ඉල්ලූ දිනය.
   - `Status`: `PENDING`, `PARTIALLY_FULFILLED`, `FULFILLED`.
   - **"Process & Dispatch" Button**:
     - සෑම පේළියකම දකුණුපස ඇති මෙම බොත්තම ක්ලික් කළ විට: Oracle හි ඇති **FIFO Stored Procedure** එක ක්‍රියාත්මක කර, කල් ඉකුත්වීමට ආසන්නතම රුධිර බෑගය ස්වයංක්‍රීයව මෙම රෝහල වෙත වෙන්කර ශීත දාම ප්‍රවාහනයට (Cold Chain Dispatch) මුදාහැරීමේ සාර්ථක Toast එකක් ලබාදෙයි.

---

### 2.6 Healthcare Network Analytical Reports (ව්‍යාපාරික විශ්ලේෂණ වාර්තා 5)
* **URL**: `index.php?route=reports`
* **පාලකයා**: `App\Controllers\ReportController`

මෙම පිටුවෙහි NIBM Coursework Marking Rubric එකට අදාළ **PL/SQL Analytical Business Reports 5** අන්තර්ක්‍රියාකාරී Navigation Tabs 5ක් ලෙස අඩංගු කර ඇත:

```
[1. Units by Blood Group] [2. Expiring Units Alert] [3. Donor Health History] [4. Request Fulfillment] [5. Camp Performance]
```

#### Tab 1: Whole Blood Units Collected Across Camps
- **Chart.js Dynamic Bar Chart**: ඩේටාබේස් එකේ ඇති සැබෑ රුධිර ඒකක ගණන රතු පැහැති Dynamic Bar Chart එකක් ලෙස දෘශ්‍යමාන කරයි (Zero static values).
- **Data Table**: කඳවුරේ නම, රුධිර කාණ්ඩය, එකතු කළ ඒකක ගණන සහ මුළු මිලිලීටර් පරිමාව (Volume ml) පෙන්වයි.

#### Tab 2: Inventory Shelf-Life & 14-Day Expiry Forecast
- **Priority Dispatch Alert Banner**: දින 14 ඇතුළත කල් ඉකුත්වන ඒකක ගණන කහ පැහැති Alert එකක් ලෙස පෙන්වයි.
- **Data Table**: Unit ID, රුධිර කාණ්ඩය, එකතු කළ දිනය, කල් ඉකුත්වන දිනය, සහ **Days Remaining (ඉතිරිව ඇති දින ගණන)** පෙන්වයි.

#### Tab 3: Voluntary Donor Health Dossier & Eligibility Status
- පරිත්‍යාගශීලීන්ගේ සම්පූර්ණ සායනික සාරාංශය.
- නම, රුධිර කාණ්ඩය, බර, ජීවිත කාලය තුළ සිදුකළ පරිත්‍යාග ගණන (Lifetime Donations), අවසන් පරිත්‍යාග දිනය සහ Decision Status (`ELIGIBLE` / `DEFERRED`) පෙන්වයි.

#### Tab 4: Hospital Supply Fulfillment & Demand-Supply Analysis
- රෝහල්වල ඉල්ලුම සහ සැබෑ සැපයුම සංසන්දනය කරයි.
- රෝහලේ නම, ඉල්ලූ රුධිර කාණ්ඩය, ඉල්ලූ ඒකක, සැපයූ ඒකක.
- **Fulfillment Rate**: කොළ පැහැති **Animated Bootstrap Progress Bar** එකක් මඟින් සපුරාලූ ප්‍රතිශතය (උදා: `100%`, `40%`) පෙන්වයි.

#### Tab 5: Mobile Camp Performance vs Target Collection
- කඳවුරුවල සැලසුම්ගත ඉලක්කය සහ සැබෑ සාර්ථකත්වය ඇගයීම.
- කඳවුරේ නම, නගරය, ඉලක්කගත ඒකක (Target), සැබවින්ම එකතු කළ ඒකක (Actual Collected), සහ සාර්ථකත්ව ප්‍රතිශතය (`% Achieved`) පෙන්වයි.

---

### 2.7 Community Engagement & Emergency Appeals (ප්‍රජා සහයෝගය සහ හදිසි ඉල්ලීම්)
* **URL**: `index.php?route=community`
* **පාලකයා**: `App\Controllers\CommunityController`
* **දත්ත මූලාශ්‍රය**: **MongoDB Community Database**

#### ප්‍රධාන කොටස් 2:
1. **Live Emergency Blood Appeals Feed (වම්පස තීරුව)**:
   - රෝහල් විසින් MongoDB වෙත යොමුකරන හදිසි රුධිර ඉල්ලීම් (Emergency Appeals).
   - රුධිර කාණ්ඩය (`O- NEEDED`, `B+ NEEDED`), හදිසි මට්ටම (`CRITICAL`, `URGENT`), රෝහලේ නම සහ රෝගියාගේ තත්ත්වය පිළිබඳ විස්තරය.
   - සම්බන්ධීකරණ දුරකථන අංකය සහ ඒ සඳහා මහජනතාව දක්වා ඇති පිළිතුරු සංඛ්‍යාව (`Replies Badge`).
   - **"Post Emergency Appeal" Button**: නව හදිසි ඉල්ලීමක් සටහන් කිරීමේ Toast Form එක සක්‍රීය කරයි.

2. **Highest-Rated Donation Venues (දකුණුපස තීරුව)**:
   - **MongoDB Aggregation Pipeline** එකක් මඟින් සැබෑ පරිත්‍යාගශීලී සමාලෝචන (Reviews) විශ්ලේෂණය කර, ඉහළම තරු ලකුණු (Average Star Rating) ලබාගත් කඳවුරු ශාලා ශ්‍රේණිගත කර පෙන්වයි.
   - ශාලාවේ නම (උදා: `BMICH Exhibition Hall A`), සත්‍යාපිත සමාලෝචන ගණන (Verified Reviews), සහ සාමාන්‍ය තරු අගය (`5.0 / 5`, `4.5 / 5`).
   - **"Submit Camp Review" Button**: කඳවුරක් පිළිබඳ අදහස් සහ තරු ලකුණු ඇතුළත් කිරීමේ Action එක සක්‍රීය කරයි.

---

## 3. Interactive Toast Notifications සහ Client-side Logic

LifeLine Connect පද්ධතියේ කිසිදු ක්‍රියාවකදී සාමාන්‍ය Browser Alert (`alert()`) භාවිතා නොවේ. ඒ වෙනුවට සම්පූර්ණයෙන්ම වෘත්තීය **Bootstrap 5 Toast Notification System** එකක් `public/assets/js/main.js` හරහා ක්‍රියාත්මක වේ.

### Toast Engine ක්‍රියාකාරීත්වය:
```javascript
window.showToast(type, title, message);
```
* `type`: `'success'` (කොළ පැහැති), `'danger'` (රතු පැහැති), `'warning'` (කහ පැහැති), `'info'` (නිල් පැහැති).
* `title`: පද්ධති කාණ්ඩය (උදා: `'Emergency Portal'`, `'Fulfillment Queue'`).
* `message`: පරිශීලකයාට පැහැදිලි සායනික පණිවිඩය.

### විශේෂ ලක්ෂණ:
1. තිරයේ ඉහළ දකුණු කෙළවරේ (Top-Right) අලංකාර සෙවනැලි සහිතව දිස්වේ.
2. තත්පර 4කට පසු ස්වයංක්‍රීයව මැකී යයි (Auto-dismiss).
3. ශබ්ද සහ අයිකන සහිත පිරිසිදු නිමාවකින් යුක්ත වන අතර, Developer Jargon හෝ Debugging කේත කිසිවක් සාමාන්‍ය පරිශීලකයාට නොපෙන්වයි.

---
**ලේඛනය සකස් කළේ**: LifeLine Connect UI/UX & Clinical Workflow Team  
**අවසාන යාවත්කාලීනය**: 2026-09-08

