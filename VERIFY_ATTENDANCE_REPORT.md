# How to verify Attendance Total Summary Report data

## 1. Use debug mode in the report (quick check)

1. Open the report and add **`?debug=1`** to the URL, e.g.  
   `http://121.241.97.130:8058/attendancetotalSummaryReport?month=2026-02&debug=1`
2. Click Search.
3. A blue **"Data verification (backend sample)"** box appears with the **first employee’s** raw backend values:
   - **Total Working days (backend)** — from `number_of_working_days()`
   - **Month Days** — days in that month (e.g. 28 for Feb)
   - **Present / Absence / Leave** — counts from backend
   - **Rows (days)** — should equal month days (e.g. 28)
4. Compare these with the same employee’s row in the table. They should match.
5. When done, remove `?debug=1` from the URL.

---

## 2. Cross-check working days with the database

Expected working days for a month = **Month days − Weekly offs − Public holidays** (and any employee-specific week-off from `Sp_weeklyoff`).

**Example: February 2026**

- Month days = 28.
- Sundays in Feb 2026 = 4 (typically weekly off).
- So if only Sunday is off: **28 − 4 = 24** working days (before public holidays).
- Subtract public holidays from your `holiday_details` / `SP_getHoliday` for that month.

**On the server (MySQL), you can run:**

```sql
-- Company and month (adjust as needed)
SET @company_id = 1;
SET @start_date = '2026-02-01';
SET @end_date = '2026-02-28';

-- Public holidays in that range (same logic as SP_getHoliday)
SELECT * FROM holiday_details
WHERE (from_date BETWEEN @start_date AND @end_date OR to_date BETWEEN @start_date AND @end_date)
  AND (company_id = @company_id OR company_id IS NULL);

-- Weekly off (same as SP_getWeeklyHoliday)
SELECT * FROM weekly_holiday;
```

Then:

- Count Sundays (and other weekly off days) in Feb 2026.
- Subtract public holidays that fall in the month.
- Result should be close to **Total Working days** for that month in the report (small differences only if employee week-off or joining/relieving is applied).

---

## 3. Cross-check present/absence/leave with DB

For one employee and one month:

```sql
-- Replace with real employee_id and month
SET @employee_id = 11;
SET @start_date = '2026-02-01';
SET @end_date = '2026-02-28';

-- Attendance (view or table used by the app)
SELECT finger_print_id, date, COUNT(*) AS punches
FROM view_employee_in_out_data  -- or your actual table
WHERE date BETWEEN @start_date AND @end_date
  AND employee_id = @employee_id
GROUP BY finger_print_id, date;

-- Approved leave in that period
SELECT application_from_date, application_to_date, leave_type_name
FROM leave_application la
JOIN leave_type lt ON lt.leave_type_id = la.leave_type_id
WHERE employee_id = @employee_id
  AND status = 1
  AND application_from_date <= @end_date
  AND application_to_date >= @start_date;
```

- Count days with attendance → should match **Total Present**.
- Count days with approved leave in range → should match **Total Leaves**.
- Remaining days (after removing weekly off + holidays) = working days; working days − present − leave ≈ **Total Absence**.

---

## 4. Sanity checks

| Check | What to do |
|-------|------------|
| Working days ≈ 20–22 for a normal month | If you see 1 or 28 for a full month, the logic is wrong (we fixed the “1” bug). |
| Present + Absence + Leave ≤ Working days | Usually they should not exceed working days (unless overtime/extra logic). |
| Month Days = 28/29/30/31 | Matches calendar; “Rows (days)” in debug should match this. |

---

## 5. Turn off debug

- Do not use `?debug=1` in production.
- The debug box is only shown when `debug=1` is in the URL; no need to change code to “turn it off”.
