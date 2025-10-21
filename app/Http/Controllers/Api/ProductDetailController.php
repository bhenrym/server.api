<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\ProductDetail;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductDetailRequest;
use App\Http\Resources\ProductDetailResource;

class ProductDetailController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductDetailRequest  $request)
    {
        $data = $request->validated();

        $detail = DB::transaction(function () use ($data) {
            return ProductDetail::create($data);
        });

        return new ProductDetailResource($detail);
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductDetail $productDetail)
    {
        return new ProductDetailResource($productDetail);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductDetailRequest $request, ProductDetail $productDetail)
    {
        $data = $request->validated();

        DB::transaction(function () use ($productDetail, $data) {
            $productDetail->update($data);
        });

        return new ProductDetailResource($productDetail->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductDetail $productDetail)
    {
        DB::transaction(function () use ($productDetail) {
            $productDetail->delete();
        });

        return response()->json(['message' => 'Product detail deleted'], 200);
    }
}
