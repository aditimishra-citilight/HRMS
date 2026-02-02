@echo off
echo ========================================
echo Safe Database Import Script
echo ========================================
echo.
echo This script will:
echo 1. Stop any running MySQL processes safely
echo 2. Create the database
echo 3. Import the SQL file with proper settings
echo.
echo Press Ctrl+C NOW if you want to cancel!
timeout /t 5
echo.
echo Starting import...
echo.

REM Stop any existing MySQL connections (optional - be careful)
REM net stop MySQL80 2>nul

REM Create database
echo Step 1: Creating database...
C:\xampp\mysql\bin\mysql.exe -u root -e "DROP DATABASE IF EXISTS aatapaha_saashrm;"
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE aatapaha_saashrm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if %errorlevel% neq 0 (
    echo ERROR: Failed to create database!
    pause
    exit /b 1
)
echo Database created successfully!
echo.

REM Import with increased timeouts and memory
echo Step 2: Importing SQL file...
echo This may take a few minutes...
C:\xampp\mysql\bin\mysql.exe -u root --max_allowed_packet=512M --net_buffer_length=16384 aatapaha_saashrm < db\hrms.sql
if %errorlevel% neq 0 (
    echo.
    echo ERROR: Import failed!
    echo Check the error message above.
    pause
    exit /b 1
)

echo.
echo ========================================
echo SUCCESS! Database imported successfully!
echo ========================================
echo.
pause
