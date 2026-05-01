<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    public function listProducts($perPage = 15)
    {
        return Product::paginate($perPage);
    }

    public function getProductById($id)
    {
        return Product::findOrFail($id);
    }

    public function createProduct(array $data)
    {
        return Product::create($data);
    }

    public function updateProduct(Product $product, array $data)
    {
        $product->update($data);
        return $product;
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
    }

    public function adjustStock(Product $product, int $amount)
    {
        $product->stock_quantity += $amount;
        $product->save();
        return $product;
    }

    public function getLowStockProducts()
    {
        return Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->get();
    }
}
