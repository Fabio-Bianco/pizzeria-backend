<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductIndexRequest;
use App\Http\Requests\Admin\ProductRequest;
use App\Http\Resources\AdminProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public const RELATIONS = ['category', 'ingredients.allergens', 'allergens'];

    public function __construct(private readonly ProductService $products) {}

    public function index(ProductIndexRequest $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->with(self::RELATIONS)
            ->when($request->validated('section'), fn ($query, $section) => $query->whereRelation('category', 'section', $section))
            ->when($request->validated('category_id'), fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->when($request->validated('search'), fn ($query, string $search) => $query->whereRaw("lower(name) like lower(?) escape '!'", ['%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search).'%']))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return AdminProductResource::collection($products);
    }

    public function store(ProductRequest $request): AdminProductResource
    {
        return $this->save($request, new Product);
    }

    public function show(Product $product): AdminProductResource
    {
        return new AdminProductResource($product->load(self::RELATIONS));
    }

    public function update(ProductRequest $request, Product $product): AdminProductResource
    {
        return $this->save($request, $product);
    }

    public function destroy(Product $product): Response
    {
        $this->products->delete($product);

        return response()->noContent();
    }

    private function save(ProductRequest $request, Product $product): AdminProductResource
    {
        $product = $this->products->save(
            $product,
            $request->safe()->except(['ingredient_ids', 'allergen_ids']),
            $request->validated('ingredient_ids'),
            $request->validated('allergen_ids'),
        );

        return new AdminProductResource($product->load(self::RELATIONS));
    }
}
