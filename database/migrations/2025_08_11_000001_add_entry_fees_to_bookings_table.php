<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('student_entry_fee', 10, 2)->default(0);
            $table->decimal('teacher_entry_fee', 10, 2)->default(0);
            $table->decimal('parent_entry_fee', 10, 2)->default(0);
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'student_entry_fee',
                'teacher_entry_fee',
                'parent_entry_fee'
            ]);
        });
    }
};
