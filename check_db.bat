@echo off
REM Quick check: confirm we're using aatapaha_saashrm and see table count + last updated
set MYSQL_BIN=C:\xampp\mysql\bin
set DB_NAME=aatapaha_saashrm

echo Checking database: %DB_NAME%
echo.
"%MYSQL_BIN%\mysql" -u root -e "SELECT '%DB_NAME%' AS database_name; SELECT COUNT(*) AS total_tables FROM information_schema.tables WHERE table_schema='%DB_NAME%';"
echo.
echo If database_name is aatapaha_saashrm and total_tables is a number, you're on the right DB.
pause
