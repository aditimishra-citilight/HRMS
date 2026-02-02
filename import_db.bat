@echo off
REM Import aatapaha_saashrm.sql into local MySQL (XAMPP)
REM Run this from the TrueHRM folder or double-click the .bat file

set MYSQL_BIN=C:\xampp\mysql\bin
set SQL_FILE=C:\Users\aditi\Downloads\aatapaha_saashrm.sql
set DB_NAME=aatapaha_saashrm

echo Creating database %DB_NAME% if not exists...
"%MYSQL_BIN%\mysql" -u root -e "CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

echo Importing %SQL_FILE% into %DB_NAME%...
"%MYSQL_BIN%\mysql" -u root %DB_NAME% < "%SQL_FILE%"

if %ERRORLEVEL% EQU 0 (
    echo.
    echo Import completed successfully.
    echo DB name in use: %DB_NAME%
    REM Write updated date to file so you can check "last import" anytime
    echo Last import: %date% %time% > "%~dp0database_last_import.txt"
    echo DB: %DB_NAME% >> "%~dp0database_last_import.txt"
    echo.
    echo Updated date saved to: database_last_import.txt
    type "%~dp0database_last_import.txt"
) else (
    echo.
    echo Import failed. Check that the SQL file exists and MySQL is running.
)
pause
