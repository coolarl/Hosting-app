<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $products = $this->productService->getAllProducts();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required|in:hosting,domain,vps',
            'price_monthly' => 'nullable|numeric',
            'price_yearly' => 'nullable|numeric',
            'image' => 'nullable|image',
            'features' => 'nullable|array',
            'features.*.feature_name' => 'required_with:features',
            'features.*.feature_value' => 'required_with:features',
        ]);

        $this->productService->createProduct($request->all(), $request->file('image'));
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
    }

    public function edit($id)
    {
        $product = $this->productService->getProductById($id);
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required|in:hosting,domain,vps',
            'price_monthly' => 'nullable|numeric',
            'price_yearly' => 'nullable|numeric',
            'image' => 'nullable|image',
            'features' => 'nullable|array',
        ]);

        $this->productService->updateProduct($id, $request->all(), $request->file('image'));
        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        $this->productService->deleteProduct($id);
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }
}
