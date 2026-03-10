<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponseHelper;
use App\Http\Requests\Api\BlogStoreRequest;
use App\Http\Requests\Api\BlogUpdateRequest;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Blog::with('user')
            ->where('is_published', true);

        // Search
        if ($request->has('search')) {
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
        $perPage = min($request->get('per_page', 15), 100);
        $blogs = $query->paginate($perPage);

        return ApiResponseHelper::success([
            'data' => BlogResource::collection($blogs->items()),
            'pagination' => [
                'current_page' => $blogs->currentPage(),
                'last_page' => $blogs->lastPage(),
                'per_page' => $blogs->perPage(),
                'total' => $blogs->total(),
            ],
        ], 'Lấy danh sách blog thành công.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogStoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        // Handle featured image
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $path = $file->store('blogs/featured', 'public');
            $data['featured_image'] = $path;
        }

        $blog = Blog::create($data);

        // Handle multiple images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $blog->addMediaFromRequest($image)
                    ->toMediaCollection('images');
            }
        }

        $blog->load('user');

        return ApiResponseHelper::success(
            new BlogResource($blog),
            'Tạo blog thành công.',
            201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog): JsonResponse
    {
        // Increment views count
        $blog->increment('views_count');
        $blog->load('user');

        return ApiResponseHelper::success(
            new BlogResource($blog),
            'Lấy thông tin blog thành công.'
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogUpdateRequest $request, Blog $blog): JsonResponse
    {
        // Check if user owns the blog
        if ($blog->user_id !== $request->user()->id) {
            return ApiResponseHelper::error('Bạn không có quyền chỉnh sửa blog này.', null, 403);
        }

        $data = $request->validated();

        // Handle featured image update
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($blog->featured_image) {
                Storage::disk('public')->delete($blog->featured_image);
            }
            
            $file = $request->file('featured_image');
            $path = $file->store('blogs/featured', 'public');
            $data['featured_image'] = $path;
        }

        $blog->update($data);

        // Handle multiple images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $blog->addMediaFromRequest($image)
                    ->toMediaCollection('images');
            }
        }

        $blog->load('user');

        return ApiResponseHelper::success(
            new BlogResource($blog),
            'Cập nhật blog thành công.'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Blog $blog): JsonResponse
    {
        // Check if user owns the blog
        if ($blog->user_id !== $request->user()->id) {
            return ApiResponseHelper::error('Bạn không có quyền xóa blog này.', null, 403);
        }

        // Delete featured image
        if ($blog->featured_image) {
            Storage::disk('public')->delete($blog->featured_image);
        }

        // Delete media files
        $blog->clearMediaCollection('images');

        $blog->delete();

        return ApiResponseHelper::success(null, 'Xóa blog thành công.');
    }

    /**
     * Upload image for blog
     */
    public function upload(Request $request, Blog $blog): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        // Check if user owns the blog
        if ($blog->user_id !== $request->user()->id) {
            return ApiResponseHelper::error('Bạn không có quyền upload ảnh cho blog này.', null, 403);
        }

        $media = $blog->addMediaFromRequest('image')
            ->toMediaCollection('images');

        return ApiResponseHelper::success([
            'id' => $media->id,
            'url' => $media->getUrl(),
            'thumb' => $media->getUrl('thumb'),
        ], 'Upload ảnh thành công.');
    }

    /**
     * Search blogs
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q' => ['required', 'string', 'min:2'],
        ]);

        $query = $request->get('q');
        
        $blogs = Blog::with('user')
            ->where('is_published', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return ApiResponseHelper::success([
            'data' => BlogResource::collection($blogs->items()),
            'pagination' => [
                'current_page' => $blogs->currentPage(),
                'last_page' => $blogs->lastPage(),
                'per_page' => $blogs->perPage(),
                'total' => $blogs->total(),
            ],
        ], 'Tìm kiếm blog thành công.');
    }
}
