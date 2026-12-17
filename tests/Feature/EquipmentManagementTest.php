<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $equipment = Equipment::factory()->create();

        $this->get('/equipments')->assertRedirect('/login');
        $this->get('/equipments/create')->assertRedirect('/login');
        $this->post('/equipments', [])->assertRedirect('/login');
        $this->get("/equipments/{$equipment->id}/edit")->assertRedirect('/login');
        $this->put("/equipments/{$equipment->id}", [])->assertRedirect('/login');
        $this->delete("/equipments/{$equipment->id}")->assertRedirect('/login');
    }

    public function test_viewer_can_view_equipment_index_page(): void
    {
        $viewer = User::factory()->viewer()->create();

        $response = $this->actingAs($viewer)->get('/equipments');

        $response->assertOk();
        $response->assertSee('Daftar Peralatan Kantor');
    }

    public function test_viewer_cannot_modify_equipment_via_backend(): void
    {
        $viewer = User::factory()->viewer()->create();
        $category = Category::factory()->create();
        $equipment = Equipment::factory()->create([
            'code' => 'ELK-100',
            'name' => 'Laptop Kantor',
            'category_id' => $category->id,
            'status' => Equipment::STATUS_ACTIVE,
        ]);

        $this->actingAs($viewer)
            ->get('/equipments/create')
            ->assertForbidden();

        $this->actingAs($viewer)
            ->post('/equipments', [
                'code' => 'ELK-101',
                'name' => 'Printer Baru',
                'category_id' => $category->id,
                'status' => Equipment::STATUS_ACTIVE,
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('equipments', ['code' => 'ELK-101']);

        $this->actingAs($viewer)
            ->get("/equipments/{$equipment->id}/edit")
            ->assertForbidden();

        $this->actingAs($viewer)
            ->put("/equipments/{$equipment->id}", [
                'code' => 'ELK-100',
                'name' => 'Diubah Viewer',
                'category_id' => $category->id,
                'status' => Equipment::STATUS_INACTIVE,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('equipments', [
            'id' => $equipment->id,
            'name' => 'Laptop Kantor',
            'status' => Equipment::STATUS_ACTIVE,
        ]);

        $this->actingAs($viewer)
            ->delete("/equipments/{$equipment->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('equipments', ['id' => $equipment->id]);
    }

    public function test_admin_cannot_create_equipment_with_duplicate_code(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        Equipment::factory()->create([
            'code' => 'ELK-001',
            'name' => 'Laptop ThinkPad',
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($admin)
            ->from('/equipments/create')
            ->post('/equipments', [
                'code' => 'ELK-001',
                'name' => 'Monitor Duplikat',
                'category_id' => $category->id,
                'status' => Equipment::STATUS_ACTIVE,
            ]);

        $response->assertRedirect('/equipments/create');
        $response->assertSessionHasErrors(['code']);
        $this->assertDatabaseCount('equipments', 1);
    }

    public function test_admin_can_update_equipment_without_changing_code(): void
    {
        $admin = User::factory()->admin()->create();
        $oldCategory = Category::factory()->create(['name' => 'Elektronik']);
        $newCategory = Category::factory()->create(['name' => 'Furnitur']);

        $equipment = Equipment::factory()->create([
            'code' => 'ELK-001',
            'name' => 'Laptop Lama',
            'category_id' => $oldCategory->id,
            'status' => Equipment::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($admin)
            ->from("/equipments/{$equipment->id}/edit")
            ->put("/equipments/{$equipment->id}", [
                'code' => 'ELK-001',
                'name' => 'Laptop Diperbarui',
                'category_id' => $newCategory->id,
                'status' => Equipment::STATUS_INACTIVE,
            ]);

        $response->assertRedirect('/equipments');
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('equipments', [
            'id' => $equipment->id,
            'code' => 'ELK-001',
            'name' => 'Laptop Diperbarui',
            'category_id' => $newCategory->id,
            'status' => Equipment::STATUS_INACTIVE,
        ]);
    }

    public function test_admin_cannot_update_equipment_with_another_equipments_code(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $first = Equipment::factory()->create(['code' => 'ELK-001', 'category_id' => $category->id]);
        $second = Equipment::factory()->create(['code' => 'ELK-002', 'category_id' => $category->id]);

        $response = $this->actingAs($admin)
            ->from("/equipments/{$second->id}/edit")
            ->put("/equipments/{$second->id}", [
                'code' => 'ELK-001',
                'name' => $second->name,
                'category_id' => $category->id,
                'status' => Equipment::STATUS_ACTIVE,
            ]);

        $response->assertRedirect("/equipments/{$second->id}/edit");
        $response->assertSessionHasErrors(['code']);
        $this->assertDatabaseHas('equipments', ['id' => $first->id, 'code' => 'ELK-001']);
        $this->assertDatabaseHas('equipments', ['id' => $second->id, 'code' => 'ELK-002']);
    }

    public function test_admin_can_create_and_delete_equipment(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $createResponse = $this->actingAs($admin)->post('/equipments', [
            'code' => 'FRN-010',
            'name' => 'Meja Kerja Standing',
            'category_id' => $category->id,
            'status' => Equipment::STATUS_ACTIVE,
        ]);

        $createResponse->assertRedirect('/equipments');
        $this->assertDatabaseHas('equipments', [
            'code' => 'FRN-010',
            'name' => 'Meja Kerja Standing',
        ]);

        $equipment = Equipment::where('code', 'FRN-010')->firstOrFail();

        $deleteResponse = $this->actingAs($admin)->delete("/equipments/{$equipment->id}");

        $deleteResponse->assertRedirect('/equipments');
        $this->assertDatabaseMissing('equipments', ['id' => $equipment->id]);
    }

    public function test_equipment_validation_rejects_missing_required_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from('/equipments/create')
            ->post('/equipments', [
                'code' => '',
                'name' => '',
                'category_id' => '',
                'status' => 'invalid',
            ]);

        $response->assertRedirect('/equipments/create');
        $response->assertSessionHasErrors(['code', 'name', 'category_id', 'status']);
    }
}
