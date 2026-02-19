<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderService
{
    protected $adminPhone;

    public function __construct()
    {
        $this->adminPhone = '6287768416034'; 
    }

    public function createOrder(array $data, $product_id)
    {
        return Order::create([
            'user_id' => Auth::id(),
            'product_id' => $product_id,
            'transaction_code' => 'INV-' . strtoupper(Str::random(8)),
            'total_price' => $data['total'],
            'duration' => $data['duration'],
            'whatsapp_number' => $data['whatsapp'],
            'status' => 'pending',
        ]);
    }

    public function generateWhatsAppLink(array $data)
    {
        $message = "Halo, saya ingin order hosting.\n\n";
        $message .= "Nama: " . $data['name'] . "\n";
        $message .= "Email: " . $data['email'] . "\n";
        $message .= "Produk: " . $data['product_name'] . "\n";
        $message .= "Durasi: " . $data['duration'] . "\n";
        $message .= "Total: Rp " . number_format($data['total'], 0, ',', '.') . "\n";
        
        $encodedMessage = urlencode($message);
        
        return "https://wa.me/{$this->adminPhone}?text={$encodedMessage}";
    }
}
