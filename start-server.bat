@echo off
echo.
echo ========================================
echo   🚀 เริ่มต้นระบบจองคาเฟ่เด็ก
echo ========================================
echo.

cd /d "c:\xampp\htdocs\cafe"

echo 📋 ตรวจสอบโฟลเดอร์...
if not exist "c:\xampp\htdocs\cafe" (
    echo ❌ ไม่พบโฟลเดอร์โปรเจค: c:\xampp\htdocs\cafe
    pause
    exit
)

echo ✅ พบโฟลเดอร์โปรเจค
echo.

echo 🔧 Clear Laravel Cache...
php artisan config:clear >nul 2>&1
php artisan cache:clear >nul 2>&1
php artisan route:clear >nul 2>&1
echo ✅ Cache cleared

echo.
echo 🌐 เลือกวิธีเริ่มต้น server:
echo [1] XAMPP (Apache port 80)
echo [2] Laravel Serve (port 8000)
echo.
set /p choice=กรุณาเลือก (1-2): 

if "%choice%"=="1" goto xampp
if "%choice%"=="2" goto laravel
goto xampp

:xampp
echo.
echo 🖥️  ใช้ XAMPP Apache (port 80)
echo 📝 ขั้นตอนต่อไป:
echo    1. เปิด XAMPP Control Panel
echo    2. Start Apache และ MySQL
echo    3. เปิด Terminal ใหม่ และรัน: ngrok http 80
echo    4. คัดลอก ngrok URL ไปอัพเดท .env
echo.
pause
exit

:laravel
echo.
echo 🚀 กำลังเริ่มต้น Laravel Development Server...
echo 📝 ขั้นตอนต่อไป:
echo    1. เปิด Terminal ใหม่ และรัน: ngrok http 8000  
echo    2. คัดลอก ngrok URL ไปอัพเดท .env
echo    3. อัพเดท LINE Developer Console
echo.
echo ✅ Laravel Server กำลังทำงานที่ http://127.0.0.1:8000
echo 🔄 กด Ctrl+C เพื่อหยุด server
echo.
php artisan serve --host=127.0.0.1 --port=8000
