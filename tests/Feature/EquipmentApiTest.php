<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EquipmentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_api_request_is_rejected_with_401(): void
    {
        $response = $this->get('/api/equipments');

        $response->assertUnauthorized();
        $response->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_authenticated_viewer_can_fetch_equipment_list_via_api(): void
    {
        $viewer = User::factory()->viewer()->create();
        $category = Category::factory()->create(['name' => 'Elektronik']);
        Equipment::factory()->create([
            'code' => 'ELK-001',
            'name' => 'Monitor LED',
            'category_id' => $category->id,
            'status' => Equipment::STATUS_ACTIVE,
        ]);

        Sanctum::actingAs($viewer);

        $response = $this->getJson('/api/equipments');

        $response->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.code', 'ELK-001')
            ->assertJsonPath('data.0.name', 'Monitor LED')
            ->assertJsonPath('data.0.category_name', 'Elektronik')
            ->assertJsonPath('data.0.status', 'aktif');
    }

    public function test_api_token_login_and_authenticated_equipment_fetch(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@katalog.test',
            'password' => 'password',
        ]);

        Equipment::factory()->count(2)->create();

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'admin@katalog.test',
            'password' => 'password',
        ]);

        $loginResponse->assertOk()->assertJsonStructure(['token', 'token_type', 'user']);
        $token = $loginResponse->json('token');

        $listResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/equipments');

        $listResponse->assertOk()->assertJsonPath('meta.total', 2);
        $this->assertNotNull($admin->tokens()->first());
    }
}
