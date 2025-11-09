<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHeroImageToAboutsTable extends Migration
{
    public function up()
    {
        Schema::table('abouts', function (Blueprint $table) {
            if (!Schema::hasColumn('abouts', 'hero_image')) {
                $table->string('hero_image')->nullable()->after('image');
            }
        });
    }

    public function down()
    {
        Schema::table('abouts', function (Blueprint $table) {
            if (Schema::hasColumn('abouts', 'hero_image')) {
                $table->dropColumn('hero_image');
            }
        });
    }
}
