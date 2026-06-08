# Conan Dashboard - Setup Complete ✓

## Folder Organization Summary

Your conan system has been reorganized into a clean structure:

```
C:\xampp\htdocs\prod\
├── conan/                          (Clean dashboard folder)
│   ├── index.html                 (Main dashboard - renamed from indoweee.html)
│   ├── index.php                  (PHP dashboard)
│   ├── index_db.php
│   ├── check_all_websites_db.php  (Core checker script)
│   ├── run_check_visible.bat
│   ├── config.php
│   ├── sites.json
│   ├── status.json
│   ├── adodb5/                    (Database library)
│   ├── assets/
│   ├── img/
│   ├── logs/
│   ├── mailer/
│   └── ...other dashboard files
│
└── conan_utilities/                (All utilities & setup scripts) - OUTSIDE conan/
    ├── RUN_AS_ADMIN.bat           ← START HERE
    ├── setup_scheduler.ps1
    ├── setup_db.php
    ├── setup_history_table.php
    ├── SETUP_INSTRUCTIONS.md
    ├── database_setup.sql
    ├── test_*.php
    ├── fix_*.php
    ├── recreate_*.php
    └── ...other utility files
```

## What Changed?

✅ Created `conan_utilities/` folder  
✅ Moved all setup & maintenance scripts to `conan_utilities/`  
✅ Deleted unnecessary HTML files (incog.html, indi.html, etc.)  
✅ Renamed `indoweee.html` to `index.html` (main dashboard)  
✅ Updated `setup_scheduler.ps1` paths to work from new location  
✅ Dashboard files remain clean in `conan/` folder  

## To Run on PC Startup

### **First Time Setup (One Time Only):**
1. Open File Explorer
2. Navigate to: `C:\xampp\htdocs\prod\conan_utilities` (NOT inside conan folder)
3. Right-click `RUN_AS_ADMIN.bat`
4. Click "Run as Administrator"
5. Click "Yes" when prompted for permission
6. Wait for the setup to complete

### **After Setup - Daily Usage:**
✅ **Nothing to do!** The scheduler automatically runs every 15 minutes in the background

### **Check if It's Working:**
- Open Task Scheduler: Press `Windows + R`, type `taskschd.msc` and press Enter
- Look for: **"Conan_Website_Status_Check"**
- Status should show: "Enabled"

## Access the Dashboard

After setup, open your browser and go to:
- **http://localhost/conan/index.html** (New dashboard interface)
- **http://localhost/conan/index.php** (Alternative PHP version)

## Troubleshooting

If something doesn't work:
1. Check logs in: `C:\xampp\htdocs\prod\conan\logs\`
2. Re-run the setup: `C:\xampp\htdocs\prod\conan_utilities\RUN_AS_ADMIN.bat`
3. Check Task Scheduler for task status
4. Review: `C:\xampp\htdocs\prod\conan_utilities\SETUP_INSTRUCTIONS.md`

---
**Setup Date:** June 3, 2026  
**System:** Clean, organized, and ready for production
