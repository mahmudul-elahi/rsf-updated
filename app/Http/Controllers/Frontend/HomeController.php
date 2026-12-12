<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::latest()->take(3)->get();
        $rentalPage = Page::where('slug', 'השכרת-מערכות')->first();

        return view('frontend.home', compact('products', 'rentalPage'));
    }
}
