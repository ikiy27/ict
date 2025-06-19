@echo off
tasklist /FI "IMAGENAME eq php.exe" | find /I "php.exe" >nul
if %ERRORLEVEL% equ 0 (
    echo %date% %time%: php artisan serve is running >> C:\path\to\server_status.log
) else (
    echo %date% %time%: php artisan serve has stopped >> C:\path\to\server_status.log
)
