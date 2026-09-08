-- =============================================================================
-- LifeLine Connect - Oracle Sample Data Population
-- NIBM HDSE 26.1 - Data Management 2 Coursework
-- Realistic Sri Lankan Blood Bank Network Dataset
-- =============================================================================

-- 1. HOSPITALS
INSERT INTO hospitals (hospital_name, registration_no, city, district, contact_no, emergency_hotline, email)
VALUES ('National Hospital of Sri Lanka', 'HOSP-COL-001', 'Colombo', 'Colombo', '+94112691111', '+94112693510', 'bloodbank@nhsl.health.gov.lk');

INSERT INTO hospitals (hospital_name, registration_no, city, district, contact_no, emergency_hotline, email)
VALUES ('Teaching Hospital Karapitiya', 'HOSP-GAL-002', 'Galle', 'Galle', '+94912232250', '+94912234066', 'bloodbank@karapitiya.health.gov.lk');

INSERT INTO hospitals (hospital_name, registration_no, city, district, contact_no, emergency_hotline, email)
VALUES ('National Hospital Kandy', 'HOSP-KAN-003', 'Kandy', 'Kandy', '+94812222261', '+94812233337', 'bloodbank@kandy.health.gov.lk');

INSERT INTO hospitals (hospital_name, registration_no, city, district, contact_no, emergency_hotline, email)
VALUES ('Colombo South Teaching Hospital (Kalubowila)', 'HOSP-COL-004', 'Dehiwala', 'Colombo', '+94112763064', '+94112763261', 'bloodbank@kalubowila.health.gov.lk');

INSERT INTO hospitals (hospital_name, registration_no, city, district, contact_no, emergency_hotline, email)
VALUES ('Teaching Hospital Jaffna', 'HOSP-JAF-005', 'Jaffna', 'Jaffna', '+94212222261', '+94212223344', 'bloodbank@jaffna.health.gov.lk');

-- 2. VENUES
INSERT INTO venues (venue_name, address_line, city, district, capacity, contact_person, contact_phone)
VALUES ('BMICH Exhibition Hall A', 'Bauddhaloka Mawatha', 'Colombo 07', 'Colombo', 500, 'Mr. Sunil Perera', '+94771234567');

INSERT INTO venues (venue_name, address_line, city, district, capacity, contact_person, contact_phone)
VALUES ('Kandy City Centre Auditorium', 'Dalada Veediya', 'Kandy', 'Kandy', 350, 'Mrs. Anoma Alwis', '+94772345678');

INSERT INTO venues (venue_name, address_line, city, district, capacity, contact_person, contact_phone)
VALUES ('Galle Fort Community Hall', 'Church Street', 'Galle', 'Galle', 250, 'Mr. Ravi Mendis', '+94773456789');

INSERT INTO venues (venue_name, address_line, city, district, capacity, contact_person, contact_phone)
VALUES ('Kurunegala Town Hall', 'Maliyadeva Mawatha', 'Kurunegala', 'Kurunegala', 400, 'Mr. Nimal Bandara', '+94774567890');

-- 3. DONORS
INSERT INTO donors (first_name, last_name, nic_passport, gender, dob, blood_group, contact_no, email, city, weight_kg, last_donation_date, eligibility_status)
VALUES ('Kasun', 'Perera', '199512345678', 'MALE', TO_DATE('1995-04-12', 'YYYY-MM-DD'), 'O+', '+94711122334', 'kasun.perera@gmail.com', 'Colombo', 68.5, TO_DATE('2026-03-01', 'YYYY-MM-DD'), 'ELIGIBLE');

INSERT INTO donors (first_name, last_name, nic_passport, gender, dob, blood_group, contact_no, email, city, weight_kg, last_donation_date, eligibility_status)
VALUES ('Naveen', 'Fernando', '199823456789', 'MALE', TO_DATE('1998-08-22', 'YYYY-MM-DD'), 'A+', '+94712233445', 'naveen.f@yahoo.com', 'Kandy', 72.0, TO_DATE('2026-02-15', 'YYYY-MM-DD'), 'ELIGIBLE');

INSERT INTO donors (first_name, last_name, nic_passport, gender, dob, blood_group, contact_no, email, city, weight_kg, last_donation_date, eligibility_status)
VALUES ('Dilani', 'Jayasinghe', '200167890123', 'FEMALE', TO_DATE('2001-11-05', 'YYYY-MM-DD'), 'B+', '+94713344556', 'dilani.j@outlook.com', 'Galle', 54.0, TO_DATE('2026-04-10', 'YYYY-MM-DD'), 'ELIGIBLE');

INSERT INTO donors (first_name, last_name, nic_passport, gender, dob, blood_group, contact_no, email, city, weight_kg, last_donation_date, eligibility_status)
VALUES ('Chamara', 'Silva', '199234567890', 'MALE', TO_DATE('1992-01-30', 'YYYY-MM-DD'), 'O-', '+94714455667', 'chamara.silva@gmail.com', 'Colombo', 80.0, TO_DATE('2026-01-10', 'YYYY-MM-DD'), 'ELIGIBLE');

INSERT INTO donors (first_name, last_name, nic_passport, gender, dob, blood_group, contact_no, email, city, weight_kg, last_donation_date, eligibility_status)
VALUES ('Ishara', 'Gunasekara', '200278901234', 'FEMALE', TO_DATE('2002-06-18', 'YYYY-MM-DD'), 'AB+', '+94715566778', 'ishara.g@gmail.com', 'Kurunegala', 58.0, TO_DATE('2026-05-20', 'YYYY-MM-DD'), 'ELIGIBLE');

