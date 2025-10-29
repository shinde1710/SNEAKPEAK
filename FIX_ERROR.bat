@echo off
echo ========================================
echo  Fixing Controller Error
echo ========================================
echo.

echo Clearing caches...
C:\xampp\php\php.exe artisan cache:clear
C:\xampp\php\php.exe artisan config:clear
C:\xampp\php\php.exe artisan route:clear
C:\xampp\php\php.exe artisan view:clear

echo.
echo Regenerating autoload files...
C:\xampp\php\php.exe -r "require 'vendor/autoload.php';"

echo.
echo Optimizing application...
C:\xampp\php\php.exe artisan optimize:clear

echo.
echo ========================================
echo  Fix Complete!
echo ========================================
echo.
echo Now restart your server:
echo 1. Press Ctrl+C in the command prompt running the server
echo 2. Run: php artisan serve
echo 3. Refresh your browser
echo.
pause
