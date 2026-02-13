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
        Schema::create('point_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->foreignId('source_customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->unsignedInteger('level');
            $table->unsignedInteger('points');

            $table->timestamps();

            $table->unique(
            ['customer_id', 'source_customer_id', 'level'],
            'point_logs_unique_distribution'
           );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('point_logs');
    }
};
