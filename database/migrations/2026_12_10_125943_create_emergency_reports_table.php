<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('household_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('beneficiary_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('reported_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('category', 50);
            $table->string('title', 150);
            $table->text('description')->nullable();

            $table->string('priority', 20)->default('medium');

            $table->string('status', 30)->default('submitted');

            $table->string('province', 120)->nullable();
            $table->string('territory', 120)->nullable();
            $table->string('locality', 150)->nullable();

            $table->string('location_source', 30)->nullable();
            $table->timestamp('location_shared_at')->nullable();

            $table->timestamp('reported_at');

            $table->timestamps();

            $table->index(['status', 'priority']);
            $table->index(['category', 'reported_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_reports');
    }
};
