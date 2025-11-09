<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // เปลี่ยน arrival_time เป็น string เพื่อให้รับข้อมูลได้อย่างอิสระ
            $table->string('arrival_time', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // ย้อนกลับเป็น time column (ถ้าต้องการ rollback)
            $table->time('arrival_time')->nullable()->change();
        });
    }
};
