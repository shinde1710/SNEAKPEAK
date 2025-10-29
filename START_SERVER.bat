@echo off
echo ========================================
echo  Starting SneakPeak Development Server
echo ========================================
echo.
echo Server will start at: http://localhost:8000
echo.
echo Admin Panel: http://localhost:8000/admin/dashboard
echo Login: admin@sneakpeak.com / password
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

C:\xampp\php\php.exe artisan serve
