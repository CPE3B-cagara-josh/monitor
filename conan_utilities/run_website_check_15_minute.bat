@echo off
REM Website Status Check - Every 15 minutes
REM This batch file runs the website status check and logs the results
REM PORTABLE: Auto-detects script location and navigates to parent conan folder

setlocal enabledelayedexpansion

REM Get the directory where this batch file is located
set UTILITIES_DIR=%~dp0

REM Navigate to parent conan directory
cd /d "%UTILITIES_DIR%..\conan"

REM Try common PHP paths (adjust these based on your installation)
set PHP_PATH=C:\xampp\php\php.exe
if not exist "%PHP_PATH%" set PHP_PATH=C:\xampp739\php\php.exe
if not exist "%PHP_PATH%" set PHP_PATH=C:\php\php.exe
if not exist "%PHP_PATH%" set PHP_PATH=php.exe

REM Script is in the parent conan directory
set SCRIPT_PATH=check_all_websites_db.php
set LOG_FILE=website_check_log.txt

REM Check if PHP executable exists
if not exist "%PHP_PATH%" (
    echo [%date% %time%] ERROR: PHP not found at %PHP_PATH% >> "%LOG_FILE%"
    exit /b 1
)

REM Check if script exists
if not exist "%SCRIPT_PATH%" (
    echo [%date% %time%] ERROR: Script not found at %SCRIPT_PATH% >> "%LOG_FILE%"
    exit /b 1
)

REM Run the PHP script and append output to log
echo. >> "%LOG_FILE%"
echo [%date% %time%] Starting website status check >> "%LOG_FILE%"
"%PHP_PATH%" "%SCRIPT_PATH%" >> "%LOG_FILE%" 2>&1
echo [%date% %time%] Status check completed >> "%LOG_FILE%"

exit /b 0
