# 🌐 วิธีใช้ ngrok เพื่อทดสอบ LINE Integration

## 🎯 **ทำไมต้องใช้ ngrok?**
- LINE Messaging API ต้องการ **HTTPS** และ **Public URL** 
- ngrok สร้าง tunnel จาก localhost ไปยัง public URL
- ทดสอบ webhook และ callback ได้แบบ real-time

---

## 🔧 **ขั้นตอนการตั้งค่า:**

### 1. **เริ่มต้น XAMPP และ Laravel:**
```bash
# เปิด XAMPP (Apache + MySQL)
# หรือรัน Laravel development server
cd c:\xampp\htdocs\cafe
php artisan serve --host=127.0.0.1 --port=8000
```

### 2. **เปิด ngrok tunnel:**
```bash
# เปิด terminal ใหม่
# ถ้าใช้ XAMPP (port 80):
ngrok http 80

# หรือถ้าใช้ Laravel serve (port 8000):
ngrok http 8000
```

### 3. **ดู URL ที่ได้:**
```
Session Status                online
Account                       [your-account]
Version                       [version]
Region                        Asia Pacific (ap)
Forwarding                    https://abc123def.ngrok-free.app -> http://localhost:80
```

**📝 จดบันทึก URL:** `https://abc123def.ngrok-free.app`

---

## ⚙️ **อัพเดทการตั้งค่า Laravel:**

### 1. **แก้ไข .env file:**
```bash
# แทนที่ localhost ด้วย ngrok URL
APP_URL=https://abc123def.ngrok-free.app

# LINE Callback URL
LINE_REDIRECT_URI=https://abc123def.ngrok-free.app/line/callback
```

### 2. **Clear Laravel Cache:**
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

---

## 🔗 **อัพเดท LINE Developer Console:**

### 1. **LINE Login Channel:**
- ไปที่: https://developers.line.biz/console/
- เลือก **LINE Login Channel**
- ไปที่ **LINE Login** tab
- **Callback URL**: `https://abc123def.ngrok-free.app/line/callback`
- กด **Update**

### 2. **Messaging API Channel (ถ้ามี webhook):**
- ไปที่ **Messaging API Channel**
- **Webhook URL**: `https://abc123def.ngrok-free.app/line/webhook`
- กด **Update**

---

## 🧪 **การทดสอบ:**

### 1. **ทดสอบเว็บไซต์:**
```
เปิด browser ไปที่: https://abc123def.ngrok-free.app
```

### 2. **ทดสอบ LINE Login:**
```
1. ไปที่: https://abc123def.ngrok-free.app/profile
2. กดปุ่ม "เชื่อมต่อกับ LINE"
3. ต้องไปหน้า LINE OAuth
4. อนุญาต → กลับมาเว็บ
```

### 3. **ทดสอบ Flex Message:**
```
1. สร้างการจอง: https://abc123def.ngrok-free.app/bookings/create
2. กรอกข้อมูลครบถ้วน
3. Submit → ตรวจสอบ LINE app
4. ต้องได้รับ Flex Message
```

---

## 📊 **ตรวจสอบ Traffic ผ่าน ngrok:**

### 1. **ngrok Web Interface:**
```
เปิด browser: http://127.0.0.1:4040
ดู traffic real-time, request/response
```

### 2. **ดู Laravel Log:**
```bash
# Terminal ใหม่
cd c:\xampp\htdocs\cafe
Get-Content storage\logs\laravel.log -Tail -Wait
```

---

## 🔧 **Tips สำหรับ Development:**

### 1. **ngrok Config File (ถ้าต้องการ):**
สร้างไฟล์ `ngrok.yml`:
```yaml
version: "2"
authtoken: your-auth-token-here
tunnels:
  cafe:
    proto: http
    addr: 8000
    hostname: mycafe.ngrok.io  # custom subdomain (ต้องเป็น paid plan)
```

เรียกใช้: `ngrok start cafe`

### 2. **เก็บ URL ไว้ใช้ซ้ำ:**
```bash
# Free plan: URL เปลี่ยนทุกครั้งที่ restart
# Paid plan: จองชื่อ subdomain ได้
```

### 3. **ปิด ngrok Warning:**
เพิ่มใน Laravel middleware หรือ `.env`:
```php
# ถ้า ngrok แสดง warning page
NGROK_SKIP_BROWSER_WARNING=true
```

---

## 🚨 **Troubleshooting:**

### ❌ **"Invalid host header":**
```bash
ngrok http 8000 --host-header=rewrite
```

### ❌ **"Connection refused":**
- ตรวจสอบ Apache/Laravel server ทำงานอยู่
- ตรวจสอบ port ที่ระบุใน ngrok

### ❌ **LINE Callback ไม่ทำงาน:**
- ตรวจสอบ URL ใน LINE Console
- ตรวจสอบ .env file
- ดู ngrok web interface (port 4040)

### ❌ **SSL Error:**
- ngrok ให้ HTTPS อัตโนมัติ
- ใช้ `https://` เสมอสำหรับ LINE

---

## 📋 **Checklist การทดสอบ:**

### ✅ **Setup:**
- [ ] ngrok tunnel เปิดแล้ว
- [ ] ได้ public URL จาก ngrok
- [ ] อัพเดท .env file
- [ ] clear Laravel cache
- [ ] อัพเดท LINE Console settings

### ✅ **Testing:**
- [ ] เว็บไซต์เปิดได้ผ่าน ngrok URL
- [ ] LINE Login ทำงาน
- [ ] สร้างการจองได้
- [ ] ได้รับ LINE Flex Message
- [ ] ปุ่มแก้ไขใน LINE ทำงาน

---

## 🎯 **คำสั่งสั้นๆ สำหรับเริ่มต้น:**

```bash
# Terminal 1: เปิด Laravel
cd c:\xampp\htdocs\cafe
php artisan serve --port=8000

# Terminal 2: เปิด ngrok
ngrok http 8000

# Terminal 3: ดู log
cd c:\xampp\htdocs\cafe  
Get-Content storage\logs\laravel.log -Tail -Wait
```

**🎉 พร้อมทดสอบ LINE Integration แล้ว!**

---

## 💡 **Pro Tips:**

1. **Bookmark ngrok URL** - เพื่อไม่ต้องหา URL ใหม่
2. **ใช้ ngrok account** - ได้ session ที่ยาวขึ้น
3. **ทดสอบบนมือถือ** - เพื่อดู UX จริง
4. **Monitor network tab** - ดู API calls ผ่าน browser dev tools

**Happy Testing! 🚀**
