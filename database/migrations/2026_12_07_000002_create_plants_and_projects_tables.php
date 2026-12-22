<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lokasi plant + kantor pusat (data peta Leaflet).
        // category_id: readymix -> plant readymix, precast -> plant precast, NULL -> kantor pusat.
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('kode')->nullable();               // mis. SI / PR dari lembar daftar plant
            $table->string('name');
            $table->boolean('is_head_office')->default(false);
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Proyek referensi (carousel "Proyek Kami")
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('external_id')->nullable()->unique(); // id di semenindogreen.co.id/portfolio/{id}
            $table->string('name');
            $table->string('city')->nullable();
            $table->string('type');                // Jalan, Bendungan, ...
            $table->string('image');
            $table->string('pemilik')->nullable();
            $table->string('lingkup')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Produk apa yang dipakai di proyek mana (many-to-many)
        Schema::create('product_project', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();

            $table->primary(['product_id', 'project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_project');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('plants');
    }
};
