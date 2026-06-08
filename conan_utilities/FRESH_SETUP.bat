@echo off
REM Fresh Setup - Delete old task and run new setup
powershell -NoProfile -ExecutionPolicy Bypass -Command "Unregister-ScheduledTask -TaskName 'Conan_Website_Status_Check' -Confirm:`$false -ErrorAction SilentlyContinue; Write-Host 'Old task removed'"

REM Now run the setup
cd /d "%~dp0"
powershell -NoProfile -ExecutionPolicy Bypass -Command "& '.\setup_scheduler.ps1'"
pause
