@echo off
cls
echo ========================================
echo  SneakPeak - Fixing Redis Error
echo ========================================
echo.
echo This will fix the Redis connection error
echo by changing cache drivers to 'file'
echo.
pause

cd /d C:\xampp\htdocs\Sneakpeak

echo.
echo [1/4] Updating .env configuration...
powershell -Command "$content = Get-Content .env -Raw; $content = $content -replace 'CACHE_DRIVER=redis', 'CACHE_DRIVER=file'; $content = $content -replace 'SESSION_DRIVER=redis', 'SESSION_DRIVER=file'; $content = $content -replace 'QUEUE_CONNECTION=redis', 'QUEUE_CONNECTION=database'; Set-Content .env -Value $content"
echo       CACHE_DRIVER changed to: file
echo       SESSION_DRIVER changed to: file
echo       QUEUE_CONNECTION changed to: database
echo       Done!
echo.

echo [2/4] Clearing configuration cache...
C:\xampp\php\php.exe artisan config:clear
echo       Done!
echo.

echo [3/4] Clearing application cache...
C:\xampp\php\php.exe artisan cache:clear
echo       Done!
echo.

echo [4/4] Clearing route and view cache...
C:\xampp\php\php.exe artisan route:clear
C:\xampp\php\php.exe artisan view:clear
echo       Done!
echo.

echo ========================================
echo  SUCCESS! All fixes applied!
echo ========================================
echo.
echo Starting Laravel development server...
echo.
echo Your website will be available at:
echo   http://localhost:8000
echo.
echo Admin Panel:
echo   http://localhost:8000/admin/dashboard
echo.
echo Login: admin@sneakpeak.com / password
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

C:\xampp\php\php.exe artisan serve
