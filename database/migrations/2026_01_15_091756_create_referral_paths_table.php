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
        Schema::create('referral_paths', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ancestor_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->foreignId('descendant_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->unsignedInteger('level');

            $table->unique(['ancestor_id', 'descendant_id']);

            $table->index('ancestor_id');
            $table->index('descendant_id');
            $table->index('level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_paths');
    }
};