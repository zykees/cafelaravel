# 🔧 PowerShell Script สำหรับอัพเดท .env กับ ngrok URL

param(
    [Parameter(Mandatory=$true)]
    [string]$NgrokUrl
)

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "   🔧 อัพเดท .env กับ ngrok URL" -ForegroundColor Green  
Write-Host "========================================" -ForegroundColor Green
Write-Host ""

# ตรวจสอบ URL format
if (-not $NgrokUrl.StartsWith("https://") -and -not $NgrokUrl.StartsWith("http://")) {
    Write-Host "❌ URL ต้องเริ่มต้นด้วย https:// หรือ http://" -ForegroundColor Red
    exit 1
}

# ลบ trailing slash
$NgrokUrl = $NgrokUrl.TrimEnd('/')

# ตรวจสอบไฟล์ .env
$envFile = "c:\xampp\htdocs\cafe\.env"
if (-not (Test-Path $envFile)) {
    Write-Host "❌ ไม่พบไฟล์ .env ที่: $envFile" -ForegroundColor Red
    Write-Host "💡 กรุณาสร้างไฟล์ .env จาก .env.example" -ForegroundColor Yellow
    exit 1
}

Write-Host "📝 อัพเดทไฟล์ .env..." -ForegroundColor Yellow

# อ่านไฟล์ .env
$envContent = Get-Content $envFile

# อัพเดทค่าต่างๆ
$envContent = $envContent -replace "^APP_URL=.*", "APP_URL=$NgrokUrl"
$envContent = $envContent -replace "^LINE_REDIRECT_URI=.*", "LINE_REDIRECT_URI=$NgrokUrl/line/callback"

# ถ้าไม่มี config ให้เพิ่ม
if (-not ($envContent -match "^APP_URL=")) {
    $envContent += "APP_URL=$NgrokUrl"
}
if (-not ($envContent -match "^LINE_REDIRECT_URI=")) {
    $envContent += "LINE_REDIRECT_URI=$NgrokUrl/line/callback"
}

# เขียนกลับไฟล์
$envContent | Set-Content $envFile -Encoding UTF8

Write-Host "✅ อัพเดท .env สำเร็จ!" -ForegroundColor Green
Write-Host ""
Write-Host "📋 ค่าที่อัพเดท:" -ForegroundColor Cyan
Write-Host "   APP_URL=$NgrokUrl" -ForegroundColor White
Write-Host "   LINE_REDIRECT_URI=$NgrokUrl/line/callback" -ForegroundColor White
Write-Host ""

# Clear Laravel cache
Write-Host "🔄 Clear Laravel Cache..." -ForegroundColor Yellow
Set-Location "c:\xampp\htdocs\cafe"

try {
    php artisan config:clear | Out-Null
    php artisan cache:clear | Out-Null
    php artisan route:clear | Out-Null
    Write-Host "✅ Cache cleared!" -ForegroundColor Green
} catch {
    Write-Host "⚠️  ไม่สามารถ clear cache ได้ กรุณารันใน Laravel directory" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "🎯 ขั้นตอนต่อไป:" -ForegroundColor Green
Write-Host "   1. ไปที่ LINE Developer Console" -ForegroundColor White
Write-Host "   2. อัพเดท Callback URL เป็น: $NgrokUrl/line/callback" -ForegroundColor White  
Write-Host "   3. ทดสอบเว็บไซต์ที่: $NgrokUrl" -ForegroundColor White
Write-Host ""

# เปิด browser (optional)
$response = Read-Host "🌐 ต้องการเปิด browser ไปที่ $NgrokUrl หรือไม่? (y/n)"
if ($response -eq "y" -or $response -eq "Y") {
    Start-Process $NgrokUrl
}

Write-Host "🎉 เรียบร้อย!" -ForegroundColor Green
