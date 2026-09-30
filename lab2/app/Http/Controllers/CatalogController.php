<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function __construct(private CatalogService $catalogService) {}

    public function index()
    {
        return view('catalog.index', ['products' => $this->catalogService->all()]);
    }

    public function show(string $slug)
    {
        $item = $this->catalogService->findBySlug($slug);

        if (!$item) {
            abort(404);
        }

        return view('catalog.show', ['item' => $item]);
    }
}
