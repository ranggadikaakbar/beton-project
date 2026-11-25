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
        Schema::table('products', function (Blueprint $table) {
            $table->string('group')->nullable()->after('category');   // kelompok buat filter, mis. 'fondasi'
            $table->json('detail')->nullable()->after('drive_url');    // isi popup detail (lead, spesifikasi, dst)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
           $table->dropColumn(['group', 'detail']);
        });
    }
};
