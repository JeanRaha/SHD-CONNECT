<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('beneficiary_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('emergency_report_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('from_organization_id')->constrained('organizations')->restrictOnDelete();
            $table->foreignId('to_organization_id')->constrained('organizations')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('purpose', 150);
            $table->text('minimal_information')->nullable();
            $table->string('status', 20)->default('proposed');
            $table->text('response')->nullable();
            $table->timestamp('transmitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['from_organization_id', 'to_organization_id', 'status']);
        });

        Schema::create('resource_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('unit', 30)->default('unit');
            $table->timestamps();
            $table->unique(['organization_id', 'name']);
        });

        Schema::create('resource_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('resource_category_id')->constrained()->cascadeOnDelete();
            $table->string('location')->nullable();
            $table->decimal('quantity', 12, 2)->default(0);
            $table->timestamps();
            $table->index(['organization_id', 'resource_category_id']);
        });

        Schema::create('resource_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('resource_stock_id')->constrained()->restrictOnDelete();
            $table->foreignId('intervention_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 20);
            $table->decimal('quantity', 12, 2);
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['organization_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resource_movements');
        Schema::dropIfExists('resource_stocks');
        Schema::dropIfExists('resource_categories');
        Schema::dropIfExists('referrals');
    }
};
