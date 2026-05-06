<?php

namespace App\Http\Controllers\api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductService;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\AdjustStockRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductCollection;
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
        $payload = $this->productService->listProducts();
        return response()->json($payload, $payload['status_code'] ?? 200);
    }

    public function show($id)
    {
        $product = $this->productService->getProductById($id);
        return new ProductResource($product);
    }

    public function store(StoreProductRequest $request)
    {
        $product = $this->productService->createProduct($request->validated());
        return new ProductResource($product);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product = $this->productService->updateProduct($product, $request->validated());
        return new ProductResource($product);
    }

    public function destroy(Product $product)
    {
        $this->productService->deleteProduct($product);
        return response()->json([
            'success' => true,
            'status_code' => 200,
            'message' => 'Product soft deleted successfully.',
            'data' => new ProductResource($product)
        ], 200);
    }

    public function adjustStock(AdjustStockRequest $request, Product $product)
    {
        $product = $this->productService->adjustStock($product, $request->amount);
        return new ProductResource($product);
    }

    public function lowStock()
    {
        $products = $this->productService->getLowStockProducts();
        return new ProductCollection($products);
    }
}
