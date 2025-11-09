# 🧪 วิธีทดสอบระบบ LINE Flex Message

## ✅ **ขั้นตอนการทดสอบแบบละเอียด**

### 🔧 **1. เตรียมความพร้อม**

#### ตรวจสอบการติดตั้ง:
```bash
# ไปที่โฟลเดอร์โปรเจค
cd c:\xampp\htdocs\cafe

# ตรวจสอบว่า LINE SDK ติดตั้งแล้ว
composer show linecorp/line-bot-sdk

# ถ้ายังไม่มี ให้ติดตั้ง
composer require linecorp/line-bot-sdk
composer dump-autoload
```

#### ตั้งค่า .env:
```bash  
# คัดลอกและแก้ไขไฟล์ .env
copy .env.line.example .env
# แก้ไขค่า LINE ให้ถูกต้อง
```

#### Clear Cache:
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

---

### 👤 **2. ทดสอบการเชื่อมต่อ LINE Login**

#### ขั้นตอนที่ 1: เข้าสู่ระบบ
1. เปิด browser ไปที่: `http://localhost/cafe`
2. Login ด้วย Google หรือวิธีอื่น
3. ไปที่ Profile: `http://localhost/cafe/profile`

#### ขั้นตอนที่ 2: เชื่อมต่อ LINE
1. ถ้าเห็นปุ่ม **"เชื่อมต่อกับ LINE"** → กดปุ่ม
2. จะเปิดหน้า LINE OAuth → กด **"อนุญาต"**
3. กลับมาที่เว็บ → ต้องเห็นข้อมูล LINE Profile
4. มีปุ่ม **"ตัดการเชื่อมต่อ"** แทน

#### ⚠️ **ถ้ามี Error:**
```
Error: "Invalid client_id" 
→ ตรวจสอบ LINE_CLIENT_ID ในไฟล์ .env

Error: "Callback URL mismatch"
→ ตรวจสอบ LINE_REDIRECT_URI และ Callback URL ใน LINE Console
```

---

### 📱 **3. ทดสอบการส่ง Flex Message**

#### ขั้นตอนที่ 1: สร้างการจอง
1. ไปที่: `http://localhost/cafe/bookings/create`
2. กรอกข้อมูลครบถ้วน:
   - ชื่อโรงเรียน: `โรงเรียนทดสอบ`
   - เลือกจังหวัด, อำเภอ, ตำบล
   - ผู้ประสานงาน: `คุณทดสอบ`
   - เบอร์โทร: `0812345678`
   - วันที่จอง: (วันพรุ่งนี้)
   - เวลา: `09:00`
   - จำนวนนักเรียน: `30`
   - จำนวนครู: `3`

#### ขั้นตอนที่ 2: เลือกกิจกรรมและอาหาร
1. เลือกกิจกรรม 1-2 รายการ
2. ใส่จำนวนผู้เข้าร่วม
3. เลือกอาหาร 1-2 รายการ
4. ใส่จำนวน
5. กด **"จองเลย"**

#### ขั้นตอนที่ 3: ตรวจสอบผลลัพธ์
1. หน้าเว็บจะแสดง **"จองกิจกรรมสำเร็จ"**
2. ตรวจสอบ **LINE app** ต้องได้รับข้อความ Flex Message
3. ใน Flex Message ต้องมี:
   - 🎉 การจองสำเร็จ!
   - ข้อมูลโรงเรียน
   - วันที่และเวลา
   - จำนวนคน
   - รายการกิจกรรม
   - รายการอาหาร
   - ราคารวม
   - ปุ่ม "✏️ แก้ไขการจอง"

---

### ✏️ **4. ทดสอบการแก้ไขการจอง**

#### ทดสอบจาก LINE Message:
1. กดปุ่ม **"✏️ แก้ไขการจอง"** ใน LINE
2. ต้องเปิด browser ไปที่หน้าแก้ไข
3. URL จะเป็น: `http://localhost/cafe/bookings/{ID}`

#### ทดสอบจากเว็บ:
1. ไปที่: `http://localhost/cafe/profile/booking-history`
2. กดปุ่ม **"✏️"** ในแถวการจอง
3. หน้าแก้ไขจะเปิด

#### ทดสอบฟีเจอร์ในหน้าแก้ไข:
1. **เปลี่ยนจังหวัด** → อำเภอต้องเปลี่ยนตาม (AJAX)
2. **เปลี่ยนอำเภอ** → ตำบลต้องเปลี่ยนตาม (AJAX)
3. **เพิ่ม/ลดจำนวน** → ราคาต้องคำนวณใหม่
4. **กดบันทึก** → ต้องมี Sweet Alert ยืนยัน
5. **กด "ใช่, บันทึก"** → ต้องบันทึกสำเร็จ

---

### 🐛 **5. การแก้ไขปัญหาที่พบบ่อย**

#### ไม่ได้รับ LINE Message:
```bash
# 1. ตรวจสอบ log
Get-Content storage\logs\laravel.log -Tail 20

# 2. ตรวจสอบการตั้งค่า
php artisan tinker
>>> config('line.channel_access_token')
>>> config('line.channel_secret')

# 3. ทดสอบการเชื่อมต่อ
>>> $user = App\Models\User::first()
>>> $user->line_user_id
```

#### Error ใน Console:
- **"LINE Bot not configured"** → ตรวจสอบ .env
- **"Invalid access token"** → สร้าง token ใหม่ใน LINE Console
- **"User has no LINE ID"** → ต้องเชื่อมต่อ LINE ก่อน

#### JavaScript Error:
- **"Failed to fetch districts"** → ตรวจสอบ API routes
- **"Sweet Alert not defined"** → ตรวจสอบ CDN link
- **"Bootstrap Tooltip error"** → ตรวจสอบ Bootstrap version

---

### 📊 **6. ตรวจสอบ Database**

#### ตรวจสอบข้อมูล User:
```sql
SELECT id, name, email, line_user_id, line_display_name 
FROM users 
WHERE line_user_id IS NOT NULL;
```

#### ตรวจสอบข้อมูล Booking:
```sql  
SELECT id, school_name, booking_date, status, total_price
FROM bookings 
ORDER BY created_at DESC 
LIMIT 5;
```

#### ตรวจสอบ Activities และ Foods:
```sql
SELECT b.id, a.name as activity_name, ba.participant_count, ba.price
FROM bookings b
JOIN booking_activities ba ON b.id = ba.booking_id
JOIN activities a ON ba.activity_id = a.id
WHERE b.id = 1; -- เปลี่ยน ID ตามการจองที่ทดสอบ
```

---

### 🎯 **7. Checklist สำเร็จ**

- [ ] ติดตั้ง LINE Bot SDK สำเร็จ
- [ ] ตั้งค่า .env ครบถ้วน
- [ ] เชื่อมต่อ LINE Login ได้
- [ ] สร้างการจองสำเร็จ
- [ ] ได้รับ Flex Message ใน LINE
- [ ] กดปุ่มแก้ไขใน LINE ได้
- [ ] หน้าแก้ไขการจองทำงาน
- [ ] AJAX dropdown ทำงาน
- [ ] Sweet Alert แสดงผล
- [ ] บันทึกการเปลี่ยนแปลงได้

**🎉 เรียบร้อย! ระบบพร้อมใช้งาน Production**
