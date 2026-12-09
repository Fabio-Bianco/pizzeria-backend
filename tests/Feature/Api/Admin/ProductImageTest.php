<?php

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(admin());
});

it('uploads, replaces and removes a product image', function () {
    $product = Product::factory()->create();

    $first = $this->postJson("/api/v1/admin/products/{$product->id}/image", ['image' => UploadedFile::fake()->image('a.jpg')])
        ->assertOk()
        ->json('data.image_url');
    $firstPath = $product->refresh()->image_path;
    Storage::disk('public')->assertExists($firstPath);
    expect($first)->toEndWith($firstPath);

    $this->postJson("/api/v1/admin/products/{$product->id}/image", ['image' => UploadedFile::fake()->image('b.png')])->assertOk();
    Storage::disk('public')->assertMissing($firstPath);
    Storage::disk('public')->assertExists($secondPath = $product->refresh()->image_path);

    $this->deleteJson("/api/v1/admin/products/{$product->id}/image")->assertOk()->assertJsonPath('data.image_url', null);
    Storage::disk('public')->assertMissing($secondPath);
});

it('rejects non-images and files over 2 MB', function () {
    $product = Product::factory()->create();

    $this->postJson("/api/v1/admin/products/{$product->id}/image", ['image' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('image');

    $this->postJson("/api/v1/admin/products/{$product->id}/image", ['image' => UploadedFile::fake()->image('big.jpg')->size(3000)])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('image');
});

it('deletes the new file when saving the path fails', function () {
    $product = Product::factory()->create();
    Product::updating(fn () => throw new RuntimeException('boom'));

    $this->withoutExceptionHandling();

    expect(fn () => $this->postJson("/api/v1/admin/products/{$product->id}/image", ['image' => UploadedFile::fake()->image('a.jpg')]))
        ->toThrow(RuntimeException::class, 'boom');

    expect(Storage::disk('public')->allFiles())->toBe([])
        ->and($product->refresh()->image_path)->toBeNull();
});

it('deletes the image file with the product', function () {
    $product = Product::factory()->create();
    $this->postJson("/api/v1/admin/products/{$product->id}/image", ['image' => UploadedFile::fake()->image('a.jpg')])->assertOk();

    $this->deleteJson("/api/v1/admin/products/{$product->id}")->assertNoContent();

    expect(Storage::disk('public')->allFiles())->toBe([]);
});
