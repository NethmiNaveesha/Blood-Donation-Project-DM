-- =============================================================================
-- LifeLine Connect - 5 PL/SQL Business Analytical Reports
-- NIBM HDSE 26.1 - Data Management 2 Coursework
-- =============================================================================

SET SERVEROUTPUT ON SIZE 1000000;

-- -----------------------------------------------------------------------------
-- REPORT 1: Total Blood Units Collected by Blood Group Across Donation Camps
-- -----------------------------------------------------------------------------
CREATE OR REPLACE PROCEDURE prc_report_units_by_group_and_camp IS
    CURSOR c_report IS
        SELECT 
            NVL(c.camp_name, 'DIRECT HOSPITAL DONATION') AS camp_name,
            i.blood_group,
            COUNT(i.unit_id) AS total_units,
            SUM(i.volume_ml) AS total_volume_ml
        FROM blood_inventory i
        LEFT JOIN camps c ON i.camp_id = c.camp_id
        GROUP BY c.camp_name, i.blood_group
        ORDER BY c.camp_name, i.blood_group;

    v_prev_camp VARCHAR2(100) := '';
BEGIN
    DBMS_OUTPUT.PUT_LINE('================================================================================');
    DBMS_OUTPUT.PUT_LINE('BUSINESS REPORT 1: BLOOD UNITS COLLECTED BY GROUP ACROSS CAMPS');
    DBMS_OUTPUT.PUT_LINE('================================================================================');
    DBMS_OUTPUT.PUT_LINE(RPAD('CAMP NAME', 35) || ' | ' || RPAD('GROUP', 8) || ' | ' || RPAD('UNITS', 8) || ' | ' || 'VOLUME (ML)');
    DBMS_OUTPUT.PUT_LINE('--------------------------------------------------------------------------------');

    FOR rec IN c_report LOOP
        IF v_prev_camp != rec.camp_name AND v_prev_camp != '' THEN
            DBMS_OUTPUT.PUT_LINE('--------------------------------------------------------------------------------');
        END IF;

        DBMS_OUTPUT.PUT_LINE(
            RPAD(rec.camp_name, 35) || ' | ' ||
            RPAD(rec.blood_group, 8) || ' | ' ||
            RPAD(TO_CHAR(rec.total_units), 8) || ' | ' ||
            TO_CHAR(rec.total_volume_ml) || ' ml'
        );
        v_prev_camp := rec.camp_name;
    END LOOP;
    DBMS_OUTPUT.PUT_LINE('================================================================================');
END;
/

-- -----------------------------------------------------------------------------
-- REPORT 2: Blood Inventory Levels & Expiring Units Alert (Next 14 Days)
-- -----------------------------------------------------------------------------
CREATE OR REPLACE PROCEDURE prc_report_expiring_units (
    p_days_threshold IN NUMBER DEFAULT 14
) IS
    CURSOR c_expiring IS
        SELECT 
            unit_id,
            blood_group,
            collection_date,
            expiry_date,
            TRUNC(expiry_date) - TRUNC(SYSDATE) AS days_remaining,
            storage_location
        FROM blood_inventory
        WHERE status = 'AVAILABLE'
          AND expiry_date <= SYSDATE + p_days_threshold
        ORDER BY expiry_date ASC;

    v_count NUMBER := 0;
BEGIN
    DBMS_OUTPUT.PUT_LINE('================================================================================');
    DBMS_OUTPUT.PUT_LINE('BUSINESS REPORT 2: INVENTORY ALERT - EXPIRING UNITS WITHIN ' || p_days_threshold || ' DAYS');
    DBMS_OUTPUT.PUT_LINE('================================================================================');
    DBMS_OUTPUT.PUT_LINE(RPAD('UNIT ID', 10) || ' | ' || RPAD('GROUP', 8) || ' | ' || RPAD('COLLECTED', 12) || ' | ' || RPAD('EXPIRY', 12) || ' | ' || RPAD('DAYS LEFT', 10) || ' | ' || 'LOCATION');
    DBMS_OUTPUT.PUT_LINE('--------------------------------------------------------------------------------');

    FOR rec IN c_expiring LOOP
        v_count := v_count + 1;
        DBMS_OUTPUT.PUT_LINE(
            RPAD('#U' || rec.unit_id, 10) || ' | ' ||
            RPAD(rec.blood_group, 8) || ' | ' ||
            RPAD(TO_CHAR(rec.collection_date, 'YYYY-MM-DD'), 12) || ' | ' ||
            RPAD(TO_CHAR(rec.expiry_date, 'YYYY-MM-DD'), 12) || ' | ' ||
            RPAD(rec.days_remaining || ' days', 10) || ' | ' ||
            rec.storage_location
        );
    END LOOP;

    IF v_count = 0 THEN
        DBMS_OUTPUT.PUT_LINE('No units expiring within the specified ' || p_days_threshold || '-day window.');
    ELSE
        DBMS_OUTPUT.PUT_LINE('--------------------------------------------------------------------------------');
        DBMS_OUTPUT.PUT_LINE('CRITICAL ACTION: Total ' || v_count || ' unit(s) requiring priority dispatch.');
    END IF;
    DBMS_OUTPUT.PUT_LINE('================================================================================');
