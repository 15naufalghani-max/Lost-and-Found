<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('found_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('found_location', 150);
            $table->date('found_at');
            $table->text('description');
            $table->json('photos')->nullable();
            $table->string('contact_type', 20)->default('whatsapp');
            $table->string('contact_value', 100);
            $table->boolean('pj_confirmed')->default(true);
            $table->string('status', 20)->default('pending')->index();
            $table->foreignId('matched_item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->timestamps();

            $table->index(['item_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('found_responses');
    }
};
