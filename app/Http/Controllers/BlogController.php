<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $query = Blog::where('published', true);

        // Filter by category if provided
        if (request('category')) {
            $query->where('category', request('category'));
        }

        // Search functionality
        if (request('search')) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . request('search') . '%')
                  ->orWhere('content', 'like', '%' . request('search') . '%')
                  ->orWhere('category', 'like', '%' . request('search') . '%');
            });
        }

        $blogs = $query->latest()->paginate(9);

        return view('blogs.index', compact('blogs'));
    }

    public function show(Blog $blog): View
    {
        if (!$blog->published) {
            abort(404);
        }

        $blog->increment('views');
        $relatedBlogs = Blog::where('published', true)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->limit(3)
            ->get();

        return view('blogs.show', compact('blog', 'relatedBlogs'));
    }
}
