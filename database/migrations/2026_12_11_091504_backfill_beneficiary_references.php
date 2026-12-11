<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $beneficiaries = DB::table('beneficiaries')->whereNull('reference')->orderBy('id')->get(['id']);

        foreach ($beneficiaries as $beneficiary) {
            DB::table('beneficiaries')
                ->where('id', $beneficiary->id)
                ->update(['reference' => 'SHD-B-'.str_pad((string) $beneficiary->id, 10, '0', STR_PAD_LEFT)]);
        }
    }

    public function down(): void
    {
        // References are identifiers; preserve existing values on rollback.
    }
};
