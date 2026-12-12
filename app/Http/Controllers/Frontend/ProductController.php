<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('frontend.products.index', compact('products'));
    }

    public function search(Request $request)
    {
        $query = trim($request->get('q', ''));

        $products = Product::when($query, fn ($q) => $q->where('heading', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%"))
            ->latest()->get();

        return response()->json($products->map(fn ($p) => [
            'heading' => $p->heading,
            'description' => \Str::limit(strip_tags($p->description), 120),
            'image' => asset($p->image),
            'url' => route('products.show_detail', $p),
        ]));
    }

    public function show(Product $product)
    {
        return view('frontend.products.show', compact('product'));
    }
}
