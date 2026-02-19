<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    protected $repository;

    public function __construct(ProductRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllProducts()
    {
        return $this->repository->all();
    }

    public function getProductsByType($type)
    {
        return $this->repository->getByType($type);
    }

    public function getProductById($id)
    {
        return $this->repository->find($id);
    }

    public function createProduct(array $data, $image = null)
    {
        if ($image) {
            $data['image'] = $image->store('products', 'public');
        }
        return $this->repository->create($data);
    }

    public function updateProduct($id, array $data, $image = null)
    {
        if ($image) {
            $product = $this->repository->find($id);
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $image->store('products', 'public');
        }
        return $this->repository->update($id, $data);
    }

    public function deleteProduct($id)
    {
        $product = $this->repository->find($id);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        return $this->repository->delete($id);
    }
}
