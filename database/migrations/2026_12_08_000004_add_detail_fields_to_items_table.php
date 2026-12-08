<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (! Schema::hasColumn('items', 'location_detail')) {
                $table->string('location_detail', 150)->nullable()->after('location');
            }
            if (! Schema::hasColumn('items', 'photos')) {
                $table->json('photos')->nullable()->after('image');
            }
            if (! Schema::hasColumn('items', 'contact_type')) {
                $table->string('contact_type', 20)->nullable()->after('verification_answer');
            }
            if (! Schema::hasColumn('items', 'contact_value')) {
                $table->string('contact_value', 100)->nullable()->after('contact_type');
            }
            if (! Schema::hasColumn('items', 'pj_confirmed')) {
                $table->boolean('pj_confirmed')->default(false)->after('contact_value');
            }
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $columns = array_filter(
                ['location_detail', 'photos', 'contact_type', 'contact_value', 'pj_confirmed'],
                fn (string $col) => Schema::hasColumn('items', $col)
            );

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
