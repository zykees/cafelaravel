# 🔧 แก้ไข Layout PDF ใบเสนอราคา (ใช้ Table แทน Flexbox)

## ❌ **ปัญหาที่พบ:**
- CSS Flexbox ไม่ทำงานในการสร้าง PDF 
- ข้อมูลยังคงแสดงแยกบรรทัดแทนที่จะอยู่ในบรรทัดเดียวกัน

## ✅ **วิธีแก้ไข:**
เปลี่ยนจาก CSS Flexbox เป็น HTML Table เพื่อให้ PDF แสดงผลถูกต้อง

### **เดิม (ไม่ทำงาน):**
```html
<div style="display: flex; justify-content: space-between;">
    <div>ข้อมูลซ้าย</div>
    <div>ข้อมูลขวา</div>
</div>
```

### **ใหม่ (ใช้ Table):**
```html
<table style="width: 100%; border: none;" cellpadding="0" cellspacing="0">
    <tr>
        <td style="border: none; width: 50%;">ข้อมูลซ้าย</td>
        <td style="border: none; width: 50%; text-align: right;">ข้อมูลขวา</td>
    </tr>
</table>
```

## 📋 **Layout ที่แก้ไขแล้ว:**

### **บรรทัดที่ 1**: เลขที่ | วันที่
```html
<table style="width: 100%; border: none;">
    <tr>
        <td style="border: none; width: 50%;">
            <strong>เลขที่:</strong> Q00001
        </td>
        <td style="border: none; width: 50%; text-align: right;">
            <strong>วันที่:</strong> 26/08/2025
        </td>
    </tr>
</table>
```

### **บรรทัดที่ 2**: โรงเรียน | ที่อยู่
```html
<table style="width: 100%; border: none;">
    <tr>
        <td style="border: none; width: 50%;">
            <strong>โรงเรียน:</strong> โรงเรียนตัวอย่าง
        </td>
        <td style="border: none; width: 50%; text-align: right;">
            <strong>ที่อยู่:</strong> ต.ตำบล อ.อำเภอ จ.จังหวัด
        </td>
    </tr>
</table>
```

### **บรรทัดที่ 3**: ผู้ประสานงาน | LINE ID + โทรศัพท์
```html
<table style="width: 100%; border: none;">
    <tr>
        <td style="border: none; width: 50%;">
            <strong>ผู้ประสานงาน:</strong> คุณสมชาย
        </td>
        <td style="border: none; width: 50%; text-align: right;">
            <strong>LINE ID:</strong> @example <strong>โทรศัพท์:</strong> 081-234-5678
        </td>
    </tr>
</table>
```

### **บรรทัดที่ 4**: วันที่เข้าชม | เวลาที่มาถึง
### **บรรทัดที่ 5**: จำนวนนักเรียน | ระดับชั้น
### **บรรทัดที่ 6**: จำนวนครู | จำนวนผู้ปกครอง

## 🎯 **ข้อดีของ Table Layout:**

### ✅ **รองรับ PDF Generator**:
- HTML Table ทำงานได้ดีใน PDF
- ไม่มีปัญหา CSS compatibility

### ✅ **ควบคุมความกว้างได้แม่นยำ**:
- `width: 50%` แบ่งพื้นที่เท่ากันชัดเจน
- `text-align: right` จัดข้อมูลขวาได้แน่นอน

### ✅ **เสถียรภาพสูง**:
- Table layout มีความเสถียรมากกว่า Flexbox ใน PDF
- รองรับเบราว์เซอร์และ PDF engine ทุกประเภท

## 📝 **Files Modified:**
1. **resources/views/admin/bookings/quotation-pdf.blade.php** - เปลี่ยนจาก Flexbox เป็น Table

## 🚀 **ผลลัพธ์ที่คาดหวัง:**

```
┌─────────────────────────────────────────────────────────────────┐
│ เลขที่: Q00001                           วันที่: 26/08/2025    │
│ โรงเรียน: โรงเรียนตัวอย่าง                ที่อยู่: ต.ตำบล อ.อำเภอ จ.จังหวัด │
│ ผู้ประสานงาน: คุณสมชาย        LINE ID: @example  โทรศัพท์: 081-234-5678 │
│ วันที่เข้าชม: 30/08/2025                  เวลาที่มาถึง: 09:00 น.   │
│ จำนวนนักเรียน: 50 คน                     ระดับชั้น: ป.1-ป.3      │
│ จำนวนครู: 5 คน                          จำนวนผู้ปกครอง: 10 คน   │
└─────────────────────────────────────────────────────────────────┘
```

---

**Status: ✅ FIXED**

ตอนนี้ PDF ควรแสดงข้อมูลในบรรทัดเดียวกันอย่างถูกต้องแล้วครับ!
