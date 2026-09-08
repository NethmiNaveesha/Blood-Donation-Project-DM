-- =============================================================================
-- LifeLine Connect - Oracle PL/SQL Triggers
-- Business Logic, Automated Integrity & Event Handling
-- =============================================================================

-- -----------------------------------------------------------------------------
-- 1. TRIGGER: trg_validate_donation_eligibility
-- Ensures donor meets minimum weight (50kg) and 120-day interval between donations
-- -----------------------------------------------------------------------------
CREATE OR REPLACE TRIGGER trg_validate_donation_eligibility
BEFORE INSERT ON donation_history
FOR EACH ROW
DECLARE
    v_last_donation DATE;
    v_weight NUMBER(5,2);
    v_status VARCHAR2(25);
    v_days_since NUMBER;
BEGIN
    -- Fetch donor's current health status
    SELECT last_donation_date, weight_kg, eligibility_status
    INTO v_last_donation, v_weight, v_status
    FROM donors
    WHERE donor_id = :NEW.donor_id;

    -- Rule 1: Check permanent deferral
    IF v_status = 'PERMANENT_DEFERRED' THEN
        RAISE_APPLICATION_ERROR(-20001, 'Donation Rejected: Donor is permanently deferred due to previous medical findings.');
    END IF;

    -- Rule 2: Minimum weight 50kg
    IF v_weight < 50 THEN
        :NEW.is_successful := 'N';
        :NEW.deferral_reason := 'Underweight deferral (Weight is below 50kg threshold)';
        UPDATE donors SET eligibility_status = 'TEMPORARY_DEFERRED' WHERE donor_id = :NEW.donor_id;
        RETURN;
    END IF;

    -- Rule 3: Minimum 120-day (4 month) interval
    IF v_last_donation IS NOT NULL THEN
        v_days_since := TRUNC(:NEW.donation_date) - TRUNC(v_last_donation);
        IF v_days_since < 120 THEN
            :NEW.is_successful := 'N';
            :NEW.deferral_reason := 'Interval deferral: Only ' || v_days_since || ' days elapsed since last donation (Min 120 days required).';
            UPDATE donors SET eligibility_status = 'TEMPORARY_DEFERRED' WHERE donor_id = :NEW.donor_id;
            RETURN;
        END IF;
    END IF;

    -- If successful, update donor's last donation date & mark eligible
    IF :NEW.is_successful = 'Y' THEN
        UPDATE donors 
        SET last_donation_date = :NEW.donation_date,
            eligibility_status = 'ELIGIBLE'
        WHERE donor_id = :NEW.donor_id;
    END IF;
EXCEPTION
    WHEN NO_DATA_FOUND THEN
        RAISE_APPLICATION_ERROR(-20002, 'Invalid Donor ID provided for donation recording.');
END;
/

-- -----------------------------------------------------------------------------
-- 2. TRIGGER: trg_set_inventory_expiry
-- Automatically sets blood unit expiry date to Collection Date + 35 days
-- -----------------------------------------------------------------------------
CREATE OR REPLACE TRIGGER trg_set_inventory_expiry
BEFORE INSERT ON blood_inventory
FOR EACH ROW
BEGIN
    IF :NEW.expiry_date IS NULL THEN
        -- CPDA-1 Whole Blood standard storage lifespan is 35 days
        :NEW.expiry_date := :NEW.collection_date + 35;
    END IF;
    
    IF :NEW.status IS NULL THEN
        :NEW.status := 'AVAILABLE';
    END IF;
END;
/

-- -----------------------------------------------------------------------------
-- 3. TRIGGER: trg_update_request_fulfillment
-- Automatically synchronizes request fulfilled counts and marks units as ISSUED
-- -----------------------------------------------------------------------------
CREATE OR REPLACE TRIGGER trg_update_request_fulfillment
AFTER INSERT ON blood_distributions
FOR EACH ROW
DECLARE
    v_total_needed NUMBER;
    v_new_fulfilled NUMBER;
BEGIN
    -- 1. Mark the distributed unit as ISSUED in inventory
    UPDATE blood_inventory
    SET status = 'ISSUED'
    WHERE unit_id = :NEW.unit_id;

    -- 2. Increment fulfilled unit count for this hospital request
    UPDATE blood_requests
    SET units_fulfilled = units_fulfilled + 1
    WHERE request_id = :NEW.request_id
    RETURNING units_requested, units_fulfilled INTO v_total_needed, v_new_fulfilled;

    -- 3. Update status based on progress
    IF v_new_fulfilled >= v_total_needed THEN
        UPDATE blood_requests
        SET status = 'FULFILLED'
        WHERE request_id = :NEW.request_id;
    ELSE
        UPDATE blood_requests
        SET status = 'PARTIALLY_FULFILLED'
        WHERE request_id = :NEW.request_id;
    END IF;
EXCEPTION
    WHEN NO_DATA_FOUND THEN
        NULL;
END;
/

