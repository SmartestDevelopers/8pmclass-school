<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVersionAndSoftdeletesToClasses extends Migration
{
    public function up()
    {
        Schema::table('classes', function (Blueprint $table) {
            if (!Schema::hasColumn('classes', 'version')) {
                $table->unsignedInteger('version')->default(1);
            }
            if (!Schema::hasColumn('classes', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down()
    {
        Schema::table('classes', function (Blueprint $table) {
            if (Schema::hasColumn('classes', 'version')) {
                $table->dropColumn('version');
            }
            if (Schema::hasColumn('classes', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
}

