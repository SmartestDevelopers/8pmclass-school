<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('students')) {
            Schema::create('students', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('student_name');
                $table->string('father_name')->nullable();
                $table->string('gender')->nullable();
                $table->string('contact_info')->nullable();
                $table->date('enrollment_date')->nullable();
                $table->string('class_name')->nullable();
                $table->string('section')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
}

