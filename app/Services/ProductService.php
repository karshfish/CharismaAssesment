<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    public function listProducts($perPage = 15)
    {
        $page = request('page', 1);
        $cacheKey = "products_page_{$page}_perPage_{$perPage}";

        return Cache::store('redis')->remember($cacheKey, 600, function () use ($perPage) {
            $paginator = Product::paginate($perPage);
            // Format into structural API payload cleanly before caching
            $resource = new \App\Http\Resources\ProductCollection($paginator);
            return $resource->toResponse(request())->getData(true);
        });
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
