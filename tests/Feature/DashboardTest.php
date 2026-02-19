<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_lists_user_orders(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $product = Product::first();

        // 1. Submit order
        $this->actingAs($user)->post(route('checkout.submit', $product->id), [
            'whatsapp' => '081234567890',
            'duration' => 'yearly',
        ]);

        // 2. Check Database
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'pending',
        ]);

        // 3. Check Dashboard
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee('Pending');
        $response->assertSee('My Services');
        $response->assertSee('Update Password');
        $response->assertSee('My Account');
    }
}
