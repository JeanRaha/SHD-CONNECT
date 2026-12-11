<?php

namespace Tests\Feature;

use App\Models\EmergencyReport;
use App\Models\Household;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\Beneficiary;
use App\Models\FastId;
use Tests\TestCase;

class HumanitarianWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_population_can_create_household_and_server_generates_reference(): void
    {
        $user = User::factory()->create(['role' => 'population']);

        $response = $this->actingAs($user)->post(route('household.store'), [
            'responsible_name' => 'Test Responsable',
            'country' => 'RDC',
            'province' => 'Nord-Kivu',
            'territory' => 'Goma',
            'locality' => 'Himbi',
        ]);

        $household = Household::first();
        $response->assertRedirect(route('household.show', $household));
        $this->assertMatchesRegularExpression('/^SHD-\d{4}-\d{6}$/', $household->reference);
        $this->assertSame($user->id, $household->created_by);
    }

    public function test_population_cannot_view_another_household(): void
    {
        $owner = User::factory()->create(['role' => 'population']);
        $other = User::factory()->create(['role' => 'population']);
        $household = Household::create([
            'reference' => 'SHD-2026-000001',
            'responsible_name' => 'Autre Famille',
            'country' => 'RDC',
            'province' => 'Nord-Kivu',
            'locality' => 'Goma',
            'created_by' => $owner->id,
        ]);

        $this->actingAs($other)
            ->get(route('household.show', $household))
            ->assertForbidden();
    }

    public function test_beneficiary_photo_upload_is_validated_and_stored(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'field_agent']);
        $household = Household::create([
            'reference' => 'SHD-2026-000002',
            'responsible_name' => 'Famille Fictive',
            'country' => 'RDC',
            'province' => 'Nord-Kivu',
            'locality' => 'Goma',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->post(route('beneficiary.store'), [
            'household_id' => $household->id,
            'first_name' => 'Fictive',
            'last_name' => 'Personne',
            'date_of_birth' => '2000-01-01',
            'gender' => 'female',
            'relationship_to_head' => 'sibling',
            'consent_recorded' => '1',
            'photo' => UploadedFile::fake()->image('portrait.jpg', 300, 300),
        ]);

        $response->assertSessionHasNoErrors();
        $beneficiary = $household->beneficiaries()->first();
        Storage::disk('public')->assertExists($beneficiary->photo_path);
    }

    public function test_population_can_report_an_emergency(): void
    {
        $user = User::factory()->create(['role' => 'population']);

        $response = $this->actingAs($user)->post(route('emergencyreport.store'), [
            'category' => 'food',
            'title' => 'Besoin alimentaire urgent',
            'description' => 'Situation fictive de test',
            'priority' => 'critical',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('emergency_reports', [
            'title' => 'Besoin alimentaire urgent',
            'reported_by' => $user->id,
            'status' => 'submitted',
        ]);
    }

    public function test_population_cannot_create_intervention(): void
    {
        $user = User::factory()->create(['role' => 'population']);
        $report = EmergencyReport::create([
            'category' => 'food',
            'title' => 'Besoin fictif',
            'priority' => 'medium',
            'status' => 'submitted',
            'reported_at' => now(),
            'reported_by' => $user->id,
        ]);

        $this->actingAs($user)->post(route('intervention.store'), [
            'emergency_report_id' => $report->id,
            'assigned_to' => $user->id,
            'type' => 'distribution',
            'title' => 'Tentative non autorisée',
        ])->assertForbidden();
    }

    public function test_beneficiary_has_server_generated_reference_and_fast_id(): void
    {
        $user = User::factory()->create(['role' => 'population']);
        $household = Household::create([
            'reference' => 'SHD-2026-000101',
            'responsible_name' => 'Famille Test',
            'country' => 'RDC',
            'province' => 'Nord-Kivu',
            'locality' => 'Goma',
            'created_by' => $user->id,
        ]);

        $this->actingAs($user)->post(route('beneficiary.store'), [
            'household_id' => $household->id,
            'first_name' => 'Jeanne',
            'last_name' => 'Test',
            'approximate_age' => 28,
            'declared_needs' => 'Aide fictive',
        ])->assertSessionHasNoErrors();

        $beneficiary = $household->beneficiaries()->first();
        $this->assertMatchesRegularExpression('/^SHD-B-[A-Z0-9]+$/', $beneficiary->reference);

        $response = $this->actingAs($user)->post(route('beneficiary.fast-id.generate', $beneficiary));
        $response->assertSessionHas('fast_id_token');
        $this->assertDatabaseHas('fast_ids', [
            'subject_type' => Beneficiary::class,
            'subject_id' => $beneficiary->id,
            'status' => 'active',
        ]);
    }

    public function test_only_authorized_role_can_verify_beneficiary(): void
    {
        $population = User::factory()->create(['role' => 'population']);
        $coordinator = User::factory()->create(['role' => 'coordinator']);
        $household = Household::create([
            'reference' => 'SHD-2026-000102',
            'responsible_name' => 'Famille Test',
            'country' => 'RDC',
            'province' => 'Nord-Kivu',
            'locality' => 'Goma',
            'created_by' => $population->id,
        ]);
        $beneficiary = Beneficiary::create([
            'household_id' => $household->id,
            'reference' => 'SHD-B-0000000102',
            'first_name' => 'Jean',
            'last_name' => 'Test',
            'status' => 'active',
            'verification_status' => 'declared',
        ]);

        $this->actingAs($population)->patch(route('beneficiary.update', $beneficiary), [
            'first_name' => 'Jean',
            'last_name' => 'Test',
            'status' => 'active',
            'verification_status' => 'verified',
        ])->assertForbidden();

        $this->actingAs($coordinator)->patch(route('beneficiary.update', $beneficiary), [
            'first_name' => 'Jean',
            'last_name' => 'Test',
            'status' => 'active',
            'verification_status' => 'verified',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('beneficiaries', [
            'id' => $beneficiary->id,
            'verification_status' => 'verified',
            'verified_by' => $coordinator->id,
        ]);
    }
}
