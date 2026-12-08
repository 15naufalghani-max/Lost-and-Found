<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            if (! Schema::hasColumn('claims', 'proof_images')) {
                $table->json('proof_images')->nullable()->after('proof_image');
            }
            if (! Schema::hasColumn('claims', 'contact_type')) {
                $table->string('contact_type', 20)->default('whatsapp')->after('notes');
            }
            if (! Schema::hasColumn('claims', 'contact_value')) {
                $table->string('contact_value', 100)->nullable()->after('contact_type');
            }
            if (! Schema::hasColumn('claims', 'reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->after('rejection_reason')
                    ->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('claims', 'picked_up_by')) {
                $table->foreignId('picked_up_by')->nullable()->after('picked_up_at')
                    ->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            if (Schema::hasColumn('claims', 'picked_up_by')) {
                $table->dropConstrainedForeignId('picked_up_by');
            }
            if (Schema::hasColumn('claims', 'reviewed_by')) {
                $table->dropConstrainedForeignId('reviewed_by');
            }

            $columns = array_filter(
                ['proof_images', 'contact_type', 'contact_value'],
                fn (string $col) => Schema::hasColumn('claims', $col)
            );

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};