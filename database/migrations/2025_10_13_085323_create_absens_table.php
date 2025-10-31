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
    Schema::create('absens', function (Blueprint $table) {
        $table->id();
        $table->string('nip');
        $table->string('nama_lokasi');
        $table->string('mode');
        $table->string('jenis_geotagging');
        $table->string('latitude');
        $table->string('longitude');
        $table->text('alamat');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absens');
    }
};