INSERT INTO donors (first_name, last_name, nic_passport, gender, dob, blood_group, contact_no, email, city, weight_kg, last_donation_date, eligibility_status)
VALUES ('Nuwan', 'Kumara', '199045678901', 'MALE', TO_DATE('1990-09-14', 'YYYY-MM-DD'), 'A-', '+94716677889', 'nuwan.k@gmail.com', 'Galle', 65.0, TO_DATE('2026-08-25', 'YYYY-MM-DD'), 'TEMPORARY_DEFERRED');

-- 4. CAMPS
INSERT INTO camps (camp_name, venue_id, organizer_name, camp_date, start_time, end_time, target_units, status)
VALUES ('Colombo Mega Blood Drive 2026', 1, 'Lions Club Colombo Central', TO_DATE('2026-08-15', 'YYYY-MM-DD'), '09:00 AM', '04:00 PM', 100, 'COMPLETED');

INSERT INTO camps (camp_name, venue_id, organizer_name, camp_date, start_time, end_time, target_units, status)
VALUES ('Kandy Poya Day Donation Campaign', 2, 'Rotary Club of Kandy', TO_DATE('2026-08-28', 'YYYY-MM-DD'), '08:30 AM', '03:30 PM', 80, 'COMPLETED');

INSERT INTO camps (camp_name, venue_id, organizer_name, camp_date, start_time, end_time, target_units, status)
VALUES ('Galle Southern Youth Blood Drive', 3, 'Galle Youth Federation', TO_DATE('2026-09-15', 'YYYY-MM-DD'), '09:00 AM', '05:00 PM', 75, 'SCHEDULED');

-- 5. STAFF & VOLUNTEERS
INSERT INTO staff_volunteers (full_name, member_type, nic_no, contact_no, email)
VALUES ('Dr. Nihal Senanayake', 'DOCTOR', '197511112222', '+94771112233', 'dr.nihal@nbts.gov.lk');

INSERT INTO staff_volunteers (full_name, member_type, nic_no, contact_no, email)
VALUES ('Sister Malini Wijesinghe', 'NURSE', '198222223333', '+94772223344', 'malini.w@nbts.gov.lk');

INSERT INTO staff_volunteers (full_name, member_type, nic_no, contact_no, email)
VALUES ('Sampath Liyanage', 'LAB_TECH', '198933334444', '+94773334455', 'sampath.l@nbts.gov.lk');

INSERT INTO staff_volunteers (full_name, member_type, nic_no, contact_no, email)
VALUES ('Chathura De Silva', 'VOLUNTEER', '199944445555', '+94774445566', 'chathura.vol@gmail.com');

-- 6. CAMP ASSIGNMENTS
INSERT INTO camp_assignments (camp_id, member_id, role_in_camp, assigned_hours) VALUES (1, 1, 'Supervising Medical Officer', 8.0);
INSERT INTO camp_assignments (camp_id, member_id, role_in_camp, assigned_hours) VALUES (1, 2, 'Lead Phlebotomist Nurse', 8.0);
INSERT INTO camp_assignments (camp_id, member_id, role_in_camp, assigned_hours) VALUES (1, 3, 'Screening & Cross-matching Tech', 8.0);
INSERT INTO camp_assignments (camp_id, member_id, role_in_camp, assigned_hours) VALUES (1, 4, 'Donor Registration Coordinator', 8.0);

-- 7. BLOOD INVENTORY
INSERT INTO blood_inventory (donor_id, camp_id, blood_group, collection_date, expiry_date, volume_ml, status, storage_location)
VALUES (1, 1, 'O+', SYSDATE - 10, SYSDATE + 25, 450, 'AVAILABLE', 'Main Fridge A - Shelf 1');

INSERT INTO blood_inventory (donor_id, camp_id, blood_group, collection_date, expiry_date, volume_ml, status, storage_location)
VALUES (2, 1, 'A+', SYSDATE - 15, SYSDATE + 20, 450, 'AVAILABLE', 'Main Fridge A - Shelf 2');

INSERT INTO blood_inventory (donor_id, camp_id, blood_group, collection_date, expiry_date, volume_ml, status, storage_location)
VALUES (3, 2, 'B+', SYSDATE - 5, SYSDATE + 30, 450, 'AVAILABLE', 'Main Fridge B - Shelf 1');

INSERT INTO blood_inventory (donor_id, camp_id, blood_group, collection_date, expiry_date, volume_ml, status, storage_location)
VALUES (4, 1, 'O-', SYSDATE - 32, SYSDATE + 3, 450, 'AVAILABLE', 'Urgent Issue Bay - Rack C'); -- Expiring in 3 days!

INSERT INTO blood_inventory (donor_id, camp_id, blood_group, collection_date, expiry_date, volume_ml, status, storage_location)
VALUES (5, 2, 'AB+', SYSDATE - 8, SYSDATE + 27, 450, 'AVAILABLE', 'Main Fridge B - Shelf 3');

-- 8. BLOOD REQUESTS
INSERT INTO blood_requests (hospital_id, blood_group_needed, units_requested, units_fulfilled, urgency_level, request_date, required_by_date, status)
VALUES (1, 'O-', 3, 0, 'CRITICAL_EMERGENCY', SYSDATE, SYSDATE + 1, 'PENDING');

INSERT INTO blood_requests (hospital_id, blood_group_needed, units_requested, units_fulfilled, urgency_level, request_date, required_by_date, status)
VALUES (2, 'A+', 5, 2, 'URGENT', SYSDATE - 1, SYSDATE + 2, 'PARTIALLY_FULFILLED');

INSERT INTO blood_requests (hospital_id, blood_group_needed, units_requested, units_fulfilled, urgency_level, request_date, required_by_date, status)
VALUES (3, 'B+', 4, 4, 'NORMAL', SYSDATE - 3, SYSDATE + 4, 'FULFILLED');

COMMIT;

