<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('calc_history', function (Blueprint $table) {
            $table->id();

            $table->string('type'); // jenis perhitungan: impedansi, patch, refleksi, dll
            $table->json('input_data');  // input user
            $table->json('output_data'); // hasil perhitungan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calc_history');
    }
};
