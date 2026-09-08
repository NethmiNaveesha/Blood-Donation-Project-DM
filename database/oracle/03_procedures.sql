-- =============================================================================
-- LifeLine Connect - Oracle PL/SQL Stored Procedures & Functions
-- Modular Business Logic, Cursor Processing & Advanced Exception Handling
-- =============================================================================

-- -----------------------------------------------------------------------------
-- 1. FUNCTION: fn_is_donor_eligible
-- Checks donor eligibility criteria and returns decision status string
-- -----------------------------------------------------------------------------
CREATE OR REPLACE FUNCTION fn_is_donor_eligible(p_donor_id IN NUMBER)
RETURN VARCHAR2
IS
    v_last_donation DATE;
    v_weight NUMBER(5,2);
    v_status VARCHAR2(25);
    v_days NUMBER;
BEGIN
    SELECT last_donation_date, weight_kg, eligibility_status
    INTO v_last_donation, v_weight, v_status
    FROM donors
    WHERE donor_id = p_donor_id;

    IF v_status = 'PERMANENT_DEFERRED' THEN
        RETURN 'NOT_ELIGIBLE: Permanently deferred for clinical safety.';
    END IF;

    IF v_weight < 50.0 THEN
        RETURN 'NOT_ELIGIBLE: Body weight below 50.0 kg.';
    END IF;

    IF v_last_donation IS NOT NULL THEN
        v_days := TRUNC(SYSDATE) - TRUNC(v_last_donation);
        IF v_days < 120 THEN
            RETURN 'NOT_ELIGIBLE: Only ' || v_days || ' days since last donation. Minimum 120 days required.';
        END IF;
    END IF;

    RETURN 'ELIGIBLE';
EXCEPTION
    WHEN NO_DATA_FOUND THEN
        RETURN 'ERROR: Donor ID not found.';
    WHEN OTHERS THEN
        RETURN 'ERROR: ' || SQLERRM;
END fn_is_donor_eligible;
/

-- -----------------------------------------------------------------------------
-- 2. FUNCTION: fn_get_available_units
-- Returns active, non-expired unit stock count for a specific blood group
-- -----------------------------------------------------------------------------
CREATE OR REPLACE FUNCTION fn_get_available_units(p_blood_group IN VARCHAR2)
RETURN NUMBER
IS
    v_count NUMBER := 0;
BEGIN
    SELECT COUNT(*)
    INTO v_count
    FROM blood_inventory
    WHERE blood_group = p_blood_group
      AND status = 'AVAILABLE'
      AND expiry_date > SYSDATE;

    RETURN v_count;
EXCEPTION
    WHEN OTHERS THEN
        RETURN 0;
END fn_get_available_units;
/

-- -----------------------------------------------------------------------------
-- 3. PROCEDURE: sp_register_blood_donation
-- Transaction-safe registration of donor intake & inventory unit logging
-- -----------------------------------------------------------------------------
CREATE OR REPLACE PROCEDURE sp_register_blood_donation (
    p_donor_id        IN  NUMBER,
    p_camp_id         IN  NUMBER,
    p_hemoglobin      IN  NUMBER,
    p_blood_pressure  IN  VARCHAR2,
    p_pulse           IN  NUMBER,
    o_unit_id         OUT NUMBER,
    o_status          OUT VARCHAR2,
    o_message         OUT VARCHAR2
)
IS
    v_blood_group   VARCHAR2(5);
    v_eligibility   VARCHAR2(200);
    ex_ineligible   EXCEPTION;
BEGIN
    -- 1. Check eligibility
    v_eligibility := fn_is_donor_eligible(p_donor_id);
    IF v_eligibility != 'ELIGIBLE' THEN
        RAISE ex_ineligible;
    END IF;

    -- 2. Fetch donor's blood group
    SELECT blood_group INTO v_blood_group
    FROM donors
    WHERE donor_id = p_donor_id;

    -- 3. Log health record in donation_history (Triggers validation & donor timestamp)
    INSERT INTO donation_history (
        donor_id, camp_id, donation_date, hemoglobin_level, blood_pressure, pulse_rate, is_successful
    ) VALUES (
        p_donor_id, p_camp_id, SYSDATE, p_hemoglobin, p_blood_pressure, p_pulse, 'Y'
    );

    -- 4. Create new unit in blood_inventory
    INSERT INTO blood_inventory (
        donor_id, camp_id, blood_group, collection_date, expiry_date, volume_ml, status
    ) VALUES (
        p_donor_id, p_camp_id, v_blood_group, SYSDATE, SYSDATE + 35, 450, 'AVAILABLE'
    ) RETURNING unit_id INTO o_unit_id;

    COMMIT;
    o_status  := 'SUCCESS';
    o_message := 'Donation logged successfully. Blood Unit #' || o_unit_id || ' (' || v_blood_group || ') added to inventory.';

