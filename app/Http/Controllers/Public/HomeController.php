<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\ProductService;

class HomeController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $hostingProducts = $this->productService->getProductsByType('hosting');
        $vpsProducts = $this->productService->getProductsByType('vps');
        $domainProducts = $this->productService->getProductsByType('domain');

        $adminStats = [];
        $userOrders = null;
        if (auth()->check() && auth()->user()->isAdmin()) {
            $adminStats = [
                'pending_orders' => \App\Models\Order::where('status', 'pending')->count(),
                'active_orders' => \App\Models\Order::where('status', 'active')->count(),
                'total_products' => \App\Models\Product::count(),
            ];
        }
        
        return view('public.home', compact('hostingProducts', 'vpsProducts', 'domainProducts', 'adminStats'));
    }
}
