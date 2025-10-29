@echo off
echo ========================================
echo  SneakPeak Database Schema Generator
echo ========================================
echo.

REM First, make sure composer dependencies are installed
if not exist "vendor" (
    echo Installing Composer dependencies...
    composer install
    echo.
)

REM Run migrations to create the database structure
echo Creating database structure...
C:\xampp\php\php.exe artisan migrate:fresh --seed
echo.

REM Export the database to SQL file
echo Exporting database to schema.sql...
C:\xampp\mysql\bin\mysqldump.exe -u root --no-data --skip-comments sneakpeak > database\schema.sql
echo.

REM Export with data
echo Exporting database with sample data to schema_with_data.sql...
C:\xampp\mysql\bin\mysqldump.exe -u root --skip-comments sneakpeak > database\schema_with_data.sql
echo.

echo ========================================
echo  Schema files created successfully!
echo ========================================
echo.
echo Files created:
echo  - database\schema.sql (structure only)
echo  - database\schema_with_data.sql (with sample data)
echo.
pause
