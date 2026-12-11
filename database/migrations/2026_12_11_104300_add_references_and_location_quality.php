<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emergency_reports', function (Blueprint $table) {
            $table->string('reference', 40)->nullable()->unique()->after('id');
            $table->unsignedSmallInteger('location_precision_m')->nullable()->after('location_source');
        });
        Schema::table('interventions', function (Blueprint $table) {
            $table->string('reference', 40)->nullable()->unique()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('interventions', function (Blueprint $table) {
            $table->dropUnique(['reference']);
            $table->dropColumn('reference');
        });
        Schema::table('emergency_reports', function (Blueprint $table) {
            $table->dropUnique(['reference']);
            $table->dropColumn(['reference', 'location_precision_m']);
        });
    }
};
