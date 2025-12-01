<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('adopsis', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('email');
        $table->text('alamat');
        $table->string('telepon');
        $table->string('hewan_nama');
        $table->unsignedInteger('hewan_id');
        $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adopsis');
    }
};
