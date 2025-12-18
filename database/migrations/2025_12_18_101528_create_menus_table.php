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
        Schema::create('menus', function (Blueprint $table) {
        $table->id();
        // Foreign Key ke tabel restorans
        // constrained() otomatis mencari tabel 'restorans' berdasarkan nama model/tabel
        $table->foreignId('restoran_id')->constrained('restorans')->onDelete('cascade'); 
        
        $table->string('nama');
        $table->integer('harga');
        $table->integer('jumlah'); // Stok
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
