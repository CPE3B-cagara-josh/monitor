# Scheduler Fix Summary - Website Status Check Every 15 Minutes

## PROBLEMS IDENTIFIED

### 1. **Wrong File Path in Batch File** ❌
**File:** `run_website_check_15_minute.bat`
- **Issue:** Looking for `check_all_websites_db.php` in `conan_utilities/` directory
- **Reality:** The PHP script is in the parent `conan/` directory
- **Error in logs:** "ERROR: Script not found at C:\xampp\htdocs\prod\conan_utilities\check_all_websites_db.php"
- **FIXED:** ✓ Updated batch file to navigate to parent `conan/` directory first

### 2. **Scheduled Task Duration Limit** ❌
**File:** Task Scheduler configuration
- **Issue:** Task was set to repeat for only 365 days from creation
- **Problem:** After 365 days, the task stops repeating completely
- **Status:** Will expire around June 2027
- **FIXED:** ✓ Remove duration limit (task will repeat indefinitely)

### 3. **Wrong Batch File in Scheduler** ❌
**File:** `setup_scheduler.ps1`
- **Issue:** Was pointing to `run_check_visible.bat` (shows visible window) instead of `run_website_check_15_minute.bat`
- **FIXED:** ✓ Updated to use the correct batch file

## FILES MODIFIED

1. **`run_website_check_15_minute.bat`** ✓
   - Fixed to navigate to `..\..\conan` directory
   - Now correctly finds `check_all_websites_db.php`
   
2. **`setup_scheduler.ps1`** ✓
   - Updated to reference correct batch file path
   - Improved trigger configuration

3. **`setup_scheduler_fixed.ps1`** ✓ (New file)
   - Complete rewrite with indefinite repetition
   - Removes old task and creates fresh one
   - Better error handling and logging

## HOW TO COMPLETE THE FIX

### Option 1: Run the Admin Batch File (Easiest)
1. Open Command Prompt as Administrator (right-click → Run as administrator)
2. Run: `c:\xampp\htdocs\prod\conan_utilities\CREATE_TASK_AS_ADMIN.bat`
3. The task will be created and you'll see confirmation message

### Option 2: Run PowerShell Script Directly
1. Open PowerShell as Administrator
2. Run: `Set-ExecutionPolicy -ExecutionPolicy Bypass -Scope Process`
3. Run: `c:\xampp\htdocs\prod\conan_utilities\setup_scheduler_fixed.ps1`

### Option 3: Manual Task Scheduler Creation
1. Open Windows Task Scheduler (Win+R, type `taskschd.msc`)
2. Create Basic Task named "Conan_Website_Status_Check"
3. Set trigger: Repeat every 15 minutes indefinitely
4. Set action: Execute `c:\xampp\htdocs\prod\conan_utilities\run_website_check_15_minute.bat`
5. Set to run with highest privileges

## VERIFICATION

After running the fix, verify with this PowerShell command:
```powershell
Get-ScheduledTask -TaskName "Conan_Website_Status_Check" | Get-ScheduledTaskInfo
```

You should see:
- **LastRunTime:** Recent timestamp
- **NextRunTime:** ~15 minutes from last run
- **LastTaskResult:** 0 (success)

Check the log file for activity:
```
c:\xampp\htdocs\prod\conan\website_check_log.txt
```

You should see recent entries showing website checks running every 15 minutes.

## WHAT HAPPENS NOW

1. ✓ Task runs the batch file every 15 minutes (no expiration)
2. ✓ Batch file navigates to correct directory
3. ✓ PHP script finds sites.json and checks all websites
4. ✓ Database is updated with status
5. ✓ CMD window displays briefly (visual confirmation)
6. ✓ Results logged to website_check_log.txt

## NEXT STEPS

1. **Run the fix** using Option 1 or 2 above
2. **Wait 15 minutes** to see the next execution
3. **Check the log file** to confirm it's running
4. **Verify the database** is being updated with fresh data
