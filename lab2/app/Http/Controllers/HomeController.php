<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(private CatalogService $catalogService) {}
    //

    public function index()
    {
        return view('home', ['featured' => $this->catalogService->featured()]);
    }
}
