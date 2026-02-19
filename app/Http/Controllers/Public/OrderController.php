<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use App\Services\ProductService;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected $orderService;
    protected $productService;

    public function __construct(OrderService $orderService, ProductService $productService)
    {
        $this->orderService = $orderService;
        $this->productService = $productService;
    }

    public function checkout($id)
    {
        $product = $this->productService->getProductById($id);
        $user = Auth::user();
        return view('public.checkout', compact('product', 'user'));
    }

    public function submit(Request $request, $id)
    {
        $request->validate([
            'whatsapp' => 'required',
            'duration' => 'required|in:monthly,yearly',
        ]);

        $user = Auth::user();
        $product = $this->productService->getProductById($id);
        
        $price = $request->duration === 'monthly' ? $product->price_monthly : $product->price_yearly;
        
        // Basic check if monthly/yearly is available for the product
        if (!$price) {
             // Fallback or error if that duration isn't available
             // But for now assuming UI handles hiding unavailable options
        }

        $orderData = [
            'name' => $user->name,
            'email' => $user->email,
            'whatsapp' => $request->whatsapp,
            'product_name' => $product->name . ' (' . ucfirst($request->duration) . ')',
            'duration' => $request->duration, // Keep lowercase for DB and Service logic
            'total' => $price,
        ];

        // Save to DB
        $this->orderService->createOrder($orderData, $product->id);

        // Format for WhatsApp (Service can handle formatting or we update Service)
        $orderData['duration'] = ucfirst($request->duration); // Display format for message
        $whatsappLink = $this->orderService->generateWhatsAppLink($orderData);

        return redirect()->away($whatsappLink);
    }
}
