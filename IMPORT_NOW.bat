@echo off
echo ========================================
echo FAST Database Import - No Timeout!
echo ========================================
echo.

echo Step 1: Creating database aatapaha_saashrm...
C:\xampp\mysql\bin\mysql.exe -u root -e "DROP DATABASE IF EXISTS aatapaha_saashrm;" 2>nul
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE aatapaha_saashrm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if %errorlevel% neq 0 (
    echo ERROR: Failed to create database! Make sure MySQL is running in XAMPP.
    pause
    exit /b 1
)
echo Database created successfully!
echo.

echo Step 2: Importing SQL file...
echo This should take 10-30 seconds...
C:\xampp\mysql\bin\mysql.exe -u root --max_allowed_packet=512M aatapaha_saashrm < db\hrms.sql

if %errorlevel% equ 0 (
    echo.
    echo ========================================
    echo SUCCESS! Database imported!
    echo ========================================
    echo.
    echo You can now access: http://localhost/TrueHRM
) else (
    echo.
    echo ERROR: Import failed. Check error above.
)

echo.
pause
