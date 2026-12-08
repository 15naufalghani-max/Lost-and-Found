<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'username')) {
                $table->string('username', 50)->nullable()->unique()->after('name');
            }
            if (! Schema::hasColumn('users', 'program_studi')) {
                $table->string('program_studi', 100)->nullable()->after('nim');
            }
            if (! Schema::hasColumn('users', 'whatsapp')) {
                $table->string('whatsapp', 30)->nullable()->after('email');
            }
            if (! Schema::hasColumn('users', 'line_id')) {
                $table->string('line_id', 60)->nullable()->after('whatsapp');
            }
            if (! Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('line_id');
            }
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                $table->dropUnique(['username']);
            }

            $columns = array_values(array_filter(
                ['username', 'program_studi', 'whatsapp', 'line_id', 'avatar'],
                fn (string $col) => Schema::hasColumn('users', $col)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
