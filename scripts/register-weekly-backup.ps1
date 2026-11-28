param(
    [Parameter(Mandatory = $true)][string]$ProjectPath,
    [Parameter(Mandatory = $true)][string]$PhpPath
)

$ErrorActionPreference = 'Stop'
$taskName = 'BorrowingSystemWeeklyDatabaseBackup'
$artisanPath = Join-Path $ProjectPath 'artisan'
$arguments = '"' + $artisanPath + '" app:backup-database'
$action = New-ScheduledTaskAction -Execute $PhpPath -Argument $arguments -WorkingDirectory $ProjectPath
$trigger = New-ScheduledTaskTrigger -Weekly -DaysOfWeek Sunday -At 2:00AM
$settings = New-ScheduledTaskSettingsSet -StartWhenAvailable -MultipleInstances IgnoreNew

Register-ScheduledTask -TaskName $taskName -Action $action -Trigger $trigger -Settings $settings -Description 'Creates a weekly SQLite database backup on the Desktop.' -Force | Out-Null
