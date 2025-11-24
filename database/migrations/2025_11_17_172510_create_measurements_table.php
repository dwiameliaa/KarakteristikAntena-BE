<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('measurements', function (Blueprint $table) {
            $table->id();
            $table->string('filename')->nullable();
            $table->json('data')->nullable(); // simpan array angle/gain
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('measurements');
    }
};

