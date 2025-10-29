@echo off
echo ========================================
echo  SneakPeak - Complete Setup Script
echo ========================================
echo.

echo Step 1: Installing Composer dependencies...
echo This may take a few minutes...
call composer install
if errorlevel 1 (
    echo ERROR: Composer install failed!
    echo Please install Composer from https://getcomposer.org/
    pause
    exit /b 1
)
echo.

echo Step 2: Installing NPM dependencies...
call npm install
if errorlevel 1 (
    echo ERROR: NPM install failed!
    echo Please install Node.js from https://nodejs.org/
    pause
    exit /b 1
)
echo.

echo Step 3: Creating .env file...
if not exist ".env" (
    copy .env.example .env
    echo .env file created
) else (
    echo .env file already exists
)
echo.

echo Step 4: Generating application key...
C:\xampp\php\php.exe artisan key:generate
echo.

echo Step 5: Creating database...
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS sneakpeak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
echo Database created
echo.

echo Step 6: Running migrations and seeders...
C:\xampp\php\php.exe artisan migrate:fresh --seed
echo.

echo Step 7: Building frontend assets...
call npm run build
echo.

echo Step 8: Creating storage link...
C:\xampp\php\php.exe artisan storage:link
echo.

echo ========================================
echo  Setup Complete!
echo ========================================
echo.
echo Starting development server...
echo.
echo Access your site at: http://localhost:8000
echo Admin login: admin@sneakpeak.com / password
echo.
echo Press Ctrl+C to stop the server
echo.

C:\xampp\php\php.exe artisan serve
