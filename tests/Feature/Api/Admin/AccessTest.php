<?php

use App\Models\User;

dataset('admin endpoints', [
    ['GET', '/api/v1/admin/categories'],
    ['GET', '/api/v1/admin/ingredients'],
    ['GET', '/api/v1/admin/allergens'],
    ['GET', '/api/v1/admin/products'],
]);

it('returns 401 for guests', function (string $method, string $uri) {
    $this->json($method, $uri)->assertUnauthorized();
})->with('admin endpoints');

it('returns 403 for non-admin users', function (string $method, string $uri) {
    $this->actingAs(User::factory()->create())->json($method, $uri)->assertForbidden();
})->with('admin endpoints');
