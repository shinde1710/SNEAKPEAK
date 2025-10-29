@echo off
echo Exporting SneakPeak database to SQL file...

REM Update these variables if needed
set DB_NAME=sneakpeak
set DB_USER=root
set DB_PASS=
set OUTPUT_FILE=database\sneakpeak_export.sql

REM Export database
mysqldump -u %DB_USER% %DB_NAME% > %OUTPUT_FILE%

echo Database exported to %OUTPUT_FILE%
pause