END;
/

-- -----------------------------------------------------------------------------
-- REPORT 3: Individual Donor Eligibility & Donation History Dossier
-- -----------------------------------------------------------------------------
CREATE OR REPLACE PROCEDURE prc_report_donor_history (
    p_donor_id IN NUMBER
) IS
    v_donor donors%ROWTYPE;
    v_total_donations NUMBER := 0;
    v_total_successful NUMBER := 0;

    CURSOR c_history IS
        SELECT 
            donation_id,
            donation_date,
            hemoglobin_level,
            blood_pressure,
            is_successful,
            deferral_reason
        FROM donation_history
        WHERE donor_id = p_donor_id
        ORDER BY donation_date DESC;
BEGIN
    SELECT * INTO v_donor FROM donors WHERE donor_id = p_donor_id;

    DBMS_OUTPUT.PUT_LINE('================================================================================');
    DBMS_OUTPUT.PUT_LINE('BUSINESS REPORT 3: DONOR HEALTH & ELIGIBILITY DOSSIER');
    DBMS_OUTPUT.PUT_LINE('================================================================================');
    DBMS_OUTPUT.PUT_LINE('Donor ID       : #D' || v_donor.donor_id || ' (' || v_donor.first_name || ' ' || v_donor.last_name || ')');
    DBMS_OUTPUT.PUT_LINE('NIC / Passport : ' || v_donor.nic_passport || ' | Blood Group: ' || v_donor.blood_group);
    DBMS_OUTPUT.PUT_LINE('Weight         : ' || v_donor.weight_kg || ' kg | Current Status: ' || v_donor.eligibility_status);
    DBMS_OUTPUT.PUT_LINE('Last Donation  : ' || NVL(TO_CHAR(v_donor.last_donation_date, 'YYYY-MM-DD'), 'Never'));
    DBMS_OUTPUT.PUT_LINE('System Decision: ' || fn_is_donor_eligible(p_donor_id));
    DBMS_OUTPUT.PUT_LINE('--------------------------------------------------------------------------------');
    DBMS_OUTPUT.PUT_LINE(RPAD('DONATION ID', 14) || ' | ' || RPAD('DATE', 12) || ' | ' || RPAD('HB (g/dL)', 10) || ' | ' || RPAD('BP', 10) || ' | ' || 'RESULT / DEFERRAL REASON');
    DBMS_OUTPUT.PUT_LINE('--------------------------------------------------------------------------------');

    FOR rec IN c_history LOOP
        v_total_donations := v_total_donations + 1;
        IF rec.is_successful = 'Y' THEN
            v_total_successful := v_total_successful + 1;
        END IF;

        DBMS_OUTPUT.PUT_LINE(
            RPAD('#DH' || rec.donation_id, 14) || ' | ' ||
            RPAD(TO_CHAR(rec.donation_date, 'YYYY-MM-DD'), 12) || ' | ' ||
            RPAD(NVL(TO_CHAR(rec.hemoglobin_level), 'N/A'), 10) || ' | ' ||
            RPAD(NVL(rec.blood_pressure, 'N/A'), 10) || ' | ' ||
            CASE WHEN rec.is_successful = 'Y' THEN 'SUCCESSFUL' ELSE 'DEFERRED: ' || rec.deferral_reason END
        );
    END LOOP;

    DBMS_OUTPUT.PUT_LINE('--------------------------------------------------------------------------------');
    DBMS_OUTPUT.PUT_LINE('Lifetime Donations: ' || v_total_successful || ' successful out of ' || v_total_donations || ' attempts.');
    DBMS_OUTPUT.PUT_LINE('================================================================================');
