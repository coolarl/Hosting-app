<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface
{
    public function all()
    {
        return Product::with('features')->get();
    }

    public function find($id)
    {
        return Product::with('features')->findOrFail($id);
    }

    public function getByType($type)
    {
        return Product::where('type', $type)->with('features')->get();
    }

    public function create(array $data)
    {
        // Separate features from product data
        $features = $data['features'] ?? [];
        unset($data['features']); // Ensure features array is not passed to Product create

        $product = Product::create($data);
        
        if (!empty($features)) {
            $product->features()->createMany($features);
        }
        return $product;
    }

    public function update($id, array $data)
    {
        $features = $data['features'] ?? null;
        unset($data['features']);

        $product = $this->find($id);
        $product->update($data);

        if (!is_null($features)) {
            $product->features()->delete(); // Simple strategy: delete all and recreate
            $product->features()->createMany($features);
        }
        return $product;
    }

    public function delete($id)
    {
        $product = $this->find($id);
        return $product->delete();
    }
}
