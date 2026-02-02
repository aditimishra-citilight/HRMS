# CORRECT Database Import Instructions

## ⚠️ IMPORTANT: You're Using Wrong Database!

You're trying to import into `aatapaha_saashrm` but you need `hrms`!

## Step-by-Step Correct Import:

### Step 1: Create the Correct Database
1. In phpMyAdmin, click **"New"** on the left sidebar
2. Database name: **`hrms`** (NOT aatapaha_saashrm!)
3. Collation: **`utf8mb4_unicode_ci`**
4. Click **"Create"**

### Step 2: Select the Correct Database
1. Click on **`hrms`** in the left sidebar to select it
2. You should see "Database: hrms" at the top

### Step 3: Import the CORRECT File
1. Click **"Import"** tab at the top
2. Click **"Choose File"** or **"Browse"**
3. Navigate to: **`C:\xampp\htdocs\TrueHRM\db\hrms.sql`**
4. **DO NOT** use "aatapaha_saashrm (1).sql" - that's the wrong file!

### Step 4: IMPORTANT Settings (To Prevent Hanging)
Before clicking "Go", set these:

✅ **Partial import**: CHECK THIS BOX (allows interruption)
✅ **Skip queries**: Leave at 0
✅ **SQL compatibility mode**: NONE
✅ **Character set**: utf-8 (should be auto-detected)

### Step 5: Click "Go" and WAIT
- Should take 1-5 minutes MAX
- If it takes longer than 10 minutes, something is wrong
- You can cancel and try the command line method instead

## Alternative: Use Command Line (FASTER & SAFER)

If phpMyAdmin keeps hanging, use this instead:

1. Open **Command Prompt** (not PowerShell)
2. Type:
```
cd C:\xampp\htdocs\TrueHRM
import_database_safe.bat
```

This is MUCH faster and won't hang!
