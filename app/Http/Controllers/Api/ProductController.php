<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Models\ProductDetail;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['category', 'detail'])->paginate(15);
        return ProductResource::collection($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $product = DB::transaction(function () use ($data) {
            $pData = [
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'sku' => $data['sku'] ?? null,
                'price' => $data['price'],
            ];

            $product = Product::create($pData);

            if (!empty($data['detail'])) {
                $detail = $data['detail'];
                $detail['product_id'] = $product->id;
                ProductDetail::create($detail);
            }

            return $product;
        });

        return new ProductResource($product->load(['category', 'detail']));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'detail']);
        return new ProductResource($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();

        DB::transaction(function () use ($product, $data) {
            // Filtrar solo campos editables del producto
            $productData = array_intersect_key($data, array_flip(['category_id', 'name', 'sku', 'price']));
            if (!empty($productData)) {
                $product->update($productData);
            }

            if (array_key_exists('detail', $data)) {
                $detail = $data['detail'];
                if ($product->detail) {
                    $product->detail->update($detail);
                } else {
                    $detail['product_id'] = $product->id;
                    ProductDetail::create($detail);
                }
            }
        });

        return new ProductResource($product->fresh(['category', 'detail']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {
            $product->delete();
        });

        return response()->json(['message' => 'Product deleted'], 200);
    }
}
