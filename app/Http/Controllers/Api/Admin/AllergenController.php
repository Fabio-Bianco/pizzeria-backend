<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AllergenResource;
use App\Models\Allergen;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AllergenController extends Controller
{
    public function __invoke(): AnonymousResourceCollection
    {
        return AllergenResource::collection(Allergen::query()->orderBy('name')->get());
    }
}
