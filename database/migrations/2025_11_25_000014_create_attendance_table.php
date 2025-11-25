<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttendanceTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('attendance')) {
            Schema::create('attendance', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('student_id');
                $table->date('date');
                $table->string('status'); // present/absent
                $table->string('reason')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['student_id', 'date']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('attendance');
    }
}

