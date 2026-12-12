<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('frontend.products.index');
    }

    public function show(Product $product): View
    {
        return view('frontend.products.show', compact('product'));
    }
}
