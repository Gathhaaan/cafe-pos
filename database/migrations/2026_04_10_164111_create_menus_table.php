<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id('id_menu');
            $table->foreignId('id_kategori')->references('id_kategori')->on('kategoris')->onDelete('restrict');
            $table->string('nama_menu');
            $table->integer('harga');
            $table->integer('stok');
            $table->enum('status_menu', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('menus');
    }
};