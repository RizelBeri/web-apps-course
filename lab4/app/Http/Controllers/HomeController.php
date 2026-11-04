<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function __construct(private CatalogService $catalogService) {}
    //

    public function index()
    {
        return view('home', [
            'featured' => $this->catalogService->featured(),
            'categories' => $this->catalogService->categories(),
            'operations' => Product::OPERATIONS,
            'total' => $this->catalogService->count(),
        ]);
    }
}
