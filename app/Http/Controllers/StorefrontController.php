<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(): View
    {
        $products = Product::with('media')
            ->orderBy('id')
            ->paginate(10);

        return view('storefront.index', compact('products'));
    }
}
