@echo off
echo ========================================
echo  Installing Composer Automatically
echo ========================================
echo.

echo Downloading Composer installer...
powershell -Command "Invoke-WebRequest -Uri 'https://getcomposer.org/installer' -OutFile 'composer-setup.php'"

echo Installing Composer...
C:\xampp\php\php.exe composer-setup.php --install-dir=C:\xampp\php --filename=composer.bat

echo Cleaning up...
del composer-setup.php

echo.
echo ========================================
echo  Composer installed successfully!
echo ========================================
echo.
echo Now run SETUP.bat to continue
echo.
pause
