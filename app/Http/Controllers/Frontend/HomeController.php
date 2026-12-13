<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Page;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::latest()->take(3)->get();
        $rentalPage = Page::where('slug', 'השכרת-מערכות')->first();

        $clients = Client::ordered()->get();

        return view('frontend.home', compact('products', 'rentalPage', 'clients'));
    }
}
