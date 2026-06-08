# Conan Dashboard - Transfer to Another Computer Checklist

**Last Updated:** June 3, 2026

This checklist ensures your Conan monitoring system transfers successfully to another computer with the scheduler working correctly.

---

## ✅ Pre-Transfer Preparation (On Current Computer)

### 1. Backup Current Database
- [ ] Export the current `util_ping_db` database:
  ```bash
  mysqldump -u root util_ping_db > backup_database.sql
  ```
- [ ] Save the backup file to a USB drive or cloud storage
- [ ] Verify the backup contains all tables: `tblwebsite_status`, `tblwebsite_status_latest`

### 2. Document Current Configuration
- [ ] Note your current MySQL credentials (if different from default):
  - Username: `________`
  - Password: `________`
  - Database name: `________`
- [ ] Note your PHP installation path:
  - PHP path: `________` (usually `C:\xampp\php\php.exe` or `C:\php\php.exe`)
- [ ] Note your websites in `sites.json` (backup this file)

### 3. Export Configuration Files
- [ ] Copy these files to USB/cloud:
  - `config.php` (database credentials)
  - `sites.json` (website list)
  - `backup_database.sql` (database backup)

---

## 📁 Transfer Steps

### 4. Copy Conan Files to New Computer
- [ ] Copy the entire conan folder to the new computer at desired location
  - Example: `C:\Users\[YourUsername]\Desktop\conan\`
  - **Note:** All scheduler scripts are now portable - they auto-detect the folder location

### 5. Verify Folder Structure
After copying, verify this structure exists on the new computer:
```
conan/
  ├── config.php
  ├── sites.json
  ├── setup_scheduler.ps1 (main setup script - RECOMMENDED)
  ├── create_scheduled_task.ps1
  ├── schedule_website_check.ps1
  ├── schedule_task_simple.ps1
  ├── run_website_check_hourly.bat (auto-detects paths)
  ├── RUN_AS_ADMIN.bat
  ├── database_setup.sql
  ├── check_all_websites_db.php
  ├── index_db.php
  ├── config.php
  └── [other PHP files and folders]
```
- [ ] All files copied successfully

---

## 🔧 Setup on New Computer

### 6. Install Required Software
- [ ] **PHP 7.4+** installed with MySQLi extension
  - Verify: Open PowerShell, run `php -v`
  - If not found, download from php.net or use XAMPP

- [ ] **MySQL/MariaDB** server running
  - Verify: `mysql -u root` (should connect without errors)
  - If not running on Windows: Services > MySQL80 > Start

- [ ] **Windows Task Scheduler** available (standard on all Windows)

### 7. Update Configuration Files
- [ ] Edit `config.php` if needed:
  ```php
  $servername = "localhost";
  $username = "root";
  $password = "";  // Update if different
  $dbname = "util_ping_db";
  ```
  - [ ] Verify MySQL credentials match new computer
  - [ ] Database name should stay as `util_ping_db`

- [ ] Update `sites.json` if needed with your website list

### 8. Create Database on New Computer
Choose ONE method:

**Method A: Using SQL file (Recommended)**
- [ ] Open MySQL command prompt or phpMyAdmin
- [ ] Run: `mysql -u root < database_setup.sql`
  OR paste `database_setup.sql` contents into phpMyAdmin SQL tab and execute
- [ ] Verify tables created: `USE util_ping_db; SHOW TABLES;`
- [ ] Should show: `tblwebsite_status`, `tblwebsite_status_latest`

**Method B: Restore from backup**
- [ ] Run: `mysql -u root util_ping_db < backup_database.sql`
- [ ] This restores your previous data

### 9. Configure PHP Path (if needed)
- [ ] Open `run_website_check_hourly.bat` in a text editor
- [ ] Verify the PHP path is correct:
  ```batch
  set PHP_PATH=C:\xampp\php\php.exe
  ```
  - If XAMPP installed in different location, update the path
  - Common locations:
    - `C:\xampp\php\php.exe` (default XAMPP)
    - `C:\xampp739\php\php.exe` (XAMPP 7.3.9)
    - `C:\php\php.exe` (standalone PHP)
    - `C:\laragon\bin\php\php-X.X.X\php.exe` (Laragon)

---

## ⏰ Setup Scheduler on New Computer

### 10. Create Scheduled Task (RECOMMENDED METHOD)

**Option 1: Using setup_scheduler.ps1 (EASIEST - Fully Portable)**
- [ ] Right-click on `setup_scheduler.ps1`
- [ ] Click "Run with PowerShell"
  - If prompted about execution policy, press `Y` then Enter
- [ ] Script will auto-detect your folder location
- [ ] Success message should appear

**Option 2: Using RUN_AS_ADMIN.bat**
- [ ] Double-click `RUN_AS_ADMIN.bat`
- [ ] Click "Yes" on UAC prompt
- [ ] PowerShell window opens and runs setup_scheduler.ps1
- [ ] Success message should appear

**Option 3: Manual with create_scheduled_task.ps1**
- [ ] Open PowerShell as Administrator
- [ ] Navigate to conan folder: `cd "C:\Users\...\Desktop\conan"`
- [ ] Run: `.\create_scheduled_task.ps1`
- [ ] Script auto-detects folder and creates task

### 11. Verify Scheduler Created Successfully
- [ ] Open **Task Scheduler** (search in Windows):
  - Look for task: `"Conan_Website_Status_Check"` or `"Website Status Check Hourly"`
  - Should show Status: "Enabled"
  - Should show Next Run Time (within next 15 minutes)

- [ ] Right-click task → Properties → Triggers:
  - Should show repetition every 15 minutes

- [ ] Check the Actions tab:
  - Program: Should be `run_website_check_hourly.bat` or `run_check_visible.bat`
  - Start in: Should be your conan folder path (auto-detected)

---

## 🧪 Test Everything Works

### 12. Manual Test Run
- [ ] Double-click `run_website_check_hourly.bat`
- [ ] A command window appears briefly (success!)
- [ ] Check `website_check_log.txt` was created and has entries:
  ```
  [6/3/2026 10:30:45 AM] Starting website status check
  [6/3/2026 10:30:47 AM] Status check completed
  ```

### 13. Test Database Connection
- [ ] Open browser to: `http://localhost:8000/index_db.php`
- [ ] Dashboard should load without errors
- [ ] If you see a connection error:
  - [ ] MySQL is not running - Start MySQL service
  - [ ] Credentials wrong - Update `config.php`
  - [ ] Database doesn't exist - Run `database_setup.sql`

