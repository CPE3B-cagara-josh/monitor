# diskspace.ps1
# PowerShell script to collect local, remote, and network disk usage and generate JSON

# ========================
# SETTINGS
# ========================
$OutputFileFull = "C:\xampp\htdocs\prod\conan\diskspace.json"
$OutputFilePie  = "C:\xampp\htdocs\prod\conan\diskspace_pie.json"
$LogFile        = "C:\xampp\htdocs\prod\conan\diskspace.log"

# Remote servers with local disks
$RemoteLocalDisks = @(
    @{ Computer="172.16.30.231"; Drives=@("C:") },
    @{ Computer="172.16.30.194"; Drives=@("C:","E:") },
	@{ Computer="172.16.28.209"; Drives=@("E:") },
	@{ Computer="172.16.28.189"; Drives=@("C:","E:") },
	@{ Computer="172.16.28.189"; Drives=@("C:","E:") },
	@{ Computer="172.16.30.147"; Drives=@("E:") },
	@{ Computer="172.16.30.183"; Drives=@("C:","E:") }
	
)

# Network shares
$NetworkShares = @(
    @{ Path="\\172.24.27.84\mfm"; Letter="X" },
    @{ Path="\\172.24.27.49\logs"; Letter="Y" }
)

# Local disks
$LocalDisks = @(
    "C:"
)

# Credential for remote servers
$Username = "mtlgadministrator"
$Password = "9@dm1n1str@tor2014"
$SecurePass = ConvertTo-SecureString $Password -AsPlainText -Force
$Cred = New-Object System.Management.Automation.PSCredential ($Username, $SecurePass)

# Result arrays
$ResultsFull = @()
$ResultsPie  = @()

# ========================
# LOG FUNCTION
# ========================
function Write-Log {
    param([string]$Message)
    $TimeStamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
    $LogMessage = "$TimeStamp `t $Message"
    Add-Content -Path $LogFile -Value $LogMessage
    Write-Host $LogMessage
}

# ========================
# FUNCTION TO GET DISK INFO
# ========================
function Get-DiskInfo {
    param(
        [string]$Path,
        [string]$Type
    )

    try {
        if ($Type -eq "Local") {
            $drive = Get-PSDrive -Name $Path.TrimEnd(":") -ErrorAction Stop
            $total = [math]::Round($drive.Used/1GB + $drive.Free/1GB,2)
            $used = [math]::Round($drive.Used/1GB,2)
            $free = [math]::Round($drive.Free/1GB,2)
            $usedPerc = [math]::Round(($used/$total)*100,2)
            $status = "OK"
        } elseif ($Type -eq "Remote") {
            $comp, $driveLetter = $Path.Split("\\")[0], $Path.Split("\\")[1]
            $session = New-CimSession -ComputerName $comp -Credential $Cred -ErrorAction Stop
            $vol = Get-CimInstance Win32_LogicalDisk -CimSession $session -Filter "DeviceID='$driveLetter'" -ErrorAction Stop
            $total = [math]::Round($vol.Size/1GB,2)
            $free = [math]::Round($vol.FreeSpace/1GB,2)
            $used = [math]::Round($total - $free,2)
            $usedPerc = [math]::Round(($used/$total)*100,2)
            $status = "OK"
            Remove-CimSession $session
        } elseif ($Type -eq "Network") {
            # For network drives already mapped
            $driveLetter = $Path
            $net = Get-PSDrive -Name $driveLetter -ErrorAction Stop
            $total = [math]::Round($net.Used/1GB + $net.Free/1GB,2)
            $used = [math]::Round($net.Used/1GB,2)
            $free = [math]::Round($net.Free/1GB,2)
            $usedPerc = [math]::Round(($used/$total)*100,2)
            $status = "OK"
        }
    }
    catch {
        $total = $used = $free = $usedPerc = $null
        $status = "INACCESSIBLE"
        Write-Log "Failed to access $Type disk ${Path}: $_"
    }

    return [PSCustomObject]@{
        Path      = $Path
        Type      = $Type
        TotalGB   = $total
        UsedGB    = $used
        FreeGB    = $free
        UsedPerc  = $usedPerc
        Status    = $status
    }
}

# ========================
# LOCAL DISKS
# ========================
foreach ($ld in $LocalDisks) {
    $disk = Get-DiskInfo -Path $ld -Type "Local"
    $ResultsFull += $disk
    $ResultsPie  += [PSCustomObject]@{ Path=$disk.Path; Used=$disk.UsedGB; Free=$disk.FreeGB }
}

# ========================
# NETWORK SHARES (already mapped)
# ========================
foreach ($ns in $NetworkShares) {
    try {
        $disk = Get-DiskInfo -Path $ns.Letter -Type "Network"
        $ResultsFull += $disk
        $ResultsPie  += [PSCustomObject]@{ Path=$ns.Letter; Used=$disk.UsedGB; Free=$disk.FreeGB }
    }
    catch {
        Write-Log "Failed to access network drive $($ns.Path)"
        $ResultsFull += [PSCustomObject]@{
            Path=$ns.Letter; Type="Network"; TotalGB=$null; UsedGB=$null; FreeGB=$null; UsedPerc=$null; Status="INACCESSIBLE"
        }
        $ResultsPie  += [PSCustomObject]@{ Path=$ns.Letter; Used=$null; Free=$null }
    }
}

# ========================
# REMOTE SERVERS
# ========================
foreach ($server in $RemoteLocalDisks) {
    foreach ($drive in $server.Drives) {
        $disk = Get-DiskInfo -Path "$($server.Computer)\$drive" -Type "Remote"
        $ResultsFull += $disk
        $ResultsPie  += [PSCustomObject]@{ Path=$disk.Path; Used=$disk.UsedGB; Free=$disk.FreeGB }
    }
}

# ========================
# EXPORT JSON
# ========================
$ResultsFull | ConvertTo-Json -Depth 5 | Out-File $OutputFileFull -Encoding UTF8
$ResultsPie  | ConvertTo-Json -Depth 5 | Out-File $OutputFilePie -Encoding UTF8

Write-Log "Disk space JSON generated: $OutputFileFull"
Write-Log "Disk space pie JSON generated: $OutputFilePie"