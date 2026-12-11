<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('emergency_reports')->whereNull('reference')->orderBy('id')->get(['id']) as $report) {
            DB::table('emergency_reports')->where('id', $report->id)
                ->update(['reference' => 'SHD-R-'.str_pad((string) $report->id, 10, '0', STR_PAD_LEFT)]);
        }
        foreach (DB::table('interventions')->whereNull('reference')->orderBy('id')->get(['id']) as $intervention) {
            DB::table('interventions')->where('id', $intervention->id)
                ->update(['reference' => 'SHD-I-'.str_pad((string) $intervention->id, 10, '0', STR_PAD_LEFT)]);
        }
    }

    public function down(): void
    {
        // Preserve operational references on rollback.
    }
};
