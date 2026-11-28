@echo off
setlocal EnableExtensions EnableDelayedExpansion

cd /d "%~dp0"

echo Searching for an IPv4 address starting with 10...
set "LOCAL_IP="

for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /i "IPv4"') do (
    set "TEMP_IP=%%a"
    set "TEMP_IP=!TEMP_IP: =!"
    echo(!TEMP_IP!| findstr /b "10." >nul
    if not errorlevel 1 (
        set "LOCAL_IP=!TEMP_IP!"
        goto :FOUND_IP
    )
)

:FOUND_IP
if not defined LOCAL_IP (
    echo.
    echo ERROR: Could not find an IPv4 address starting with 10.
    echo Please check your network connection.
    pause
    exit /b 1
)

set "APP_PORT=8000"
set "APP_URL=http://%LOCAL_IP%:%APP_PORT%"
echo.
echo Detected IP: %LOCAL_IP%
echo Starting Laravel server at: %APP_URL%
echo.

set "PHP_EXE=C:\php\php.exe"
if not exist "%PHP_EXE%" (
    for /f "delims=" %%i in ('where php 2^>nul') do if not defined PHP_EXE set "PHP_EXE=%%i"
)

if not exist "%PHP_EXE%" (
    echo WARNING: PHP executable was not found. The weekly backup task was not registered.
) else (
    echo PHP executable: %PHP_EXE%
    if exist "%~dp0scripts\register-weekly-backup.ps1" (
        powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0scripts\register-weekly-backup.ps1" -ProjectPath "%~dp0." -PhpPath "%PHP_EXE%"
        if errorlevel 1 echo WARNING: Weekly backup task registration failed. Check the PowerShell error above.
    ) else (
        echo WARNING: Backup registration script was not found: "%~dp0scripts\register-weekly-backup.ps1"
    )
)

echo.
echo Opening browser: %APP_URL%
start "" "%APP_URL%"

"%PHP_EXE%" artisan serve --host %LOCAL_IP% --port %APP_PORT%

endlocal
pause
