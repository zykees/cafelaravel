# 🚀 คู่มือใช้ ngrok กับ Laravel Cafe System

## 📋 สิ่งที่ต้องเตรียม
- ✅ ngrok ติดตั้งแล้ว
- ✅ XAMPP/Laravel Server
- ✅ LINE Developer Account

## 🎯 วิธีใช้แบบง่าย (Recommended)

### 1. เริ่มทุกอย่างด้วยคำสั่งเดียว:
```powershell
cd c:\xampp\htdocs\cafe
start-all.bat
```

### 2. คัดลอก ngrok URL:
- รอให้หน้าต่าง ngrok เปิด
- คัดลอก URL ที่ขึ้นมา เช่น `https://abc123.ngrok.io`

### 3. อัพเดท .env อัตโนมัติ:
```powershell
powershell -ExecutionPolicy Bypass -File update-env.ps1 -NgrokUrl "https://abc123.ngrok.io"
```

### 4. อัพเดท LINE Developer Console:
- Callback URL: `https://abc123.ngrok.io/line/callback`
- Webhook URL (ถ้ามี): `https://abc123.ngrok.io/line/webhook`

## 🛠️ วิธีใช้แบบ Manual

### 1. เริ่ม Laravel Server:
```powershell
cd c:\xampp\htdocs\cafe
php artisan serve --port=8000
```

### 2. เริ่ม ngrok (terminal ใหม่):
```powershell
ngrok http 8000
```

### 3. อัพเดท .env:
```env
APP_URL=https://your-ngrok-url.ngrok.io
LINE_REDIRECT_URI=https://your-ngrok-url.ngrok.io/line/callback
```

### 4. Clear Laravel Cache:
```powershell
php artisan config:clear
php artisan cache:clear
```

## 🔧 ไฟล์ที่สำคัญ

### PowerShell Scripts:
- `update-env.ps1` - อัพเดท .env อัตโนมัติ
- `start-all.bat` - เริ่มทุกอย่างพร้อมกัน

### Laravel Files:
- `app/Services/LineMessagingService.php` - ส่ง LINE messages
- `app/Http/Controllers/Frontend/BookingController.php` - จัดการการจอง
- `routes/web.php` - LINE callback routes

## 📱 ทดสอบ LINE Integration

### 1. ทดสอบการเข้าสู่ระบบ:
```
https://your-ngrok-url.ngrok.io/line/login
```

### 2. ทดสอบการจอง:
```
https://your-ngrok-url.ngrok.io/bookings/create
```

### 3. ตรวจสอบ Log:
```powershell
tail -f storage/logs/laravel.log
```

## 🐛 แก้ปัญหา

### ngrok ไม่ทำงาน:
```powershell
# ตรวจสอบว่า ngrok ติดตั้งแล้ว
ngrok --version

# Login ngrok (ถ้ายังไม่ได้)
ngrok authtoken YOUR_AUTHTOKEN
```

### Laravel ไม่ทำงาน:
```powershell
# ตรวจสอบ PHP
php --version

# ตรวจสอบ dependencies
composer install

# ตรวจสอบ .env
php artisan config:clear
```

### LINE API Error:
1. ตรวจสอบ Channel Access Token
2. ตรวจสอบ Callback URL
3. ตรวจสอบ Log ใน `storage/logs/`

## 🎯 ขั้นตอนการใช้งานเต็ม

### ขั้นตอนที่ 1: เตรียมระบบ
```powershell
cd c:\xampp\htdocs\cafe
composer install
cp .env.example .env
php artisan key:generate
```

### ขั้นตอนที่ 2: เริ่มเซิร์ฟเวอร์
```powershell
start-all.bat
```

### ขั้นตอนที่ 3: ตั้งค่า ngrok
```powershell
# หลังจากได้ URL จาก ngrok
powershell -ExecutionPolicy Bypass -File update-env.ps1 -NgrokUrl "YOUR_NGROK_URL"
```

### ขั้นตอนที่ 4: ตั้งค่า LINE
1. ไปที่ [LINE Developer Console](https://developers.line.biz/console/)
2. อัพเดท Callback URL
3. คัดลอก Channel Access Token มาใส่ใน .env

### ขั้นตอนที่ 5: ทดสอบ
1. เข้า `https://your-ngrok-url.ngrok.io`
2. ทดสอบ LINE Login
3. สร้างการจองใหม่
4. ตรวจสอบ LINE Flex Message

## 📈 Tips & Best Practices

### การใช้ ngrok:
- ใช้ ngrok แบบ authenticated สำหรับ session ที่ยาวขึ้น
- เก็บ ngrok URL ไว้ใน notepad เพื่อใช้ซ้ำ
- ปิด ngrok เมื่อไม่ใช้เพื่อประหยัด bandwidth

### การพัฒนา:
- ใช้ `tail -f storage/logs/laravel.log` เพื่อดู real-time logs
- ทดสอบบน mobile browser เพื่อความเหมือนจริง
- ใช้ Chrome DevTools สำหรับ debug

### ความปลอดภัย:
- อย่าแชร์ ngrok URL ที่มีข้อมูลสำคัญ
- ใช้ ngrok password protection ถ้าจำเป็น
- ปิด debug mode ใน production

## 🎉 พร้อมใช้งาน!

หลังจากตั้งค่าเรียบร้อยแล้ว คุณจะสามารถ:
- ✅ ทดสอบ LINE Login ผ่าน ngrok
- ✅ รับ LINE Flex Messages เมื่อมีการจอง
- ✅ แก้ไขรายละเอียดการจองผ่าน web interface
- ✅ ใช้ ngrok สำหรับพัฒนาและทดสอบ
