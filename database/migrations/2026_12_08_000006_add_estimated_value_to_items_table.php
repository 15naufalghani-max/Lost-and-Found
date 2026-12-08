<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Perkiraan nilai barang (Rupiah). Kolom numerik ini dipakai halaman Ringkasan
 * untuk agregat Eloquent avg(), min(), dan max().
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (! Schema::hasColumn('items', 'estimated_value')) {
                $table->unsignedInteger('estimated_value')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (Schema::hasColumn('items', 'estimated_value')) {
                $table->dropColumn('estimated_value');
            }
        });
    }
};
