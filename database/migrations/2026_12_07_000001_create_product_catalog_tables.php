<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Kategori utama: readymix / precast
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 2) Kelompok aplikasi (fondasi, jembatan, ...) -> milik satu kategori
        Schema::create('product_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('slug');
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['category_id', 'slug']);
        });

        // 3) Produk: tambah kolom FK ke tabel products yang sudah ada.
        //    Kolom lama (category, group, detail) SENGAJA dibiarkan dulu supaya view lama tidak rusak.
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('id')
                ->constrained('categories')->restrictOnDelete();
            $table->foreignId('product_group_id')->nullable()->after('category_id')
                ->constrained('product_groups')->nullOnDelete();
            $table->string('tagline')->nullable()->after('name');
            $table->text('intro')->nullable()->after('tagline');
        });

        // 4) Isi detail produk (satu produk punya banyak baris)
        Schema::create('product_benefits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('title');
            $table->text('text');
            $table->unsignedSmallInteger('sort_order')->default(0);
        });

        Schema::create('product_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
        });

        Schema::create('product_highlights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('text');
            $table->unsignedSmallInteger('sort_order')->default(0);
        });

        // 5) Standar (SNI, AASHTO, ...) -> satu standar dipakai banyak produk (many-to-many)
        Schema::create('standards', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('product_standard', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('standard_id')->constrained('standards')->cascadeOnDelete();

            $table->primary(['product_id', 'standard_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_standard');
        Schema::dropIfExists('standards');
        Schema::dropIfExists('product_highlights');
        Schema::dropIfExists('product_applications');
        Schema::dropIfExists('product_benefits');

        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_group_id');
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn(['tagline', 'intro']);
        });

        Schema::dropIfExists('product_groups');
        Schema::dropIfExists('categories');
    }
};
