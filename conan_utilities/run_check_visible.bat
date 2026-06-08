@echo on
REM Visible wrapper for website status check
REM This batch file shows a cmd window and logs execution

setlocal enabledelayedexpansion

REM Get the directory where this script is located
cd /d "%~dp0"

REM Change to conan directory (parent/conan)
cd ..\conan

REM Get current time
for /f "tokens=2-4 delims=/ " %%a in ('date /t') do (set mydate=%%c-%%a-%%b)
for /f "tokens=1-2 delims=/:" %%a in ('time /t') do (set mytime=%%a:%%b)

REM Log file (in current conan directory)
set logfile=website_check_log.txt

REM Display header
cls
echo.
echo ========================================
echo CONAN - Website Status Check
echo ========================================
echo Time: %mydate% %mytime%
echo.

REM Check if PHP is available
where php.exe >nul 2>&1
if %errorLevel% neq 0 (
    echo ERROR: PHP not found in PATH
    echo.
    echo Please ensure PHP is installed and in PATH
    pause
    exit /b 1
)

REM Run the checker
echo Running website status check...
echo [%mydate% %mytime%] Checking websites... >> %logfile%

php.exe check_all_websites_db.php

if %errorLevel% equ 0 (
    echo.
    echo ✓ Website check completed successfully!
    echo [%mydate% %mytime%] Website check completed successfully >> %logfile%
) else (
    echo.
    echo ✗ Website check encountered an error
    echo [%mydate% %mytime%] Website check failed with error code %errorLevel% >> %logfile%
)

REM Now sync backup data to database
echo.
echo Running backup status sync...
echo [%mydate% %mytime%] Syncing backup status... >> %logfile%

php.exe sync_backup_simple.php

if %errorLevel% equ 0 (
    echo ✓ Backup sync completed successfully!
    echo [%mydate% %mytime%] Backup sync completed successfully >> %logfile%
) else (
    echo ✗ Backup sync encountered an error
    echo [%mydate% %mytime%] Backup sync failed with error code %errorLevel% >> %logfile%
)

echo.
echo Window will close in 10 seconds...
echo.
timeout /t 10 /nobreak

exit /b 0
