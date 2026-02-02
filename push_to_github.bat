@echo off
REM Push TrueHRM to GitHub - run this from C:\xampp\htdocs\TrueHRM
cd /d "%~dp0"

echo Checking git...
git status 2>nul
if errorlevel 1 (
    echo Initializing git...
    git init
)

echo Adding all files (this may take a minute)...
git add .

echo Committing...
git commit -m "first commit"

echo Setting branch to master...
git branch -M master

echo Adding remote origin...
git remote remove origin 2>nul
git remote add origin https://github.com/CITiLIGHT-R-D/HRMS.git

echo Pushing to GitHub...
git push -u origin master

echo Done.
pause
