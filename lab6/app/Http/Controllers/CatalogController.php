<?php

namespace App\Http\Controllers;

use App\Data\CatalogFilterData;
use App\Http\Requests\CatalogFilterRequest;
use App\Services\CatalogService;
use App\Models\Product;

class CatalogController extends Controller
{
    public function __construct(private CatalogService $catalogService) {}

    public function index(CatalogFilterRequest $request)
    {
        $filters = CatalogFilterData::fromArray($request->validated());

        return view("catalog.index", [
            "products" => $this->catalogService->paginate($filters),
            "categories" => $this->catalogService->categories(),
            "operations" => Product::OPERATIONS,
            "filters" => $filters,
            "total" => $this->catalogService->count(),
        ]);
    }

    public function show(string $slug)
    {
        return view("catalog.show", [
            "item" => $this->catalogService->findBySlug($slug),
        ]);
    }
}
