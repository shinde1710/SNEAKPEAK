@echo off
echo ========================================
echo  Complete Fix for Controller Error
echo ========================================
echo.
pause

cd /d C:\xampp\htdocs\Sneakpeak

echo.
echo Step 1: Clearing all caches...
C:\xampp\php\php.exe artisan cache:clear
echo Done!
pause

C:\xampp\php\php.exe artisan config:clear
echo Done!
pause

C:\xampp\php\php.exe artisan route:clear
echo Done!
pause

C:\xampp\php\php.exe artisan view:clear
echo Done!
pause

C:\xampp\php\php.exe artisan clear-compiled
echo Done!
pause

echo.
echo Step 2: Regenerating composer autoload...
C:\xampp\php\php.exe C:\ProgramData\ComposerSetup\bin\composer.phar dump-autoload
if errorlevel 1 (
    echo Composer not found at that location, trying alternative...
    cd C:\xampp\htdocs\Sneakpeak
    dir vendor\bin\composer
    pause
)
echo Done!
pause

echo.
echo Step 3: Optimizing application...
C:\xampp\php\php.exe artisan optimize
echo Done!
pause

echo.
echo ========================================
echo  Fix Complete!
echo ========================================
echo.
echo Now starting the server...
echo Visit: http://localhost:8000
echo.
echo Press Ctrl+C to stop the server
echo.
pause

C:\xampp\php\php.exe artisan serve
pause
