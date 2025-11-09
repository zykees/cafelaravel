@echo off
chcp 65001 >nul
echo.
echo ========================================
echo    🚀 เริ่ม ngrok + Laravel Server
echo ========================================
echo.

echo 📍 เริ่ม Laravel Server บนพอร์ต 8000...
cd /d "c:\xampp\htdocs\cafe"
start "Laravel Server" cmd /k "php artisan serve --port=8000"

echo ⏱️  รอ 3 วินาทีเพื่อให้ Laravel Server พร้อม...
timeout /t 3 >nul

echo 📍 เริ่ม ngrok tunnel...
start "ngrok" cmd /k "ngrok http 8000"

echo.
echo ✅ เซิร์ฟเวอร์ทั้งสองเริ่มแล้ว!
echo.
echo 🎯 ขั้นตอนต่อไป:
echo    1. รอ ngrok เริ่มแล้วคัดลอก URL ที่ได้
echo    2. รัน: powershell -ExecutionPolicy Bypass -File update-env.ps1 -NgrokUrl "YOUR_NGROK_URL"
echo    3. อัพเดท LINE Developer Console
echo.

echo 📱 กด Enter เพื่อเปิด LINE Developer Console...
pause >nul
start "LINE Console" "https://developers.line.biz/console/"

echo.
echo 🎉 พร้อมใช้งาน!
pause
