<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('fees')) {
            Schema::create('fees', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('student_id');
                $table->string('payment_period');
                $table->decimal('amount', 10, 2);
                $table->date('due_date')->nullable();
                $table->string('status')->default('unpaid');
                $table->string('receipt_number')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['student_id', 'payment_period']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('fees');
    }
}

