@echo off
echo.
echo ========================================
echo   🌐 เปิด ngrok Tunnel
echo ========================================
echo.

echo 🔍 ตรวจสอบ ngrok...
ngrok --version >nul 2>&1
if errorlevel 1 (
    echo ❌ ngrok ไม่ได้ติดตั้ง
    echo 📥 กรุณาดาวน์โหลดจาก: https://ngrok.com/download
    echo 💾 และใส่ไฟล์ ngrok.exe ใน PATH
    pause
    exit
)

echo ✅ พบ ngrok
echo.

echo 🌐 เลือก port ที่ต้องการ tunnel:
echo [1] Port 80 (XAMPP Apache)
echo [2] Port 8000 (Laravel Serve)
echo [3] Port อื่นๆ (กรอกเอง)
echo.
set /p choice=กรุณาเลือก (1-3): 

if "%choice%"=="1" set PORT=80
if "%choice%"=="2" set PORT=8000
if "%choice%"=="3" (
    set /p PORT=กรุณาใส่ port number: 
)

if not defined PORT set PORT=8000

echo.
echo 🚀 กำลังเปิด ngrok tunnel สำหรับ port %PORT%...
echo.
echo 📝 ขั้นตอนต่อไป:
echo    1. คัดลอก public URL (https://xxxxx.ngrok-free.app)
echo    2. แก้ไข .env file:
echo       APP_URL=https://xxxxx.ngrok-free.app
echo       LINE_REDIRECT_URI=https://xxxxx.ngrok-free.app/line/callback
echo    3. รัน: php artisan config:clear
echo    4. อัพเดท LINE Developer Console
echo.
echo 🌍 ngrok Web Interface: http://127.0.0.1:4040
echo 🔄 กด Ctrl+C เพื่อหยุด tunnel
echo.

ngrok http %PORT%
