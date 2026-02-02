@echo off
echo Importing database...
echo.
echo Make sure MySQL is running in XAMPP!
echo.
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS hrms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
C:\xampp\mysql\bin\mysql.exe -u root hrms < db\hrms.sql
echo.
echo Database import completed!
echo Press any key to exit...
pause > nul
