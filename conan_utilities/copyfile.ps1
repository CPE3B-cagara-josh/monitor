Start-Transcript -Path "C:\Monitoring\copy_status_log.txt" -Append

# Set credentials
$username = "amagsaysay.com\mtlgadministrator"
$password = ConvertTo-SecureString "9@dm1n1str@tor2014" -AsPlainText -Force
$cred = New-Object System.Management.Automation.PSCredential ($username, $password)

# Define drive and file paths
$driveLetter = "Z:"
$networkPath = "\\172.24.27.49\logs"
$sourceFile = "$driveLetter\status_all.json"
$destinationFile = "C:\xampp\htdocs\prod\conan\status_all.json"

# Map network drive
try {
    # Remove drive if it already exists
    if (Get-PSDrive -Name Z -ErrorAction SilentlyContinue) {
        Remove-PSDrive -Name Z -Force
    }

    New-PSDrive -Name Z -PSProvider FileSystem -Root $networkPath -Credential $cred -Persist -ErrorAction Stop
    Copy-Item -Path $sourceFile -Destination $destinationFile -Force -ErrorAction Stop
    Write-Host "✅ File copied successfully at $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')"

    # Remove the mapped drive
    Remove-PSDrive -Name Z -Force
}
catch {
    Write-Host "❌ Failed to copy status_all.json: $($_.Exception.Message)"
}

Stop-Transcript
