# Conan Website Monitoring - Quick Start Guide

## **Step-by-Step Setup (First Time Only)**

### **Step 1: Turn On Your PC and Log In**
- Wait for Windows to fully load
- Log in with your credentials
- Desktop is ready

### **Step 2: Open File Explorer**
- Press `Windows + E` on keyboard
- Navigate to: `C:\Users\Administrator\Desktop\conan_2026-may-15\conan\`

### **Step 3: Run the Setup**
- Find: `RUN_AS_ADMIN.bat`
- **Double-click it**
- A PowerShell window will open (might ask for permission)
- Click **"Yes"** if prompted about Administrator access
- Wait for it to complete (you'll see setup messages)

### **Step 4: Wait for Setup to Finish**
The script will:
- ✅ Create Windows Task Scheduler job
- ✅ Set up 15-minute automatic checks
- ✅ Create database tables
- ✅ Show "Setup Completed Successfully!"
- ✅ Close automatically

**That's it! Setup is complete!** 🎉

---

## **After Setup - Daily Usage**

### **Day 1 and Beyond:**
- ✅ Just turn on your PC and log in
- ✅ The checker **automatically runs every 15 minutes**
- ✅ No action needed - it runs in the background
- ✅ Results are saved to database

**You don't need to do anything after the first setup!**

---

## **How to Check if It's Working**

### **Option 1: Check Task Scheduler (Easiest)**
1. Press `Windows + R`
2. Type: `taskschd.msc` and press Enter
3. Look for: **"Conan_Website_Status_Check"**
4. Check:
   - **Status** = Ready (or Running)
   - **Last Run Time** = recently
   - **Next Run Time** = within 15 minutes

### **Option 2: Check the Database**
1. Open your database tool (MySQL, phpMyAdmin, etc.)
2. Go to: `util_ping_db` database
3. Check table: `tblwebsite_check_history`
4. If recent entries exist = **It's working!** ✅

### **Option 3: Check Log File**
1. Open File Explorer
2. Go to: `c:\Users\Administrator\Desktop\conan_2026-may-15\conan\`
3. Find: `website_check_log.txt`
4. If timestamps are recent = **It's working!** ✅

---

## **Manual Website Check (Optional)**

If you want to **check websites right now** (don't need to wait 15 minutes):

1. Open File Explorer
2. Go to: `c:\Users\Administrator\Desktop\conan_2026-may-15\conan\`
3. Find: `run_check_visible.bat`
4. **Double-click it**
5. A window will show progress
6. Wait for it to complete
7. Window closes automatically
8. Results saved to database

---

## **View the Dashboard**

To see your website monitoring dashboard:

### **Option 1: Using PHP Server (Recommended)**
1. Open PowerShell
2. Run:
   ```powershell
   cd "c:\Users\Administrator\Desktop\conan_2026-may-15\conan"
   php -S localhost:8000
   ```
3. Open browser to: `http://localhost:8000/index_db.php`
4. You'll see all website status, history, and charts

### **Option 2: Direct File**
1. Open File Explorer
2. Go to: `c:\Users\Administrator\Desktop\conan_2026-may-15\conan\`
3. Open: `index_db.php` with your browser

---

## **What Gets Saved**

Every 15 minutes, the system saves:

**Database 1: `util_ping_db` (Main)**
- `tblwebsite_status_latest` - Current status of all websites
- `tblwebsite_check_history` - Complete history of every check
- `tblwebsite_check_summary` - Statistics per website

**Database 2: `website_status_checks` (Audit Trail)**
- `website_status_log` - Detailed check results
- `website_status_summary` - Aggregated statistics
- `check_history` - When checks ran

---

## **Transferring to Another Computer**

1. Copy entire folder: `conan_2026-may-15/conan/` to new computer
2. On new computer, open File Explorer and go to the conan folder
3. **Double-click: `RUN_AS_ADMIN.bat`**
4. Done! Setup automatically runs with auto-detected paths ✅

---

## **Troubleshooting**

### **If checker doesn't run:**
1. Check Task Scheduler (see "How to Check if It's Working")
2. Verify PHP is installed and in PATH
3. Run `run_check_visible.bat` to test manually

### **If you see errors:**
1. Check: `website_check_log.txt` for error details
2. Verify database connection in: `config.php`
3. Ensure MySQL is running

### **To disable the automatic checker:**
1. Open Task Scheduler
2. Find: "Conan_Website_Status_Check"
3. Right-click > Disable

### **To enable it again:**
1. Right-click task > Enable

---

## **Files You Need to Know**

| File | Purpose | When |
|------|---------|------|
| `RUN_AS_ADMIN.bat` | Setup automatic checker | First time only |
| `run_check_visible.bat` | Manual check (shows window) | When you want to check now |
| `run_website_check_15_minute.bat` | Actual checker (called by scheduler) | Every 15 min (automatic) |
| `setup_scheduler.ps1` | Setup script (called by RUN_AS_ADMIN) | First time only |
| `check_all_websites_db.php` | Website checking logic | Every 15 min (automatic) |
| `index_db.php` | Dashboard/monitoring interface | Anytime you want to view |

---

## **Quick Reference**

```
FIRST TIME:
  1. Double-click: RUN_AS_ADMIN.bat
  2. Wait for setup to complete
  3. Done!

EVERY DAY:
  - Just turn on PC and log in
  - Checker runs automatically every 15 min
  - Nothing to do!

MANUAL CHECK:
  - Double-click: run_check_visible.bat

VIEW RESULTS:
  - Open browser to: localhost:8000/index_db.php
  - Or check database tables
```

---

**That's it! Your website monitoring system is now set up and running!** 🎉
