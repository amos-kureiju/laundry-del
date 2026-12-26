<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderIssue;
use App\Models\User;
use App\Notifications\OrderIssueReported;
use App\Notifications\OrderIssueResolved;
use App\Notifications\OrderStatusChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LaundryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_track_route_has_been_removed(): void
    {
        $this->get('/track')->assertNotFound();
    }

    public function test_student_can_create_order_with_16_category_builder_and_auto_h_plus_1_delivery(): void
    {
        $student = User::factory()->create([
            'is_admin' => false,
            'dormitory' => 'Asrama Nikola Tesla',
            'room_number' => '204A',
        ]);

        $response = $this->actingAs($student)->post(route('orders.store'), [
            'customer_name' => $student->name,
            'dormitory' => 'Asrama Nikola Tesla',
            'room_number' => '204A',
            'clothing_items' => [
                'kemeja_putih' => 2,
                'celana_panjang' => 1,
                'kaos_kaki' => 3,
            ],
            'notes' => 'Inisial B di kerah',
            'weight' => 1.5,
            'status' => 'Selesai', // Attempted escalation must be ignored
        ]);

        $order = Order::firstOrFail();

        $response->assertRedirect(route('orders.show', $order));
        $this->assertEquals('Dijemput', $order->status);
        $this->assertEquals(now()->addDay()->toDateString(), $order->expected_delivery_at->toDateString());
        $this->assertEquals(['kemeja_putih' => 2, 'celana_panjang' => 1, 'kaos_kaki' => 3], $order->clothing_items);
        $this->assertEquals(6, $order->totalItemsCount());
    }

    public function test_order_rejects_weight_over_5kg_and_empty_clothing(): void
    {
        $student = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($student)->post(route('orders.store'), [
            'customer_name' => $student->name,
            'dormitory' => 'Asrama Marie Curie',
            'clothing_items' => [],
            'clothing_list' => '',
            'weight' => 7.5,
        ]);

        $response->assertSessionHasErrors(['weight', 'clothing_items']);
        $this->assertEquals(0, Order::count());
    }

    public function test_overdue_order_is_detected_when_past_h_plus_1_and_not_delivered(): void
    {
        $student = User::factory()->create(['is_admin' => false]);
        $overdueOrder = Order::create([
            'user_id' => $student->id,
            'customer_name' => $student->name,
            'dormitory' => 'Asrama Archimedes',
            'clothing_list' => '2 Kaos Oblong',
            'weight' => 0.8,
            'status' => 'Dijemput',
            'expected_delivery_at' => now()->subDay()->toDateString(),
        ]);

        $this->assertTrue($overdueOrder->isOverdue());
        $this->assertFalse($overdueOrder->isDueToday());
    }

    public function test_student_can_confirm_delivered_order_as_complete(): void
    {
        $student = User::factory()->create(['is_admin' => false]);
        $order = Order::create([
            'user_id' => $student->id,
            'customer_name' => $student->name,
            'dormitory' => 'Asrama Marie Curie',
            'clothing_items' => ['kemeja_putih' => 2],
            'clothing_list' => '• 2 Kemeja Putih',
            'weight' => 0.8,
            'status' => 'Diantar',
        ]);

        $this->actingAs($student)
            ->post(route('orders.confirm', $order))
            ->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertEquals('Selesai', $order->status);
        $this->assertNotNull($order->confirmed_at);
    }

    public function test_student_can_report_swapped_clothes_notifies_admin_and_finds_swap_candidates(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['is_admin' => true]);
        $studentA = User::factory()->create(['is_admin' => false, 'dormitory' => 'Asrama Nikola Tesla']);
        $studentB = User::factory()->create(['is_admin' => false, 'dormitory' => 'Asrama Nikola Tesla']);

        $orderA = Order::create([
            'user_id' => $studentA->id,
            'customer_name' => $studentA->name,
            'dormitory' => 'Asrama Nikola Tesla',
            'clothing_items' => ['kemeja_putih' => 2, 'celana_panjang' => 1],
            'clothing_list' => '• 2 Kemeja Putih',
            'weight' => 1.0,
            'status' => 'Diantar',
        ]);

        $orderB = Order::create([
            'user_id' => $studentB->id,
            'customer_name' => $studentB->name,
            'dormitory' => 'Asrama Nikola Tesla',
            'clothing_items' => ['kemeja_putih' => 1, 'kaos_oblong' => 2],
            'clothing_list' => '• 1 Kemeja Putih',
            'weight' => 0.9,
            'status' => 'Diantar',
        ]);

        $this->actingAs($studentA)
            ->post(route('orders.issues.store', $orderA), [
                'issue_type' => 'pakaian_tertukar',
                'affected_items' => ['kemeja_putih' => 1],
                'description' => '1 Kemeja Putih ukuran L saya tertukar dengan ukuran M.',
            ])
            ->assertRedirect(route('orders.show', $orderA));

        $this->assertEquals('Ada Masalah', $orderA->fresh()->status);
        $issue = OrderIssue::firstOrFail();
        $this->assertEquals('pakaian_tertukar', $issue->issue_type);
        $this->assertEquals(['kemeja_putih' => 1], $issue->affected_items);

        Notification::assertSentTo($admin, OrderIssueReported::class);

        // Smart swap matcher finds Student B from the same day & dorm with matching Kemeja Putih
        $matches = $orderA->potentialSwapMatches(['kemeja_putih']);
        $this->assertCount(1, $matches);
        $this->assertEquals($orderB->id, $matches->first()['order']->id);
        $this->assertTrue($matches->first()['same_dorm']);

        // Admin resolves the issue and student is notified
        $this->actingAs($admin)
            ->patch(route('admin.issues.update', $issue), [
                'status' => 'Terselesaikan',
                'admin_resolution' => 'Kemeja ditemukan di kamar teman se-asrama dan sudah ditukar kembali.',
                'order_status' => 'Diantar',
            ])
            ->assertRedirect(route('admin.dashboard', ['tab' => 'issues']));

        $this->assertEquals('Terselesaikan', $issue->fresh()->status);
        $this->assertEquals('Diantar', $orderA->fresh()->status);
        Notification::assertSentTo($studentA, OrderIssueResolved::class);
    }

    public function test_student_cannot_view_edit_or_report_on_another_students_order(): void
    {
        $owner = User::factory()->create(['is_admin' => false]);
        $other = User::factory()->create(['is_admin' => false]);

        $order = Order::create([
            'user_id' => $owner->id,
            'customer_name' => $owner->name,
            'dormitory' => 'Asrama Lovelace',
            'clothing_list' => '2 Kemeja Putih',
            'weight' => 1.2,
            'status' => 'Dijemput',
        ]);

        $this->actingAs($other)->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs($other)->get(route('orders.edit', $order))->assertForbidden();
        $this->actingAs($other)->post(route('orders.confirm', $order))->assertForbidden();
        $this->actingAs($other)->post(route('orders.issues.store', $order), [
            'issue_type' => 'belum_diantar',
            'description' => 'Coba lapor order orang lain',
        ])->assertForbidden();
    }

    public function test_non_admin_is_blocked_from_admin_panel_export_and_issue_resolution(): void
    {
        $student = User::factory()->create(['is_admin' => false]);
        $order = Order::create([
            'user_id' => $student->id,
            'customer_name' => $student->name,
            'dormitory' => 'Asrama Max Planck',
            'clothing_list' => '2 Kaos Oblong',
            'weight' => 0.8,
            'status' => 'Dijemput',
        ]);
        $issue = OrderIssue::create([
            'order_id' => $order->id,
            'user_id' => $student->id,
            'issue_type' => 'belum_diantar',
            'description' => 'Belum sampai',
        ]);

        $this->actingAs($student)->get(route('admin.dashboard'))->assertRedirect(route('home'));
        $this->actingAs($student)->get(route('admin.export'))->assertRedirect(route('home'));
        $this->actingAs($student)->patch(route('admin.issues.update', $issue), [
            'status' => 'Terselesaikan',
            'admin_resolution' => 'Self resolve attempt',
        ])->assertRedirect(route('home'));
        $this->actingAs($student)
            ->patchJson(route('orders.updateStatus', $order), ['status' => 'Diantar'])
            ->assertForbidden();
    }

    public function test_admin_inline_status_update_records_history_and_notifies_student(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['is_admin' => true]);
        $student = User::factory()->create(['is_admin' => false]);

        $order = Order::create([
            'user_id' => $student->id,
            'customer_name' => $student->name,
            'dormitory' => 'Asrama Simon Laplace',
            'clothing_items' => ['kemeja_putih' => 2],
            'clothing_list' => '• 2 Kemeja Putih',
            'weight' => 0.8,
            'status' => 'Dijemput',
        ]);

        $this->actingAs($admin)
            ->patchJson(route('orders.updateStatus', $order), [
                'status' => 'Diantar',
                'note' => 'Sudah diletakkan di lobby sore jam 18:30',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'Diantar',
            ]);

        $this->assertEquals('Diantar', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->delivered_at);
        Notification::assertSentTo($student, OrderStatusChanged::class);
    }

    public function test_admin_can_toggle_another_users_admin_role_and_export_csv(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $student = User::factory()->create(['is_admin' => false]);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggleAdmin', $student))
            ->assertRedirect();
        $this->assertTrue($student->fresh()->isAdmin());

        $this->actingAs($admin)
            ->patch(route('admin.users.toggleAdmin', $admin))
            ->assertSessionHas('error');

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $export = $this->actingAs($admin)->get(route('admin.export'));
        $export->assertOk();
        $this->assertStringContainsString('text/csv', $export->headers->get('content-type'));
    }
}
