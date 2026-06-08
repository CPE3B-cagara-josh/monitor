# PowerShell Script to Setup History Tables
# This script is PORTABLE - it auto-detects the folder location
# Run this as Administrator

# Configuration
$PhpPath = "php.exe"  # Adjust if needed (e.g., "C:\xampp739\php\php.exe")

# Auto-detect script location (where this script is running from)
$ScriptDirectory = Split-Path -Parent $MyInvocation.MyCommand.Path
$SetupScript = Join-Path $ScriptDirectory "setup_history_table.php"

# Check if running as Administrator
if (-NOT ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)) {
    Write-Host "This script must be run as Administrator!" -ForegroundColor Red
    Write-Host "Right-click on this script and select 'Run with PowerShell'" -ForegroundColor Yellow
    exit 1
}

# Display detected paths
Write-Host "======================================" -ForegroundColor Cyan
Write-Host "Website Status History Table Setup" -ForegroundColor Green
Write-Host "======================================" -ForegroundColor Cyan
Write-Host "Script Directory: $ScriptDirectory" -ForegroundColor Gray
Write-Host ""

# Check if setup script exists
if (-NOT (Test-Path $SetupScript)) {
    Write-Host "ERROR: setup_history_table.php not found at $SetupScript" -ForegroundColor Red
    Write-Host "Please ensure you're running this script from the conan folder!" -ForegroundColor Red
    exit 1
}

Write-Host "Creating history tables in util_ping_db..." -ForegroundColor Yellow
Write-Host ""

# Run the setup script
try {
    $output = & $PhpPath $SetupScript 2>&1
    Write-Host $output -ForegroundColor Green
} catch {
    Write-Host "ERROR: Failed to run setup script" -ForegroundColor Red
    Write-Host $_.Exception.Message -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "✓ History Tables Setup Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Tables created in: util_ping_db" -ForegroundColor Cyan
Write-Host "  1. tblwebsite_check_history - Complete check history" -ForegroundColor Cyan
Write-Host "  2. tblwebsite_check_summary - Website statistics" -ForegroundColor Cyan
Write-Host ""
Write-Host "The checker will now save all website checks to these tables!" -ForegroundColor Green
Write-Host ""
