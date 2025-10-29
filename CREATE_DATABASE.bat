@echo off
echo ========================================
echo  Creating Database
echo ========================================
echo.

cd C:\xampp\mysql\bin

echo Creating 'sneakpeak' database...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS sneakpeak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo.
echo Database created successfully!
echo.

cd C:\xampp\htdocs\Sneakpeak

echo Running migrations...
C:\xampp\php\php.exe artisan migrate:fresh --seed

echo.
echo ========================================
echo  Setup Complete!
echo ========================================
echo.
pause
