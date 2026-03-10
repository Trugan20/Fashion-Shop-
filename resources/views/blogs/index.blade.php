@extends('layouts.app')

@section('title', 'Blogs - Fashion Shop')

@section('content')
<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Blogs</h1>
            <p class="mt-2 text-gray-600">Khám phá những bài viết mới nhất về thời trang</p>
        </div>

        <!-- Search and Sort -->
        <form method="GET" action="{{ route('blogs.index') }}" id="filter-form" class="mb-6">
            <div class="flex flex-col sm:flex-row gap-4">
                <!-- Search -->
                <div class="sm:w-2/3 lg:w-1/2 relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Tìm kiếm blogs..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                           onkeypress="if(event.key === 'Enter') { event.preventDefault(); document.getElementById('filter-form').submit(); }">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
                
                <!-- Sort -->
                <div class="flex gap-3 items-center">
                    <select name="sort_by" onchange="document.getElementById('filter-form').submit()" class="border border-gray-300 rounded-md px-4 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500 min-w-[140px]">
                        <option value="created_at" {{ request('sort_by', 'created_at') == 'created_at' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="views_count" {{ request('sort_by') == 'views_count' ? 'selected' : '' }}>Xem nhiều nhất</option>
                        <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>Tiêu đề A-Z</option>
                    </select>
                    
                    <select name="sort_order" onchange="document.getElementById('filter-form').submit()" class="border border-gray-300 rounded-md px-4 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500 min-w-[130px]">
                        <option value="desc" {{ request('sort_order', 'desc') == 'desc' ? 'selected' : '' }}>Giảm dần</option>
                        <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Tăng dần</option>
                    </select>
                    
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 flex items-center justify-center">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                    
                    @if(request('search') || request('sort_by') != 'created_at' || request('sort_order') != 'desc')
                        <a href="{{ route('blogs.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 whitespace-nowrap">
                            Xóa bộ lọc
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Blogs Grid -->
        @if($blogs->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($blogs as $blog)
                    <a href="{{ route('blogs.show', $blog) }}" 
                       class="group bg-white rounded-lg shadow-sm border hover:shadow-lg transition-shadow overflow-hidden">
                        <!-- Blog Image -->
                        <div class="aspect-w-16 aspect-h-9 w-full overflow-hidden bg-gray-200">
                            @if($blog->featured_image)
                                @if(str_starts_with($blog->featured_image, 'http'))
                                    <img src="{{ $blog->featured_image }}" 
                                         alt="{{ $blog->title }}" 
                                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform">
                                @else
                                    <img src="{{ asset('storage/' . $blog->featured_image) }}" 
                                         alt="{{ $blog->title }}" 
                                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform">
                                @endif
                            @elseif($blog->getFirstMediaUrl('images'))
                                <img src="{{ $blog->getFirstMediaUrl('images', 'preview') }}" 
                                     alt="{{ $blog->title }}" 
                                     class="h-48 w-full object-cover group-hover:scale-105 transition-transform">
                            @else
                                <div class="h-48 w-full flex items-center justify-center bg-gray-200">
                                    <svg class="h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Blog Info -->
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span>{{ $blog->user->name }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $blog->created_at->format('d/m/Y') }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $blog->views_count }} lượt xem</span>
                            </div>
                            
                            <h3 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-indigo-600 line-clamp-2">
                                {{ $blog->title }}
                            </h3>
                            
                            @if($blog->excerpt)
                                <p class="text-gray-600 mb-4 line-clamp-3">
                                    {{ $blog->excerpt }}
                                </p>
                            @else
                                <p class="text-gray-600 mb-4 line-clamp-3">
                                    {{ Str::limit(strip_tags($blog->content), 150) }}
                                </p>
                            @endif
                            
                            <div class="flex items-center text-indigo-600 font-medium group-hover:text-indigo-700">
                                Đọc thêm
                                <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $blogs->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Không tìm thấy blog nào</h3>
                <p class="mt-1 text-sm text-gray-500">Hãy thử tìm kiếm với từ khóa khác.</p>
            </div>
        @endif
    </div>
</div>
@endsection

