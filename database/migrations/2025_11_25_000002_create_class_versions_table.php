<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClassVersionsTable extends Migration
{
    public function up()
    {
        Schema::create('class_versions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedInteger('version_number');
            $table->string('class_name');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->index(['class_id', 'version_number']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('class_versions');
    }
}