### 14. Test Dashboard Display
- [ ] Website list appears
- [ ] Click "Check Now" button manually
- [ ] Status updates within a few seconds
- [ ] Refresh page - data persists in database

### 15. Wait for Automatic Run
- [ ] Leave scheduler running for 15+ minutes
- [ ] Check `website_check_log.txt` for new entries
- [ ] If new entries appear = **Scheduler is working!** ✅

---

## 🚨 Troubleshooting

### Scheduler Task Not Running
**Problem:** Task shows in Task Scheduler but never runs
- [ ] Check Windows Task Scheduler History:
  - Right-click task → View History
  - Look for error messages
- [ ] Verify paths exist:
  - Open `run_website_check_hourly.bat` in notepad
  - Check that `%SCRIPT_DIR%` path is correct
- [ ] Re-run setup script as Administrator
- [ ] Check file permissions on conan folder

### PHP Not Found Error
**Problem:** `log.txt` shows "PHP not found"
- [ ] Open `run_website_check_hourly.bat`
- [ ] Update `PHP_PATH` to correct location
- [ ] Verify PHP is installed: Open PowerShell, run `php -v`

### Database Connection Failed
**Problem:** Dashboard shows "Connection failed"
- [ ] Verify MySQL is running:
  - Open PowerShell: `mysql -u root`
  - Should connect (no error)
- [ ] Check `config.php` credentials match new computer
- [ ] Verify database exists: `mysql -u root -e "USE util_ping_db;"`

### Website Status Not Updating
**Problem:** Dashboard shows old data
- [ ] Run manual test: Double-click `run_website_check_hourly.bat`
- [ ] Check `website_check_log.txt` for errors
- [ ] Verify internet connection on new computer
- [ ] Wait 15+ minutes for next automatic run

---

## ✨ Final Checklist

- [ ] **Software installed:** PHP, MySQL, Windows available
- [ ] **Database created** and accessible
- [ ] **Scheduler task created** and enabled
- [ ] **Manual test passed** - website check runs successfully
- [ ] **Dashboard accessible** at `http://localhost:8000/index_db.php`
- [ ] **Automatic runs happening** - check log file after 15 minutes
- [ ] **All websites displaying** with correct status

---

## 📌 Important Notes

### Path Portability
✅ **These files are now portable** (auto-detect paths):
- `setup_scheduler.ps1` - Main setup script
- `create_scheduled_task.ps1` - Task creation
- `run_website_check_hourly.bat` - Website check (tries multiple PHP paths)
- `RUN_AS_ADMIN.bat` - Admin launcher

### Database Portability
⚠️ **Database is portable but needs re-setup:**
- Copy `database_setup.sql` to new computer
- Run it on new computer to create fresh tables
- OR restore from `backup_database.sql` to keep previous data

### Configuration Portability
✅ **These files are fully portable:**
- `config.php` - Works as-is if credentials are default
- `sites.json` - Works as-is with your website list
- All PHP dashboard files - No changes needed

### Credentials
⚠️ **If you changed default MySQL credentials:**
- Update `config.php` on new computer with same credentials
- OR update new computer's MySQL to use same credentials as old one

---

## 🎯 Quick Start for New Computer

1. Copy conan folder
2. Ensure MySQL is running
run this command to setup database_setup
(mysql -u root < database_setup.sql)
3. Run: `setup_scheduler.ps1` as Administrator
4. Test: Double-click `run_website_check_hourly.bat`
5. View: Open `http://localhost:8000/index_db.php`
6. Done! ✅

---

## 📞 Support

If something doesn't work:
1. Check the appropriate Troubleshooting section above
2. Run setup script again as Administrator
3. Check `website_check_log.txt` for error messages
4. Verify all software is installed and running
