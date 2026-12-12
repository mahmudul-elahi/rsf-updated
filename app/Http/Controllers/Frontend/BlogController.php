<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(9);

        return view('frontend.blogs.index', compact('blogs'));
    }

    public function search(Request $request)
    {
        $query = trim($request->get('q', ''));

        $blogs = Blog::when($query, fn ($q) => $q->where('heading', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%"))
            ->latest()->get();

        return response()->json($blogs->map(fn ($b) => [
            'heading' => $b->heading,
            'description' => \Str::limit(strip_tags($b->description), 120),
            'image' => asset($b->image),
            'url' => route('blogs.show_detail', $b),
            'date' => $b->created_at->locale('he')->diffForHumans(),
        ]));
    }

    public function show(Blog $blog)
    {
        return view('frontend.blogs.show', compact('blog'));
    }
}
