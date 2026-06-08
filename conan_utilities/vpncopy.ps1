Start-Transcript -Path "C:\Monitoring\vpncopy_status_log.txt" -Append

$username = "amagsaysay.com\mtlgadministrator"
$password = "9@dm1n1str@tor2014"

$server = "172.24.27.49"
$share = "logs"
$networkPath = "\\$server\$share"
$networkFile = "$networkPath\vpn_status.json"
$destinationFile = "C:\xampp\htdocs\prod\conan\vpn_status.json"

try {
    # Force remove any existing connections to this server
    cmd.exe /c "net use \\$server\* /delete /y" 2>$null

    # Create authenticated session (NO DRIVE LETTER)
    cmd.exe /c "net use $networkPath $password /user:$username" | Out-Null

    # Copy file
    Copy-Item -Path $networkFile -Destination $destinationFile -Force -ErrorAction Stop

    Write-Host "✅ File copied successfully at $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')"
}
catch {
    Write-Host "❌ Failed to copy vpn_status.json: $($_.Exception.Message)"
}
finally {
    # Always disconnect
    cmd.exe /c "net use $networkPath /delete /y" 2>$null
}

Stop-Transcript
