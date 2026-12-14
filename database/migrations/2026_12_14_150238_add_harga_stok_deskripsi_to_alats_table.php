<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            $table->decimal('harga', 15, 2)->nullable()->after('lokasi');
            $table->integer('stok')->default(0)->after('harga');
            $table->text('deskripsi')->nullable()->after('stok');
        });
    }

    public function down(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            $table->dropColumn(['harga', 'stok', 'deskripsi']);
        });
    }
};