EXCEPTION
    WHEN NO_DATA_FOUND THEN
        DBMS_OUTPUT.PUT_LINE('Donor ID #' || p_donor_id || ' does not exist in the database.');
END;
/

-- -----------------------------------------------------------------------------
-- REPORT 4: Hospital Request Fulfillment & Demand-Supply Analysis
-- -----------------------------------------------------------------------------
CREATE OR REPLACE PROCEDURE prc_report_hospital_fulfillment IS
    CURSOR c_reqs IS
        SELECT 
            h.hospital_name,
            r.blood_group_needed,
            SUM(r.units_requested) AS total_demanded,
            SUM(r.units_fulfilled) AS total_supplied,
            ROUND((SUM(r.units_fulfilled) / NULLIF(SUM(r.units_requested), 0)) * 100, 1) AS fulfillment_pct
        FROM blood_requests r
        JOIN hospitals h ON r.hospital_id = h.hospital_id
        GROUP BY h.hospital_name, r.blood_group_needed
        ORDER BY h.hospital_name, r.blood_group_needed;
BEGIN
    DBMS_OUTPUT.PUT_LINE('================================================================================');
    DBMS_OUTPUT.PUT_LINE('BUSINESS REPORT 4: HOSPITAL DEMAND-SUPPLY & FULFILLMENT EFFICIENCY');
    DBMS_OUTPUT.PUT_LINE('================================================================================');
    DBMS_OUTPUT.PUT_LINE(RPAD('HOSPITAL', 32) || ' | ' || RPAD('GROUP', 6) || ' | ' || RPAD('DEMAND', 8) || ' | ' || RPAD('SUPPLIED', 9) || ' | ' || 'FULFILLMENT %');
    DBMS_OUTPUT.PUT_LINE('--------------------------------------------------------------------------------');

    FOR rec IN c_reqs LOOP
        DBMS_OUTPUT.PUT_LINE(
            RPAD(rec.hospital_name, 32) || ' | ' ||
            RPAD(rec.blood_group_needed, 6) || ' | ' ||
            RPAD(TO_CHAR(rec.total_demanded), 8) || ' | ' ||
            RPAD(TO_CHAR(rec.total_supplied), 9) || ' | ' ||
            TO_CHAR(NVL(rec.fulfillment_pct, 0)) || ' %'
        );
    END LOOP;
    DBMS_OUTPUT.PUT_LINE('================================================================================');
END;
/

-- -----------------------------------------------------------------------------
-- REPORT 5: Camp Performance & Target Achievement Evaluation
-- -----------------------------------------------------------------------------
CREATE OR REPLACE PROCEDURE prc_report_camp_performance IS
    CURSOR c_camps IS
        SELECT 
            c.camp_name,
            v.city,
            c.target_units,
            COUNT(i.unit_id) AS actual_collected,
            ROUND((COUNT(i.unit_id) / NULLIF(c.target_units, 0)) * 100, 1) AS achievement_rate
        FROM camps c
        JOIN venues v ON c.venue_id = v.venue_id
        LEFT JOIN blood_inventory i ON c.camp_id = i.camp_id
        GROUP BY c.camp_name, v.city, c.target_units
        ORDER BY c.camp_name;
BEGIN
    DBMS_OUTPUT.PUT_LINE('================================================================================');
    DBMS_OUTPUT.PUT_LINE('BUSINESS REPORT 5: CAMP PERFORMANCE VS TARGET UNITS');
    DBMS_OUTPUT.PUT_LINE('================================================================================');
    DBMS_OUTPUT.PUT_LINE(RPAD('CAMP NAME', 35) || ' | ' || RPAD('CITY', 12) || ' | ' || RPAD('TARGET', 8) || ' | ' || RPAD('ACTUAL', 8) || ' | ' || 'ACHIEVED %');
    DBMS_OUTPUT.PUT_LINE('--------------------------------------------------------------------------------');

    FOR rec IN c_camps LOOP
        DBMS_OUTPUT.PUT_LINE(
            RPAD(rec.camp_name, 35) || ' | ' ||
            RPAD(rec.city, 12) || ' | ' ||
            RPAD(TO_CHAR(rec.target_units), 8) || ' | ' ||
            RPAD(TO_CHAR(rec.actual_collected), 8) || ' | ' ||
            TO_CHAR(NVL(rec.achievement_rate, 0)) || ' %'
        );
    END LOOP;
    DBMS_OUTPUT.PUT_LINE('================================================================================');
END;
/

