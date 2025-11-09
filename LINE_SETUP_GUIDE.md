# 📱 คู่มือตั้งค่า LINE Integration สำหรับระบบจองทัศนศึกษา

## 🎯 **ขั้นตอนการตั้งค่า LINE Developer Console**

### 1. **เข้าไปที่ LINE Developers Console**
- ไปที่: https://developers.line.biz/console/
- Login ด้วยบัญชี LINE ของคุณ

### 2. **สร้าง Provider (ถ้าไม่มี)**
- กด "Create a new provider" 
- ใส่ชื่อ Provider: `Children Cafe Booking`
- กด Create

### 3. **สร้าง Channel สำหรับ LINE Login**
- กด "Create a new channel"
- เลือก **"LINE Login"**
- กรอกข้อมูล:
  - **Channel name**: `Cafe Booking Login`
  - **Channel description**: `LINE Login for Children Cafe Booking System`
  - **App types**: Web app
  - **Email address**: อีเมลของคุณ

### 4. **สร้าง Channel สำหรับ Messaging API**
- กด "Create a new channel" อีกครั้ง
- เลือก **"Messaging API"**
- กรอกข้อมูล:
  - **Channel name**: `Cafe Booking Messages`
  - **Channel description**: `Messaging API for Children Cafe Booking Notifications`
  - **Category**: Education
  - **Subcategory**: Other
  - **Email address**: อีเมลของคุณ

---

## 🔑 **การตั้งค่า LINE Login Channel**

### 1. **ไปที่ Channel Settings > Basic settings**
```
Channel ID: xxxxxxxxxxxx (เก็บไว้ใส่ใน .env)
Channel secret: xxxxxxxxxxxxxxxxxxxxxxxx (เก็บไว้ใส่ใน .env)
```

### 2. **ไปที่ LINE Login tab**
- **Callback URL**: ใส่
```
http://localhost/cafe/line/callback
หรือ
https://yourdomain.com/line/callback
```
- **Link URL**: (ไม่ต้องใส่)
- **Scope**: 
  ✅ profile
  ✅ openid
- กด **Update**

### 3. **ไปที่ OpenID Connect tab**
- **ID Token Signature Algorithm**: RS256
- กด **Update**

---

## 📨 **การตั้งค่า Messaging API Channel**

### 1. **ไปที่ Channel Settings > Basic settings**
```
Channel ID: xxxxxxxxxxxx (อาจจะเหมือนหรือต่างจาก Login Channel)
Channel secret: xxxxxxxxxxxxxxxxxxxxxxxx (เก็บไว้ใส่ใน .env)
```

### 2. **ไปที่ Channel Settings > Messaging API**
- **QR code**: สแกนเพื่อเพิ่มเพื่อนบอท (สำหรับทดสอบ)
- **Bot basic ID**: @xxxxxxxxx
- **Webhook URL**: ใส่ (ถ้าต้องการรับ webhook)
```
https://yourdomain.com/line/webhook
```
- **Use webhook**: เปิดถ้าต้องการ
- **Redelivery**: เปิดถ้าต้องการ

### 3. **Channel access token (long-lived)**
- กด **"Issue"** เพื่อสร้าง token
```
Channel access token: xxxxxxxxxxxxxxxxxxxx (เก็บไว้ใส่ใน .env)
```

### 4. **Response settings**
- **Auto-reply messages**: ปิด (Disabled)
- **Greeting messages**: ปิด (Disabled) 
- **Webhooks**: เปิดถ้าต้องการรับข้อความ

---

## ⚙️ **การตั้งค่าไฟล์ .env**

เพิ่มหรือแก้ไขค่าต่อไปนี้ในไฟล์ `.env`:

```bash
# LINE Login Configuration
LINE_CLIENT_ID=1234567890
LINE_CLIENT_SECRET=abcdef1234567890abcdef1234567890
LINE_REDIRECT_URI=http://localhost/cafe/line/callback

# LINE Messaging API Configuration  
LINE_CHANNEL_ACCESS_TOKEN=abcdef1234567890+abcdef1234567890abcdef1234567890abcdef1234567890abcdef1234567890abcdef1234567890abcdef1234567890abcdef1234567890abcdef1234567890
LINE_CHANNEL_SECRET=abcdef1234567890abcdef1234567890

# สำหรับ production ให้เปลี่ยน localhost เป็น domain จริง
# LINE_REDIRECT_URI=https://yourdomain.com/line/callback
```

---

## 📋 **ตรวจสอบไฟล์ Config**

### 1. **ตรวจสอบ `config/line.php`:**
```php
<?php
return [
    // LINE Login (OAuth)
    'login_channel_id' => env('LINE_CLIENT_ID'),
    'login_channel_secret' => env('LINE_CLIENT_SECRET'),
    'login_callback_url' => env('LINE_REDIRECT_URI'),

    // LINE Messaging API
    'channel_id' => env('LINE_CLIENT_ID'),
    'channel_secret' => env('LINE_CLIENT_SECRET'),
    'channel_access_token' => env('LINE_CHANNEL_ACCESS_TOKEN'),
];
```

### 2. **ตรวจสอบ routes (ควรมีอยู่แล้ว):**
```php
// ใน routes/web.php
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/line/connect', [LineController::class, 'connect'])->name('line.connect');
    Route::get('/line/callback', [LineController::class, 'callback'])->name('line.callback');
    Route::post('/line/disconnect', [LineController::class, 'disconnect'])->name('line.disconnect');
});
```

---

