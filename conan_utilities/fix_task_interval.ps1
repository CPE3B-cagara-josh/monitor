# Fix Task Scheduler Interval to 15 Minutes
# This script must be run as Administrator

$TaskName = "Conan_Website_Status_Check"

# Create new trigger
$Trigger = New-ScheduledTaskTrigger -Once -At (Get-Date) -RepetitionInterval (New-TimeSpan -Minutes 15) -RepetitionDuration (New-TimeSpan -Days 365)

# Update the task
try {
    Set-ScheduledTask -TaskName $TaskName -Trigger $Trigger
    Write-Host "✓ Task '$TaskName' has been updated to 15-minute interval" -ForegroundColor Green
    
    # Verify
    $task = Get-ScheduledTask -TaskName $TaskName
    $interval = $task.Triggers[0].Repetition.Interval
    Write-Host "Current interval: $interval" -ForegroundColor Cyan
} catch {
    Write-Host "✗ Error: $_" -ForegroundColor Red
    exit 1
}
