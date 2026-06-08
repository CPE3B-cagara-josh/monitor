# PowerShell Script to Setup Windows Task Scheduler for 15-minute website status check
# Run this script as Administrator
# This script is portable - it auto-detects the folder location

# Configuration
$TaskName = "Conan_Website_Status_Check"
$TaskDescription = "Check website status every 15 minutes and update database"
$PhpPath = "php.exe"  # Adjust if needed (e.g., "C:\xampp739\php\php.exe")

# Auto-detect script location (where this script is running from)
$ScriptDirectory = Split-Path -Parent $MyInvocation.MyCommand.Path
$ConanDirectory = Join-Path (Split-Path -Parent $ScriptDirectory) "conan"
$ScriptPath = Join-Path $ConanDirectory "check_all_websites_db.php"
$WorkingDirectory = $ConanDirectory
$SetupDbPath = Join-Path $ScriptDirectory "setup_db.php"
$BatchFile = Join-Path $ConanDirectory "run_check_visible.bat"

# Check if running as Administrator
if (-NOT ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)) {
    Write-Host "This script must be run as Administrator!" -ForegroundColor Red
    exit 1
}

# Display detected paths
Write-Host "======================================" -ForegroundColor Cyan
Write-Host "Conan System Setup" -ForegroundColor Green
Write-Host "======================================" -ForegroundColor Cyan
Write-Host "Script Directory: $ScriptDirectory" -ForegroundColor Gray
Write-Host "Check Script: $ScriptPath" -ForegroundColor Gray
Write-Host ""

# Check if required files exist
$filesExist = $true
if (-NOT (Test-Path $ScriptPath)) {
    Write-Host "ERROR: check_all_websites_db.php not found at $ScriptPath" -ForegroundColor Red
    $filesExist = $false
}
if (-NOT (Test-Path $SetupDbPath)) {
    Write-Host "ERROR: setup_db.php not found at $SetupDbPath" -ForegroundColor Red
    $filesExist = $false
}
if (-NOT (Test-Path $BatchFile)) {
    Write-Host "ERROR: run_check_visible.bat not found at $BatchFile" -ForegroundColor Red
    $filesExist = $false
}

if (-NOT $filesExist) {
    Write-Host "Please ensure you're running this script from the conan folder!" -ForegroundColor Red
    exit 1
}

# Setup Database (optional)
Write-Host "Setting up database tables..." -ForegroundColor Yellow
try {
    $output = & $PhpPath $SetupDbPath 2>&1
    Write-Host $output -ForegroundColor Green
} catch {
    Write-Host "Warning: Database setup encountered an issue. Check manually if needed." -ForegroundColor Yellow
}
Write-Host ""

# Setup History Tables
Write-Host "Setting up history tables..." -ForegroundColor Yellow
try {
    $HistorySetupPath = Join-Path $ScriptDirectory "setup_history_table.php"
    if (Test-Path $HistorySetupPath) {
        $output = & $PhpPath $HistorySetupPath 2>&1
        Write-Host $output -ForegroundColor Green
    } else {
        Write-Host "Note: setup_history_table.php not found (optional)" -ForegroundColor Gray
    }
} catch {
    Write-Host "Warning: History table setup encountered an issue. Check manually if needed." -ForegroundColor Yellow
}
Write-Host ""

# Create task trigger (every 15 minutes starting now)
$Trigger = New-ScheduledTaskTrigger -Once -At (Get-Date) -RepetitionInterval (New-TimeSpan -Minutes 15) -RepetitionDuration (New-TimeSpan -Days 365)

# Create task action
$Action = New-ScheduledTaskAction -Execute $BatchFile -WorkingDirectory $WorkingDirectory

# Create task settings (removed -RunOnlyIfNetworkAvailable for more reliable execution)
$Settings = New-ScheduledTaskSettingsSet -MultipleInstances IgnoreNew -StartWhenAvailable

# Check if task already exists
$TaskExists = Get-ScheduledTask -TaskName $TaskName -ErrorAction SilentlyContinue

if ($TaskExists) {
    Write-Host "Task '$TaskName' already exists. Updating..." -ForegroundColor Yellow
    Set-ScheduledTask -TaskName $TaskName -Action $Action -Trigger $Trigger -Settings $Settings
} else {
    Write-Host "Creating new task '$TaskName'..." -ForegroundColor Green
    Register-ScheduledTask -TaskName $TaskName -Description $TaskDescription -Action $Action -Trigger $Trigger -Settings $Settings -RunLevel Highest
}

# Enable the task
Enable-ScheduledTask -TaskName $TaskName

Write-Host "========================================" -ForegroundColor Green
Write-Host "Task Setup Completed Successfully!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host "Task Name: $TaskName" -ForegroundColor Cyan
Write-Host "Working Directory: $WorkingDirectory" -ForegroundColor Cyan
Write-Host "Batch File: $BatchFile" -ForegroundColor Cyan
Write-Host ""
Write-Host "The website status check will run every 15 minutes automatically." -ForegroundColor Green
Write-Host "A cmd window will POP UP each time showing the check running." -ForegroundColor Cyan
Write-Host ""
Write-Host "MANUAL TEST (optional):" -ForegroundColor Yellow
Write-Host "  Start-ScheduledTask -TaskName '$TaskName'" -ForegroundColor Gray
Write-Host ""
Write-Host "TROUBLESHOOTING COMMANDS:" -ForegroundColor Yellow
Write-Host "  Disable:  Disable-ScheduledTask -TaskName '$TaskName'" -ForegroundColor Gray
Write-Host "  Remove:   Unregister-ScheduledTask -TaskName '$TaskName' -Confirm:`$false" -ForegroundColor Gray
Write-Host "  Status:   Get-ScheduledTask -TaskName '$TaskName'" -ForegroundColor Gray
Write-Host ""
Write-Host "NEXT STEPS:" -ForegroundColor Cyan
Write-Host "  1. Open http://localhost/conan/index.html in your browser" -ForegroundColor Gray
Write-Host "  2. Click 'Check Status Now' to test the website checker" -ForegroundColor Gray
Write-Host "  3. Wait for auto-check to run every 15 minutes (or manually trigger above)" -ForegroundColor Gray
Write-Host "  4. Dashboard will automatically update with latest data" -ForegroundColor Gray

