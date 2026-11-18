<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up(): void
{
    Schema::create('events', function (Blueprint $table) {
        $table->increments('id');
        $table->string('nama', 255);
        $table->text('deskripsi')->nullable();
        $table->string('kategori', 100)->nullable();
        $table->text('silabus')->nullable();
        $table->integer('durasi')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
