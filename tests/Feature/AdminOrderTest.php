<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_orders(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@example.com')->first();
        $order = Order::create([
            'user_id' => $admin->id,
            'product_id' => Product::first()->id,
            'transaction_code' => 'INV-TEST',
            'total_price' => 100000,
            'duration' => 'monthly',
            'whatsapp_number' => '081234567890',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));
        $response->assertStatus(200);
        $response->assertSee('INV-TEST');
    }

    public function test_admin_can_approve_order(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@example.com')->first();
        $order = Order::create([
            'user_id' => $admin->id,
            'product_id' => Product::first()->id,
            'transaction_code' => 'INV-TEST-2',
            'total_price' => 100000,
            'duration' => 'monthly',
            'whatsapp_number' => '081234567890',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.orders.update', $order->id), [
            'status' => 'active',
        ]);

        $response->assertRedirect(route('admin.orders.index'));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'active',
        ]);
    }
}
