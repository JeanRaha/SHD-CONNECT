<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->string('reference', 40)->nullable()->unique()->after('household_id');
            $table->unsignedSmallInteger('approximate_age')->nullable()->after('date_of_birth');
            $table->string('verification_status', 32)->default('declared')->after('status');
            $table->text('declared_needs')->nullable()->after('verification_status');
            $table->timestamp('verified_at')->nullable()->after('declared_needs');
            $table->foreignId('verified_by')->nullable()->after('verified_at')
                ->constrained('users')->nullOnDelete();
            $table->index('verification_status');
        });
    }

    public function down(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropUnique(['reference']);
            $table->dropForeign(['verified_by']);
            $table->dropIndex(['verification_status']);
            $table->dropColumn([
                'reference',
                'approximate_age',
                'verification_status',
                'declared_needs',
                'verified_at',
                'verified_by',
            ]);
        });
    }
};
