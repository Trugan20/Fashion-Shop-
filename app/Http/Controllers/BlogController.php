<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Display a listing of blogs
     */
    public function index(Request $request): View
    {
        $query = Blog::with('user')
            ->where('is_published', true);

        // Search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSorts = ['created_at', 'updated_at', 'title', 'views_count'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Pagination
        $perPage = min($request->get('per_page', 12), 50);
        $blogs = $query->paginate($perPage)->appends($request->query());

        return view('blogs.index', compact('blogs'));
    }

    /**
     * Display the specified blog
     */
    public function show(Blog $blog): View
    {
        // Only show published blogs
        if (!$blog->is_published) {
            abort(404);
        }

        // Increment views count
        $blog->increment('views_count');
        $blog->load('user');

        // Get related blogs
        $relatedBlogs = Blog::where('is_published', true)
            ->where('id', '!=', $blog->id)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        return view('blogs.show', compact('blog', 'relatedBlogs'));
    }
}
