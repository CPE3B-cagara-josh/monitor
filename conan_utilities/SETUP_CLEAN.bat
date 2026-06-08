@echo off
REM Simple Setup - Direct Task Creation with Admin Elevation
cls

REM Check if running as Administrator
net session >nul 2>&1
if %errorLevel% neq 0 (
    echo ========================================
    echo ERROR: This script requires Administrator privileges!
    echo ========================================
    echo.
    echo Please right-click this file and select "Run as Administrator"
    echo.
    pause
    exit /b 1
)

echo ========================================
echo Conan Scheduler Setup (Clean Install)
echo ========================================
echo.

REM First, remove old task if it exists
echo Removing old task if exists...
powershell -NoProfile -ExecutionPolicy Bypass -Command "Unregister-ScheduledTask -TaskName 'Conan_Website_Status_Check' -Confirm:$false -ErrorAction SilentlyContinue"

echo Waiting 2 seconds...
timeout /t 2 /nobreak

REM Now create the new task
echo.
echo Creating new task...
powershell -NoProfile -ExecutionPolicy Bypass -Command ^
  "$trigger = New-ScheduledTaskTrigger -Once -At (Get-Date) -RepetitionInterval (New-TimeSpan -Minutes 15) -RepetitionDuration (New-TimeSpan -Days 365); " ^
  "$action = New-ScheduledTaskAction -Execute 'C:\xampp\htdocs\prod\conan\run_check_visible.bat' -WorkingDirectory 'C:\xampp\htdocs\prod\conan'; " ^
  "$settings = New-ScheduledTaskSettingsSet -MultipleInstances IgnoreNew -StartWhenAvailable; " ^
  "Register-ScheduledTask -TaskName 'Conan_Website_Status_Check' -Description 'Check website status every 15 minutes' -Action $action -Trigger $trigger -Settings $settings -RunLevel Highest; " ^
  "Write-Host 'Task created successfully!' -ForegroundColor Green"

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo The scheduler will check websites every 15 minutes.
echo Next run: Check Task Scheduler
echo.
pause
