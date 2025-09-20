<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('apel_mingguans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('keterangan');
            $table->string('alasan')->nullable();
            $table->date('tanggal');
            $table->time('jam');
            $table->string('hari');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apel_mingguans');
    }
};
