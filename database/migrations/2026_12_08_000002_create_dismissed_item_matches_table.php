<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('dismissed_item_matches')) {
            Schema::create('dismissed_item_matches', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('lost_item_id')->constrained('items')->cascadeOnDelete();
                $table->foreignId('found_item_id')->constrained('items')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['user_id', 'lost_item_id', 'found_item_id'], 'dismissed_match_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dismissed_item_matches');
    }
};