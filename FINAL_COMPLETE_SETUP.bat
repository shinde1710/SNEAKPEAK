@echo off
cls
echo ========================================
echo  SneakPeak - ONE-TIME COMPLETE SETUP
echo ========================================
echo.
echo This will fix ALL issues and get your website running!
echo Please wait 2-3 minutes...
echo.
pause

cd /d C:\xampp\htdocs\Sneakpeak

echo.
echo [1/6] Updating .env configuration...
powershell -Command "$content = Get-Content .env -Raw; $content = $content -replace 'CACHE_DRIVER=redis', 'CACHE_DRIVER=file'; $content = $content -replace 'SESSION_DRIVER=redis', 'SESSION_DRIVER=file'; $content = $content -replace 'QUEUE_CONNECTION=redis', 'QUEUE_CONNECTION=database'; Set-Content .env -Value $content"
echo       Done!

echo.
echo [2/6] Clearing all caches...
C:\xampp\php\php.exe artisan config:clear
C:\xampp\php\php.exe artisan cache:clear
C:\xampp\php\php.exe artisan route:clear
echo       Done!

echo.
echo [3/6] Creating database...
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS sneakpeak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
echo       Done!

echo.
echo [4/6] Running migrations (creating tables)...
C:\xampp\php\php.exe artisan migrate:fresh --force
echo       Done!

echo.
echo [5/6] Adding sample data (brands, products, admin user)...
C:\xampp\php\php.exe artisan db:seed --force
echo       Done!

echo.
echo [6/6] Creating storage link...
C:\xampp\php\php.exe artisan storage:link
echo       Done!

echo.
echo ========================================
echo  SUCCESS! Setup Complete!
echo ========================================
echo.
echo Your website is ready!
echo.
echo Starting server...
echo.
echo Homepage: http://localhost:8000
echo Admin: http://localhost:8000/admin/dashboard
echo.
echo Login: admin@sneakpeak.com
echo Password: password
echo.
echo Press Ctrl+C to stop server
echo ========================================
echo.

C:\xampp\php\php.exe artisan serve