## 🔧 **การติดตั้ง LINE Bot SDK**

### 1. **ตรวจสอบ composer.json:**
```bash
cd c:\xampp\htdocs\cafe
composer show | findstr line
```

### 2. **ถ้ายังไม่มี ให้ติดตั้ง:**
```bash
composer require linecorp/line-bot-sdk
```

### 3. **Update autoloader:**
```bash
composer dump-autoload
```

---

## 🧪 **การทดสอบการเชื่อมต่อ**

### 1. **ทดสอบ LINE Login:**
1. ไปที่: `http://localhost/cafe/profile`
2. ถ้ายังไม่ได้เชื่อมต่อ LINE จะมีปุ่ม "เชื่อมต่อกับ LINE"
3. กดปุ่ม → ต้องไปหน้า LINE OAuth
4. อนุญาต → กลับมาที่เว็บพร้อมแสดงข้อมูล LINE profile

### 2. **ทดสอบการส่ง Flex Message:**
1. สร้างการจองใหม่: `http://localhost/cafe/bookings/create`
2. กรอกข้อมูลครบถ้วน
3. Submit → ต้องได้รับ LINE message
4. ตรวจสอบ log: `storage/logs/laravel.log`

### 3. **ทดสอบปุ่มแก้ไขใน LINE Message:**
1. กดปุ่ม "✏️ แก้ไขการจอง" ใน LINE message  
2. ต้องเปิด browser ไปที่หน้าแก้ไขการจองถูกต้อง
3. แก้ไขข้อมูล → บันทึก → ต้องมี Sweet Alert ยืนยัน

---

## 🐛 **การแก้ไข Error ที่อาจเกิด**

### ❌ **Error: "LINE Bot not configured"**
**สาเหตุ:** ค่า config ไม่ถูกต้อง
**แก้ไข:** 
```bash
# ตรวจสอบ .env file
php artisan config:clear
php artisan cache:clear
```

### ❌ **Error: "Invalid signature"**
**สาเหตุ:** Channel Secret ผิด
**แก้ไข:** ตรวจสอบ `LINE_CLIENT_SECRET` ในไฟล์ .env

### ❌ **Error: "Invalid access token"**  
**สาเหตุ:** Channel Access Token หมดอายุ
**แก้ไข:** ไป LINE Console สร้าง token ใหม่

### ❌ **Error: "User has no LINE ID"**
**สาเหตุ:** User ยังไม่ได้เชื่อมต่อ LINE
**แก้ไข:** ให้ user ไปเชื่อมต่อที่หน้า Profile ก่อน

### ❌ **Error: "Callback URL mismatch"**
**สาเหตุ:** URL ใน LINE Console ไม่ตรงกับ .env
**แก้ไข:** ตรวจสอบ `LINE_REDIRECT_URI` และ Callback URL ใน LINE Console

---

## 📊 **การติดตาม Log**

### 1. **ดู Laravel Log:**
```bash
# Windows
Get-Content storage\logs\laravel.log -Tail 50

# หรือเปิดไฟล์ด้วย text editor
notepad storage\logs\laravel.log
```

### 2. **Log ที่ควรดู:**
```
[INFO] Booking notification sent successfully
[ERROR] Failed to send booking notification  
[WARNING] Cannot send booking notification: LINE Bot not configured
[ERROR] Exception while sending booking notification
```

### 3. **ตัวอย่าง Log ที่ถูกต้อง:**
```
[2025-08-29 10:30:15] local.INFO: Booking notification sent successfully {"user_id":1,"booking_id":5,"line_user_id":"U1234567890abcdef1234567890abcdef"} 
```

---

## 🎯 **Checklist การตั้งค่า**

### ✅ **LINE Developer Console:**
- [ ] สร้าง LINE Login Channel
- [ ] สร้าง Messaging API Channel  
- [ ] ได้ Channel ID และ Channel Secret
- [ ] ได้ Channel Access Token
- [ ] ตั้ง Callback URL ถูกต้อง

### ✅ **Laravel Configuration:**
- [ ] ตั้งค่า .env ครบถ้วน
- [ ] config/line.php ถูกต้อง
- [ ] ติดตั้ง LINE Bot SDK
- [ ] routes/web.php มี LINE routes

### ✅ **Database:**  
- [ ] users table มี line_user_id, line_display_name, line_picture_url
- [ ] line_accounts table มีอยู่
- [ ] bookings table มี relationships ครบ

### ✅ **Testing:**
- [ ] LINE Login ทำงาน
- [ ] Flex Message ส่งได้
- [ ] ปุ่มแก้ไขใน LINE กดได้
- [ ] หน้าแก้ไขการจองทำงาน

---

## 🚀 **Production Deployment**

### 1. **เปลี่ยน URL ใน .env:**
```bash
LINE_REDIRECT_URI=https://yourdomain.com/line/callback
```

### 2. **อัพเดท LINE Console:**
- ไปแก้ไข Callback URL ใน LINE Login Channel
- เปลี่ยนจาก `http://localhost/cafe/line/callback` 
- เป็น `https://yourdomain.com/line/callback`

### 3. **SSL Certificate:**
- LINE ต้องการ HTTPS สำหรับ production
- ใช้ Let's Encrypt หรือ SSL provider อื่นๆ

### 4. **Clear Cache:**
```bash
php artisan config:clear
php artisan route:clear  
php artisan view:clear
php artisan cache:clear
```

**🎉 เสร็จแล้ว! ระบบพร้อมใช้งาน**
