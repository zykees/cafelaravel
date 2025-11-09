<!DOCTYPE html>
<html>
<head>
    <title>ทดสอบการเชื่อมต่อฐานข้อมูล</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
    </style>
</head>
<body>
    <h1>ทดสอบการเชื่อมต่อฐานข้อมูล</h1>
    
    <h2>ข้อมูลการเชื่อมต่อ:</h2>
    <p class="info">Database Host: {{ config('database.connections.mysql.host') }}</p>
    <p class="info">Database Port: {{ config('database.connections.mysql.port') }}</p>
    <p class="info">Database Name: {{ config('database.connections.mysql.database') }}</p>
    <p class="info">Database User: {{ config('database.connections.mysql.username') }}</p>
    
    <h2>ผลการทดสอบ:</h2>
    
    @php
        try {
            $connection = DB::connection();
            $pdo = $connection->getPdo();
            echo '<p class="success">✅ เชื่อมต่อฐานข้อมูลสำเร็จ!</p>';
            
            // ทดสอบ query
            $users = DB::table('users')->count();
            echo '<p class="success">✅ จำนวนผู้ใช้ในระบบ: ' . $users . ' คน</p>';
            
            $provinces = DB::table('provinces')->count();
            echo '<p class="success">✅ จำนวนจังหวัด: ' . $provinces . '</p>';
            
            $activities = DB::table('activities')->count();
            echo '<p class="success">✅ จำนวนกิจกรรม: ' . $activities . '</p>';
            
            $foods = DB::table('foods')->count();
            echo '<p class="success">✅ จำนวนรายการอาหาร: ' . $foods . '</p>';
            
        } catch (\Exception $e) {
            echo '<p class="error">❌ เชื่อมต่อฐานข้อมูลไม่สำเร็จ!</p>';
            echo '<p class="error">Error: ' . $e->getMessage() . '</p>';
        }
    @endphp
    
    <h2>การทดสอบ Model:</h2>
    
    @php
        try {
            $userCount = App\Models\User::count();
            echo '<p class="success">✅ User Model ทำงานได้: ' . $userCount . ' users</p>';
            
            $provinceCount = App\Models\Province::count();
            echo '<p class="success">✅ Province Model ทำงานได้: ' . $provinceCount . ' provinces</p>';
            
            $activityCount = App\Models\Activity::count();
            echo '<p class="success">✅ Activity Model ทำงานได้: ' . $activityCount . ' activities</p>';
            
        } catch (\Exception $e) {
            echo '<p class="error">❌ Model Error: ' . $e->getMessage() . '</p>';
        }
    @endphp
    
    <h2>การทดสอบ Auth:</h2>
    
    @php
        if (auth()->check()) {
            $user = auth()->user();
            echo '<p class="success">✅ ผู้ใช้ login แล้ว: ' . $user->name . ' (ID: ' . $user->id . ')</p>';
        } else {
            echo '<p class="error">❌ ยังไม่ได้ login</p>';
        }
    @endphp
    
    <hr>
    <p><a href="{{ route('bookings.create') }}">ไปหน้าจองกิจกรรม</a></p>
    <p><a href="{{ route('login') }}">ไปหน้า Login</a></p>
</body>
</html>
