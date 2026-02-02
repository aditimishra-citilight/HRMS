# Import latest database and verify report

## 1. Backup current server database (important)

On the server (SSH), run:

```bash
# Replace with your actual DB user, password, and database name
mysqldump -u YOUR_DB_USER -p aatapaha_saashrm > /home/girish/backup_aatapaha_saashrm_$(date +%Y%m%d).sql
```

Keep this file safe. If anything goes wrong, you can restore from it.

---

## 2. Upload the latest SQL to the server

- **Local file:** `C:\Users\aditi\Downloads\aatapaha_saashrm.sql`
- **Upload to server** (e.g. via SFTP/FileZilla) to a path the server user can read, e.g.  
  `/home/girish/aatapaha_saashrm.sql`  
  or  
  `/tmp/aatapaha_saashrm.sql`

If the file is large, use SFTP; avoid pasting the SQL in the browser.

---

## 3. Import the SQL on the server

SSH into the server, then run:

```bash
# Replace YOUR_DB_USER, YOUR_DB_PASSWORD, aatapaha_saashrm with your actual values
mysql -u YOUR_DB_USER -p aatapaha_saashrm < /home/girish/aatapaha_saashrm.sql
```

Or if the app uses a different database name on the server, use that name instead of `aatapaha_saashrm`.

**If the file is very large** and you get timeouts:

```bash
# Increase timeout and run in background if needed
mysql -u YOUR_DB_USER -p aatapaha_saashrm -e "SET GLOBAL max_allowed_packet=1073741824;"
mysql -u YOUR_DB_USER -p aatapaha_saashrm < /home/girish/aatapaha_saashrm.sql
```

---

## 4. Point the app at the correct database

Ensure the app on the server (e.g. under `test_hrm`) uses the same database you imported into:

- Check `.env` or `config/database.php` in  
  `/srv/webapps/hrm/citilight/public_html/app/test_hrm/`  
  (or wherever the app root is).
- Set `DB_DATABASE=aatapaha_saashrm` (or the name you used in step 3).
- Clear config cache if you use it:  
  `php artisan config:clear`

---

## 5. Verify the report after import

1. **Use a past month** that has attendance in the new DB (e.g. last month or a month you know has punches).
2. Open:  
   `http://121.241.97.130:8058/attendancetotalSummaryReport?month=YYYY-MM`  
   Example: `...?month=2026-01` or `...?month=2025-12`.
3. Optional: add `&debug=1` to see the first employee’s raw backend counts:  
   `...?month=2026-01&debug=1`
4. Check:
   - **Total Working days** – different per employee (e.g. 20, 24) is correct.
   - **Total Present / Absence / Leave** – should differ by employee if that month has attendance and leave data in the DB.
   - Compare one employee’s Present/Absence/Leave with the same month in the DB (attendance + leave tables) to confirm.

---

## 6. Quick checklist

| Step | Action |
|------|--------|
| 1 | Backup current server DB with `mysqldump` |
| 2 | Upload `aatapaha_saashrm.sql` from `C:\Users\aditi\Downloads\` to server (e.g. `/home/girish/`) |
| 3 | Import: `mysql -u USER -p aatapaha_saashrm < /home/girish/aatapaha_saashrm.sql` |
| 4 | Ensure app `.env` / config uses the same DB name |
| 5 | Run report for a past month and verify Total Working days + Present/Absence/Leave |

After importing the latest DB and checking a past month, you can be sure the report is correct for that data.
