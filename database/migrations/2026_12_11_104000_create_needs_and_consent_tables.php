<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('needs_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('beneficiary_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('emergency_report_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('assessed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category', 40);
            $table->string('source', 20)->default('declared');
            $table->string('priority', 20)->default('medium');
            $table->text('details')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamp('assessed_at')->nullable();
            $table->timestamps();
            $table->index(['category', 'priority', 'status']);
        });

        Schema::create('consent_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficiary_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('household_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('purpose', 120);
            $table->string('basis', 40)->default('consent');
            $table->string('status', 20)->default('given');
            $table->string('language', 20)->default('fr');
            $table->string('information_version', 40)->nullable();
            $table->timestamp('given_at')->nullable();
            $table->timestamp('withdrawn_at')->nullable();
            $table->timestamps();
            $table->index(['purpose', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consent_records');
        Schema::dropIfExists('needs_assessments');
    }
};
