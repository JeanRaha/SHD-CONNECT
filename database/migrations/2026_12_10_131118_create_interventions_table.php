<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('emergency_report_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('type', 50);
            $table->string('title', 150);
            $table->text('description')->nullable();

            $table->text('resources_provided')->nullable();

            $table->string('status', 30)->default('pending');
            $table->unsignedSmallInteger('people_assisted')->default(0);

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->text('outcome')->nullable();

            $table->timestamps();

            $table->index(['status', 'type']);
            $table->index('assigned_to');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
