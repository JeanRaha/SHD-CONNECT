<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code', 20)->unique();
            $table->string('type', 40)->default('humanitarian');
            $table->string('country', 120)->default('RDC');
            $table->string('status', 20)->default('pending');
            $table->text('verification_notes')->nullable();
            $table->timestamps();
            $table->index(['status', 'country']);
        });

        Schema::create('organization_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 32);
            $table->string('status', 20)->default('active');
            $table->json('zone_scope')->nullable();
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();
            $table->unique(['organization_id', 'user_id']);
            $table->index(['user_id', 'status']);
        });

        Schema::table('households', function (Blueprint $table) {
            $table->foreignId('organization_id')->nullable()->after('created_by')
                ->constrained()->nullOnDelete();
        });
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->foreignId('organization_id')->nullable()->after('household_id')
                ->constrained()->nullOnDelete();
        });
        Schema::table('emergency_reports', function (Blueprint $table) {
            $table->foreignId('organization_id')->nullable()->after('reported_by')
                ->constrained()->nullOnDelete();
        });
        Schema::table('interventions', function (Blueprint $table) {
            $table->foreignId('organization_id')->nullable()->after('emergency_report_id')
                ->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        foreach (['interventions', 'emergency_reports', 'beneficiaries', 'households'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('organization_id');
            });
        }
        Schema::dropIfExists('organization_memberships');
        Schema::dropIfExists('organizations');
    }
};
