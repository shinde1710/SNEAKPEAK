@echo off
echo ========================================
echo  Simple Fix - Disable Redis
echo ========================================
echo.

cd /d C:\xampp\htdocs\Sneakpeak

echo Opening .env file for you to edit...
echo.
echo Please change these 3 lines:
echo.
echo   CACHE_DRIVER=redis        TO    CACHE_DRIVER=file
echo   SESSION_DRIVER=redis      TO    SESSION_DRIVER=file
echo   QUEUE_CONNECTION=redis    TO    QUEUE_CONNECTION=database
echo.
echo Press any key to open the file in Notepad...
pause

notepad .env

echo.
echo Did you save the changes? (Press any key to continue)
pause

echo.
echo Clearing caches...
C:\xampp\php\php.exe artisan config:clear
C:\xampp\php\php.exe artisan cache:clear

echo.
echo ========================================
echo  Done! Starting server...
echo ========================================
echo.

C:\xampp\php\php.exe artisan serve
