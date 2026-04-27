<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return ProductResource::collection($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:200',
            'sku' => 'required|string|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'active' => 'boolean'
        ]);

        $product = Product::create($validated);

        return response()->json([
            'message' => 'Producto creado con éxito',
            'data' => new ProductResource($product->load('category'))
        ], Response::HTTP_CREATED);
    }

    public function show(Product $product)
    {
        return new ProductResource($product->load('category'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'exists:categories,id',
            'name' => 'string|max:200',
            'sku' => 'string|unique:products,sku,' . $product->id,
            'price' => 'numeric|min:0',
            'stock' => 'integer|min:0',
            'active' => 'boolean'
        ]);

        $product->update($validated);

        return response()->json([
            'message' => 'Producto actualizado',
            'data' => new ProductResource($product->load('category'))
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente'
        ], Response::HTTP_NO_CONTENT);
    }
}