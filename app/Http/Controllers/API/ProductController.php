<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        return response()->json($this->productService->getAllProducts());
    }

    public function show($id)
    {
        $product = $this->productService->getProductById((int) $id);

        return $product
            ? response()->json($product)
            : response()->json(['message' => 'Product not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $product = $this->productService->createProduct($data);

        return response()->json($product, 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $product = $this->productService->updateProduct((int) $id, $data);

        return $product
            ? response()->json($product)
            : response()->json(['message' => 'Product not found'], 404);
    }

    public function destroy($id)
    {
        $deleted = $this->productService->deleteProduct((int) $id);

        return $deleted
            ? response()->json(['message' => 'Product deleted'])
            : response()->json(['message' => 'Product not found'], 404);
    }
}

