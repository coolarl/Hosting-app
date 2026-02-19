<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $this->seed();
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Web Hosting Cepat');
    }

    public function test_checkout_page_loads_redirects_guest(): void
    {
        $this->seed();
        $product = Product::first();
        $response = $this->get(route('checkout', $product->id));
        $response->assertStatus(302);
        $response->assertRedirect(route('login'));
    }

    public function test_checkout_page_loads_for_user(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $product = Product::first();
        
        $response = $this->actingAs($user)->get(route('checkout', $product->id));
        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee($user->name);
    }
    
    public function test_redirect_to_whatsapp_for_user(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $product = Product::first();
        
        $response = $this->actingAs($user)->post(route('checkout.submit', $product->id), [
            'whatsapp' => '081234567890',
            'duration' => 'yearly',
        ]);
        
        $response->assertStatus(302); // Redirect
        // Assert redirect target contains whatsapp
        $this->assertStringContainsString('https://wa.me/', $response->headers->get('Location'));
    }
}
