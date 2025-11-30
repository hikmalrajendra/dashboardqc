<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('qc_logs', function (Blueprint $table) {
            $table->id();
            $table->string('batch_id');
            $table->decimal('kecerahan', 5, 2);
            $table->decimal('kekuatan_tarik', 5, 2);
            $table->decimal('kadar_air', 5, 2);
            $table->enum('status', ['PASSED', 'REJECTED']);
            $table->string('operator');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('qc_logs');
    }
};