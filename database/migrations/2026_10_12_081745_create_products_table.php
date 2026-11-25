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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('category');                    // 'precast' atau 'readymix'
            $table->string('name');                        // nama produk
            $table->string('slug')->unique();              // kode detail, cocok dengan id template: detail-{slug}
            $table->string('image');                       // nama file gambar di public/images
            $table->string('drive_url')->nullable();       // link Google Drive (boleh kosong)
            $table->unsignedSmallInteger('sort_order')->default(0);  // urutan tampil
            $table->timestamps();
        });
    }

    public function down()
{
    Schema::dropIfExists('products');
}
};
