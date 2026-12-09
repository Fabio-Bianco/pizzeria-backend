<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ProductService
{
    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<int, int>  $ingredientIds
     * @param  array<int, int>  $allergenIds
     */
    public function save(Product $product, array $attributes, array $ingredientIds, array $allergenIds): Product
    {
        DB::transaction(function () use ($product, $attributes, $ingredientIds, $allergenIds): void {
            $product->fill($attributes)->save();
            $product->ingredients()->sync($ingredientIds);
            $product->allergens()->sync($allergenIds);
        });

        return $product;
    }

    public function delete(Product $product): void
    {
        DB::transaction(function () use ($product): void {
            $product->ingredients()->detach();
            $product->allergens()->detach();
            $product->delete();
        });

        if ($product->image_path !== null) {
            $this->deleteFile($product->image_path);
        }
    }

    public function replaceImage(Product $product, UploadedFile $image): Product
    {
        $newPath = $image->store('products', 'public');

        if ($newPath === false) {
            throw new RuntimeException('Unable to store the product image.');
        }

        $oldPath = $product->image_path;

        try {
            $product->update(['image_path' => $newPath]);
        } catch (Throwable $e) {
            $this->deleteFile($newPath);

            throw $e;
        }

        if ($oldPath !== null) {
            $this->deleteFile($oldPath);
        }

        return $product;
    }

    public function removeImage(Product $product): Product
    {
        $path = $product->image_path;

        if ($path !== null) {
            $product->update(['image_path' => null]);
            $this->deleteFile($path);
        }

        return $product;
    }

    private function deleteFile(string $path): void
    {
        if (! Storage::disk('public')->delete($path)) {
            Log::warning('Failed to delete product image.', ['path' => $path]);
        }
    }
}
