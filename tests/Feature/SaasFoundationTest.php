<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\ResourceCategory;
use App\Models\ResourceStock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaasFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_organization_admin_can_create_organization(): void
    {
        $admin = User::factory()->create(['role' => 'organization_admin']);

        $this->actingAs($admin)->post(route('organizations.store'), [
            'name' => 'Organisation Fictive',
            'type' => 'humanitarian',
            'country' => 'RDC',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('organizations', [
            'name' => 'Organisation Fictive',
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('organization_memberships', [
            'user_id' => $admin->id,
            'role' => 'organization_admin',
        ]);
    }

    public function test_population_cannot_create_organization(): void
    {
        $population = User::factory()->create(['role' => 'population']);

        $this->actingAs($population)->post(route('organizations.store'), [
            'name' => 'Tentative Fictive',
            'type' => 'humanitarian',
            'country' => 'RDC',
        ])->assertForbidden();
    }

    public function test_need_assessment_can_be_created_and_distinguishes_source(): void
    {
        $coordinator = User::factory()->create(['role' => 'coordinator']);

        $this->actingAs($coordinator)->post(route('needs.store'), [
            'category' => 'water_sanitation',
            'source' => 'verified',
            'priority' => 'high',
            'details' => 'Besoin fictif vérifié',
            'status' => 'pending',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('needs_assessments', [
            'category' => 'water_sanitation',
            'source' => 'verified',
            'priority' => 'high',
        ]);
    }

    public function test_resource_stock_prevents_oversized_exit(): void
    {
        $agent = User::factory()->create(['role' => 'field_agent']);
        $organization = Organization::create([
            'name' => 'Organisation Test',
            'slug' => 'organisation-test',
            'code' => 'ORG-TEST',
            'type' => 'humanitarian',
            'country' => 'RDC',
            'status' => 'verified',
        ]);
        $category = ResourceCategory::create([
            'organization_id' => $organization->id,
            'name' => 'Test',
            'unit' => 'kits',
        ]);
        $stock = ResourceStock::create([
            'organization_id' => $organization->id,
            'resource_category_id' => $category->id,
            'location' => 'Test',
            'quantity' => 5,
        ]);

        $this->actingAs($agent)->post(route('resources.movements.store'), [
            'resource_stock_id' => $stock->id,
            'type' => 'distribution',
            'quantity' => 10,
            'note' => 'Test stock insuffisant',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors();

        $this->assertDatabaseHas('resource_stocks', [
            'id' => $stock->id,
            'quantity' => 5,
        ]);
    }
}
