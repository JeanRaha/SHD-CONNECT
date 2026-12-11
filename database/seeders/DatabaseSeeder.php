<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Household;
use App\Models\Beneficiary;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new \RuntimeException('Les données de démonstration ne peuvent pas être chargées en production.');
        }
        $demoPassword = 'demo-shd-2026';
        $accounts = [
            ['Population Démo', 'population@demo.shd', 'population'],
            ['Agent Terrain Démo', 'agent@demo.shd', 'field_agent'],
            ['Coordinateur Démo', 'coordinator@demo.shd', 'coordinator'],
            ['Analyste Démo', 'analyst@demo.shd', 'analyst'],
            ['Auditeur Démo', 'auditor@demo.shd', 'auditor'],
            ['Superviseur Démo', 'supervisor@demo.shd', 'supervisor'],
            ['Administrateur Démo', 'admin@demo.shd', 'system_admin'],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'email_verified_at' => now(), 'password' => $demoPassword]
            );
            $user->forceFill(['role' => $role])->save();
        }

        $population = User::where('email', 'population@demo.shd')->firstOrFail();
        $household = Household::firstOrCreate(
            ['reference' => 'SHD-2026-000001'],
            [
                'responsible_name' => 'Famille Démonstration Fictive',
                'contact_phone' => null,
                'country' => 'RDC',
                'province' => 'Nord-Kivu',
                'territory' => 'Goma',
                'locality' => 'Himbi',
                'current_locality' => 'Himbi',
                'registration_method' => 'self',
                'status' => 'active',
                'created_by' => $population->id,
            ]
        );

        $demoBeneficiary = Beneficiary::firstOrCreate(
            ['household_id' => $household->id, 'first_name' => 'Amani', 'last_name' => 'Demo'],
            [
                'date_of_birth' => '1994-04-12',
                'gender' => 'male',
                'relationship_to_head' => 'responsable',
                'has_disability' => false,
                'status' => 'active',
                'consent_recorded_at' => now(),
                'registered_by' => $population->id,
            ]
        );
        if (! $demoBeneficiary->reference) {
            $demoBeneficiary->update([
                'reference' => 'SHD-B-'.str_pad((string) $demoBeneficiary->id, 10, '0', STR_PAD_LEFT),
            ]);
        }
    }
}
