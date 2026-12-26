<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_api_orders_request_is_rejected(): void
    {
        $this->getJson('/api/orders')->assertUnauthorized();
        $this->postJson('/api/orders', [])->assertUnauthorized();
    }

    public function test_user_can_authenticate_via_api_login_and_fetch_catalog(): void
    {
        User::factory()->create([
            'email' => 'apiuser@del.ac.id',
            'password' => bcrypt('secret123'),
        ]);

        $this->getJson('/api/catalog')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.max_weight_kg', 5)
            ->assertJsonStructure(['data' => ['operating_hours', 'issue_types', 'dormitories', 'clothing_categories']]);

        $this->postJson('/api/login', [
            'email' => 'apiuser@del.ac.id',
            'password' => 'secret123',
        ])->assertOk()
            ->assertJsonStructure(['data' => ['token', 'user' => ['id', 'email']]]);
    }

    public function test_student_api_only_sees_and_manages_own_orders(): void
    {
        $studentA = User::factory()->create(['is_admin' => false]);
        $studentB = User::factory()->create(['is_admin' => false]);

        $orderB = Order::create([
            'user_id' => $studentB->id,
            'customer_name' => $studentB->name,
            'dormitory' => 'Asrama Lovelace',
            'clothing_list' => '2 Kaos Oblong',
            'weight' => 0.6,
        ]);

        Sanctum::actingAs($studentA);

        $this->postJson('/api/orders', [
            'customer_name' => $studentA->name,
            'dormitory' => 'Asrama Nikola Tesla',
            'clothing_items' => ['kemeja_putih' => 2, 'celana_panjang' => 1],
            'weight' => 1.2,
        ])->assertCreated()
            ->assertJsonPath('data.status', 'Dijemput')
            ->assertJsonPath('data.user_id', $studentA->id);

        $this->getJson('/api/orders')
            ->assertOk()
            ->assertJsonPath('data.total', 1);

        $this->getJson("/api/orders/{$orderB->id}")->assertForbidden();
        $this->deleteJson("/api/orders/{$orderB->id}")->assertForbidden();
    }

    public function test_admin_api_can_view_all_orders_and_update_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $student = User::factory()->create(['is_admin' => false]);

        $order = Order::create([
            'user_id' => $student->id,
            'customer_name' => $student->name,
            'dormitory' => 'Asrama Marie Curie',
            'clothing_list' => '1 Jaket',
            'weight' => 0.9,
        ]);

        Sanctum::actingAs($admin);

        $this->getJson('/api/orders')
            ->assertOk()
            ->assertJsonPath('data.total', 1);

        $this->patchJson("/api/orders/{$order->id}", [
            'status' => 'Diantar',
            'status_note' => 'Sudah diantar ke lobby asrama jam 19:00',
        ])->assertOk()
            ->assertJsonPath('data.status', 'Diantar');
    }
}
