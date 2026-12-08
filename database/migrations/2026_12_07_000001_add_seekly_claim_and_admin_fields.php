<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('student')->after('email')->index();
            }
        });

        Schema::table('claims', function (Blueprint $table) {
            if (! Schema::hasColumn('claims', 'claim_code')) {
                $table->string('claim_code', 20)->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('claims', 'notes')) {
                $table->text('notes')->nullable()->after('answer');
            }
            if (! Schema::hasColumn('claims', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
            if (! Schema::hasColumn('claims', 'picked_up_at')) {
                $table->timestamp('picked_up_at')->nullable()->after('reviewed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            $table->dropColumn(['claim_code', 'notes', 'rejection_reason', 'picked_up_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};