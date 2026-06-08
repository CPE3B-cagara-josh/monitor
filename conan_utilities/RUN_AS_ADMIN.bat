@echo off
REM Run PowerShell script as Administrator
REM PORTABLE: Uses current directory

REM Get the directory where this batch file is located
set CONAN_DIR=%~dp0

powershell -NoProfile -ExecutionPolicy Bypass -Command "Start-Process powershell -ArgumentList '-NoExit', '-ExecutionPolicy', 'Bypass', '-Command', 'cd \"%CONAN_DIR%\"; .\setup_scheduler.ps1' -Verb RunAs"
pause
