<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductImageRequest;
use App\Http\Resources\AdminProductResource;
use App\Models\Product;
use App\Services\ProductService;

class ProductImageController extends Controller
{
    public function __construct(private readonly ProductService $products) {}

    public function store(ProductImageRequest $request, Product $product): AdminProductResource
    {
        $product = $this->products->replaceImage($product, $request->image());

        return new AdminProductResource($product->load(ProductController::RELATIONS));
    }

    public function destroy(Product $product): AdminProductResource
    {
        $product = $this->products->removeImage($product);

        return new AdminProductResource($product->load(ProductController::RELATIONS));
    }
}
