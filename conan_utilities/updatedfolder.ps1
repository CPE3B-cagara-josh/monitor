# ---------------------------------------------
# Backup Monitor Script (DAILY + WEEKLY LOGIC)
# WITH FILE SIZE VALIDATION
# ---------------------------------------------

# ===== CONFIGURATION =====
$NetworkPath = "\\172.24.27.84\mfm"
$Username = "AMAGSAYSAY\mtlgadministrator"
$Password = "9@dm1n1str@tor2014"

$JsonOutput = "C:\xampp\htdocs\prod\conan\backup_status.json"
$LogFile    = "C:\xampp\htdocs\prod\conan\backup_log.txt"

# ===== DEFINE DAILY & WEEKLY =====
$DailyFolders = @(
    "Database_Server_BKP\CSW_BKP\Diff_BKP",
	"Database_Server_BKP\PRICS_URC\PRICS_URC_DAILY",
    "sql\cdims",
    "sql\converter",
    "sql\lsc_inventory",
    "sql\tsd_inventory"
)

$WeeklyFolders = @(
    "Database_Server_BKP\CSW_BKP\Full_BKP",
    "Database_Server_BKP\Icebox",
    "Database_Server_BKP\SAPB1_BKP",
    "Database_Server_BKP\SOFTRAK_DB",
    "Database_Server_BKP\TLG_ROIP_BKP",
	"Database_Server_BKP\PRICS_URC\PRICS_URC_WEEKLY",
    "files\billing",
    "files\cdims",
    "files\converter",
    "files\lsc_inventory",
    "files\tsd_inventory"
)

# Combine full paths
$FoldersToCheck = ($DailyFolders + $WeeklyFolders) | ForEach-Object {
    Join-Path $NetworkPath $_
}

# ===== START LOG =====
"=====================================" | Out-File $LogFile -Append
"RUN: $(Get-Date)" | Out-File $LogFile -Append

try {

    cmdkey /add:172.24.27.84 /user:$Username /pass:$Password | Out-Null

    if (!(Test-Path $NetworkPath)) {
        throw "Cannot access network path"
    }

    $Today = Get-Date
    $DashboardData = @()

    foreach ($folderPath in $FoldersToCheck) {

        $relativePath = $folderPath.Replace("$NetworkPath\", "")

        # Determine type
        if ($DailyFolders -contains $relativePath) {
            $Type = "DAILY"
        } elseif ($WeeklyFolders -contains $relativePath) {
            $Type = "WEEKLY"
        } else {
            $Type = "UNKNOWN"
        }

        if (!(Test-Path $folderPath)) {
            $DashboardData += [PSCustomObject]@{
                FolderName = Split-Path $folderPath -Leaf
                FolderPath = $folderPath
                Type       = $Type
                LastUpdate = $null
                LatestFile = $null
                FileSizeMB = $null
                Status     = "INACCESSIBLE"
            }
            continue
        }

        $Files = Get-ChildItem -Path $folderPath -Recurse -File -ErrorAction SilentlyContinue

        if (!$Files) {
            $DashboardData += [PSCustomObject]@{
                FolderName = Split-Path $folderPath -Leaf
                FolderPath = $folderPath
                Type       = $Type
                LastUpdate = $null
                LatestFile = $null
                FileSizeMB = $null
                Status     = "STALE"
            }
            continue
        }

        # Extract date from filename
        $FilesWithDate = $Files | ForEach-Object {
            if ($_.Name -match '(\d{8})') {
                try {
                    [PSCustomObject]@{
                        File     = $_
                        FileName = $_.Name
                        Date     = [datetime]::ParseExact($matches[1], 'yyyyMMdd', $null)
                    }
                } catch {}
            }
        } | Where-Object { $_ }

       if (!$FilesWithDate) {

    # Fallback: use LastWriteTime
    $LatestFileObj = $Files | Sort-Object LastWriteTime -Descending | Select-Object -First 1

    if ($LatestFileObj) {
        $LastUpdate = $LatestFileObj.LastWriteTime
        $LatestFile = $LatestFileObj.Name
        $FileSizeMB = [math]::Round($LatestFileObj.Length / 1MB, 2)

        # File size check
        if ($LatestFileObj.Length -eq 0) {
            $Status = "FAILED"
        }
        else {
            $DaysOld = ($Today - $LastUpdate).TotalDays

            if ($Type -eq "DAILY") {
                if ($DaysOld -le 2) { $Status = "OK" } else { $Status = "STALE" }
            }
            elseif ($Type -eq "WEEKLY") {
                if ($DaysOld -le 7) { $Status = "OK" } else { $Status = "STALE" }
            }
            else {
                $Status = "UNKNOWN"
            }
        }
    }
    else {
        $Status = "EMPTY"
        $LastUpdate = $null
        $LatestFile = $null
        $FileSizeMB = $null
    }
}
        else {
            $LatestBackup = $FilesWithDate | Sort-Object Date -Descending | Select-Object -First 1

            $LastUpdate = $LatestBackup.Date
            $LatestFile = $LatestBackup.FileName
            $FileSizeMB = [math]::Round($LatestBackup.File.Length / 1MB, 2)

            # ===== FILE SIZE CHECK =====
            if ($LatestBackup.File.Length -eq 0) {
                $Status = "FAILED"
            }
            else {
                $DaysOld = ($Today - $LastUpdate).TotalDays

                if ($Type -eq "DAILY") {
                    if ($DaysOld -le 2) {
                        $Status = "OK"
                    } else {
                        $Status = "STALE"
                    }
                }
                elseif ($Type -eq "WEEKLY") {
                    if ($DaysOld -le 7) {
                        $Status = "OK"
                    } else {
                        $Status = "STALE"
                    }
                }
                else {
                    $Status = "UNKNOWN"
                }
            }
        }

        $DashboardData += [PSCustomObject]@{
            FolderName = Split-Path $folderPath -Leaf
            FolderPath = $folderPath
            Type       = $Type
            LastUpdate = if ($LastUpdate) { $LastUpdate.ToString("yyyy-MM-ddTHH:mm:ss") } else { $null }
            LatestFile = $LatestFile
            FileSizeMB = $FileSizeMB
            Status     = $Status
        }
    }

    # Export JSON
    $DashboardData | Sort-Object LastUpdate -Descending | ConvertTo-Json -Depth 3 | Out-File $JsonOutput -Encoding UTF8

    "SUCCESS: JSON generated" | Out-File $LogFile -Append

}
catch {
    "ERROR: $_" | Out-File $LogFile -Append
}

cmdkey /delete:172.24.27.84 | Out-Null

"END: $(Get-Date)" | Out-File $LogFile -Append