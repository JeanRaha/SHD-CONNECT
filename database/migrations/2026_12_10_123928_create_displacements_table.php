<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('displacements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('household_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('origin_province', 120)->nullable();
            $table->string('origin_territory', 120)->nullable();
            $table->string('origin_locality', 150);

            $table->string('destination_province', 120)->nullable();
            $table->string('destination_territory', 120)->nullable();
            $table->string('destination_locality', 150);

            $table->date('displacement_date');

            $table->unsignedSmallInteger('people_affected');

            $table->string('status', 32)->default('displaced');

            $table->text('priority_needs')->nullable();
            $table->text('reason')->nullable();

            $table->foreignId('reported_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['household_id', 'status']);
            $table->index('displacement_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('displacements');
    }
};
