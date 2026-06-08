# Conan Dashboard - Database Mode Setup Instructions

This version of the Conan Dashboard fetches website status from the database instead of checking websites directly in real-time. This allows it to work on localhost without internet access.

## Overview

- **Database Storage**: Website status is stored in `tblwebsite_status` (history) and `tblwebsite_status_latest` (current status)
- **Hourly Updates**: A background task updates the database with current website status
- **Offline Access**: The dashboard displays cached data from the database, allowing offline use

## Setup Steps

### 1. Create Database Tables

Run the SQL setup script:

```bash
mysql -u root -p@tsdapp2023 util_ping_db < database_setup.sql
```

Or import manually via phpMyAdmin:
- Copy the contents of `database_setup.sql`
- Paste into phpMyAdmin's SQL tab
- Execute

### 2. Set Up Hourly Status Check (PORTABLE)

#### Option A: Windows Task Scheduler - Using setup_scheduler.ps1 (Recommended)

**This script is fully portable - it auto-detects your folder location!**

1. Right-click `setup_scheduler.ps1`
2. Select "Run with PowerShell"
3. Press `Y` if asked about execution policy
4. Done! Task "Conan_Website_Status_Check" is created and runs every 15 minutes

**Alternative (Command Line):**
```powershell
# Open PowerShell as Administrator in the conan folder
cd "Your\Path\To\conan"
.\setup_scheduler.ps1
```

#### Option B: Windows Task Scheduler - Using RUN_AS_ADMIN.bat

Simply double-click `RUN_AS_ADMIN.bat` and click "Yes" on the UAC prompt.

#### Option C: Manual Testing (No Scheduler)

Run the check script manually:
```bash
php check_all_websites_db.php
```

Or trigger via API:
```bash
php api_trigger_check.php
```

### 3. Start the Dashboard

Start the PHP development server:

```powershell
# Navigate to conan folder (wherever you copied it)
cd "Your\Path\To\conan"
php -S localhost:8000
```

Open in browser: `http://localhost:8000/index_db.php`

## Features

### Dashboard (`index_db.php`)

- **Status Overview**: Shows total websites, online count, offline count
- **Website Table**: Lists all websites with:
  - Website name
  - URL
  - Status (UP/DOWN)
  - HTTP status code
  - Response time
  - Last checked time

### Manual Status Check

Click the **"Check Now"** button on the dashboard to manually trigger an immediate status update without waiting for the hourly schedule.

### API Endpoints

- **`get_website_status_db.php`** - Returns JSON with latest website status
- **`api_trigger_check.php`** - Manually trigger a status check

## Files Overview

| File | Purpose |
|------|---------|
| `index_db.php` | Main dashboard displaying database status |
| `check_all_websites_db.php` | Script that checks all websites and updates database |
| `get_website_status_db.php` | API endpoint to fetch website status JSON |
| `api_trigger_check.php` | API endpoint to manually trigger status check |
| `setup_scheduler.ps1` | **Portable** PowerShell script to set up Windows Task Scheduler |
| `create_scheduled_task.ps1` | **Portable** alternative task creation script |
| `RUN_AS_ADMIN.bat` | **Portable** batch file to run setup as Administrator |
| `run_website_check_hourly.bat` | **Portable** batch file that runs the website check (auto-detects PHP path) |
| `database_setup.sql` | SQL script to create database tables |

## ✨ Portability

All scheduler setup files are **fully portable**:
- ✅ Auto-detect script location - no hardcoded paths
- ✅ Auto-detect PHP installation path
- ✅ Works when copied to any folder on any Windows computer
- ✅ Perfect for transfer between computers

**See [TRANSFER_CHECKLIST.md](TRANSFER_CHECKLIST.md) for complete transfer instructions.**

## Database Tables

### tblwebsite_status
- History of all website status checks
- Stores every check result with timestamp
- Used for trend analysis and history

### tblwebsite_status_latest
- Current status of each website
- Always contains the latest check result for each website
- Displayed on the dashboard

## Configuration

### Change Update Frequency

Edit `setup_scheduler.ps1` and change the RepetitionInterval:

```powershell
# From:
-RepetitionInterval (New-TimeSpan -Hours 1)

# To (for 30 minutes):
-RepetitionInterval (New-TimeSpan -Minutes 30)
```

### Add/Remove Websites

Edit `sites.json` and add or remove websites:

```json
{
  "websites": [
    {
      "name": "Your Website Name",
      "url": "https://example.com"
    }
  ]
}
```

### Customize Database Connection

Edit `config.php` if your database credentials differ:

```php
$servername = "localhost";
$username = "root";
$password = "@tsdapp2023";
$dbname = "util_ping_db";
```

## Troubleshooting

### Task Scheduler Not Running

Check if the task is enabled:
```powershell
Get-ScheduledTask -TaskName "Conan_Website_Status_Check" | Format-List
```

Force run the task:
```powershell
Start-ScheduledTask -TaskName "Conan_Website_Status_Check"
```

### Database Connection Error

- Verify MySQL is running
- Check credentials in `config.php`
- Ensure `util_ping_db` database exists

### Website Status Shows "DOWN" for All Sites

- Check website URLs in `sites.json` are correct
- Verify network connectivity
- Check PHP curl/stream functions are enabled

### Manual Check Not Working

Ensure the script has permission to execute:
```powershell
php check_all_websites_db.php
```

Should output status for each website checked.

## Monitor Task Execution

View task scheduler history:
```powershell
Get-ScheduledTaskInfo -TaskName "Conan_Website_Status_Check"
```

View event logs:
```powershell
Get-EventLog -LogName System | Where-Object {$_.Source -eq "TaskScheduler"}
```

## Offline Mode

Once the database is populated:
1. Website status data is stored locally
2. Dashboard works completely offline
3. No internet connection needed to view status
4. Status updates resume when task scheduler runs (with or without internet)

## Next Steps

1. Run `setup_scheduler.ps1` to set up hourly updates
2. Run `php check_all_websites_db.php` to perform first check
3. Open dashboard at `http://localhost:8000/index_db.php`
4. Click "Check Now" to manually verify status updates

---

**Note**: Status shown is from the last scheduled check (typically up to 1 hour old). For real-time checking, click "Check Now" on the dashboard.
