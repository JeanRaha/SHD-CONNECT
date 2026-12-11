
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();

            // Household membership
            $table->foreignId('household_id')
                ->constrained()
                ->restrictOnDelete();

            // Optional login account
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Personal information
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();

            // Family relationship
            $table->string('relationship_to_head')->nullable();

            // Vulnerability information
            $table->boolean('has_disability')->default(false);
            $table->text('vulnerability_notes')->nullable();

            // Record status
            $table->string('status')->default('active');

            // Consent and registration information
            $table->timestamp('consent_recorded_at')->nullable();
            $table->foreignId('registered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['household_id', 'status']);
            $table->index(['last_name', 'first_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};
