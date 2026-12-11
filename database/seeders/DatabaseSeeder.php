<?php

namespace Database\Seeders;

use App\Models\Beneficiary;
use App\Models\Household;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\ResourceCategory;
use App\Models\ResourceStock;
use App\Models\User;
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
            ['Administrateur Organisation Démo', 'org.admin@demo.shd', 'organization_admin'],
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

        $organization = Organization::firstOrCreate(
            ['slug' => 'dream-tech-humanitaire-demo'],
            [
                'name' => 'Organisation Humanitaire Démo',
                'code' => 'ORG-DEMO-001',
                'type' => 'humanitarian',
                'country' => 'RDC',
                'status' => 'verified',
                'verification_notes' => 'Fictive — utilisée uniquement pour la démonstration.',
            ],
        );

        $orgAdmin = User::where('email', 'org.admin@demo.shd')->firstOrFail();
        OrganizationMembership::updateOrCreate(
            ['organization_id' => $organization->id, 'user_id' => $orgAdmin->id],
            ['role' => 'organization_admin', 'status' => 'active', 'joined_at' => now()],
        );

        $category = ResourceCategory::firstOrCreate(
            ['organization_id' => $organization->id, 'name' => 'Kit alimentaire fictif'],
            ['unit' => 'kits'],
        );
        ResourceStock::firstOrCreate(
            ['organization_id' => $organization->id, 'resource_category_id' => $category->id, 'location' => 'Dépôt fictif Goma'],
            ['quantity' => 25],
        );
    }
}