EXCEPTION
    WHEN ex_ineligible THEN
        ROLLBACK;
        o_unit_id := NULL;
        o_status  := 'DEFERRED';
        o_message := v_eligibility;

    WHEN NO_DATA_FOUND THEN
        ROLLBACK;
        o_unit_id := NULL;
        o_status  := 'FAILED';
        o_message := 'Invalid Donor ID specified.';

    WHEN OTHERS THEN
        ROLLBACK;
        o_unit_id := NULL;
        o_status  := 'ERROR';
        o_message := 'PL/SQL Error: ' || SQLERRM;
END sp_register_blood_donation;
/

-- -----------------------------------------------------------------------------
-- 4. PROCEDURE: sp_fulfill_hospital_request
-- FIFO (First-Expiring-First-Out) automated unit allocation and distribution
-- -----------------------------------------------------------------------------
CREATE OR REPLACE PROCEDURE sp_fulfill_hospital_request (
    p_request_id       IN  NUMBER,
    p_dispatched_by    IN  VARCHAR2,
    o_units_allocated  OUT NUMBER,
    o_status           OUT VARCHAR2,
    o_message          OUT VARCHAR2
)
IS
    v_needed_group    VARCHAR2(5);
    v_units_needed    NUMBER;
    v_units_fulfilled NUMBER;
    v_balance_needed  NUMBER;
    v_allocated_count NUMBER := 0;

    -- Cursor to select earliest expiring available units (FIFO principle)
    CURSOR c_available_units(cp_group VARCHAR2, cp_limit NUMBER) IS
        SELECT unit_id, expiry_date
        FROM blood_inventory
        WHERE blood_group = cp_group
          AND status = 'AVAILABLE'
          AND expiry_date > SYSDATE
        ORDER BY expiry_date ASC;

    ex_already_fulfilled EXCEPTION;
    ex_zero_stock        EXCEPTION;
BEGIN
    -- 1. Fetch request requirements
    SELECT blood_group_needed, units_requested, units_fulfilled
    INTO v_needed_group, v_units_needed, v_units_fulfilled
    FROM blood_requests
    WHERE request_id = p_request_id;

    v_balance_needed := v_units_needed - v_units_fulfilled;

    IF v_balance_needed <= 0 THEN
        RAISE ex_already_fulfilled;
    END IF;

    -- 2. Allocate units using cursor
    FOR r_unit IN c_available_units(v_needed_group, v_balance_needed) LOOP
        EXIT WHEN v_allocated_count >= v_balance_needed;

        INSERT INTO blood_distributions (
            request_id, unit_id, dispatch_date, transport_temp_c, dispatched_by, remarks
        ) VALUES (
            p_request_id, r_unit.unit_id, SYSDATE, 4.0, p_dispatched_by, 'Allocated via FIFO automated distribution'
        );

        v_allocated_count := v_allocated_count + 1;
    END LOOP;

    IF v_allocated_count = 0 THEN
        RAISE ex_zero_stock;
    END IF;

    COMMIT;
    o_units_allocated := v_allocated_count;
    o_status := 'SUCCESS';
    o_message := v_allocated_count || ' unit(s) of ' || v_needed_group || ' successfully allocated and dispatched.';

EXCEPTION
    WHEN ex_already_fulfilled THEN
        ROLLBACK;
        o_units_allocated := 0;
        o_status := 'WARNING';
        o_message := 'Request #' || p_request_id || ' is already fully satisfied.';

    WHEN ex_zero_stock THEN
        ROLLBACK;
        o_units_allocated := 0;
        o_status := 'FAILED';
        o_message := 'Insufficient stock for blood group ' || v_needed_group || '. Trigger MongoDB Emergency Broadcast.';

    WHEN NO_DATA_FOUND THEN
        ROLLBACK;
        o_units_allocated := 0;
        o_status := 'ERROR';
        o_message := 'Request ID #' || p_request_id || ' not found.';

    WHEN OTHERS THEN
        ROLLBACK;
        o_units_allocated := 0;
        o_status := 'ERROR';
        o_message := 'PL/SQL Error: ' || SQLERRM;
END sp_fulfill_hospital_request;
/

