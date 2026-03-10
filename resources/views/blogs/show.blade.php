@extends('layouts.app')

@section('title', $blog->title . ' - Fashion Shop')

@section('content')
<div class="bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('blogs.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Quay lại danh sách blogs
            </a>
        </div>

        <!-- Blog Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $blog->title }}</h1>
            
            <div class="flex items-center text-sm text-gray-500 mb-6">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                        <span class="text-sm font-medium text-gray-700">
                            {{ substr($blog->user->name, 0, 1) }}
                        </span>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900">{{ $blog->user->name }}</div>
                        <div class="text-gray-500">{{ $blog->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
                <div class="ml-auto flex items-center space-x-4">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-gray-400 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <span>{{ $blog->views_count }} lượt xem</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Image -->
        @if($blog->featured_image)
            <div class="mb-8">
                @if(str_starts_with($blog->featured_image, 'http'))
                    <img src="{{ $blog->featured_image }}" 
                         alt="{{ $blog->title }}" 
                         class="w-full h-96 object-cover rounded-lg">
                @else
                    <img src="{{ asset('storage/' . $blog->featured_image) }}" 
                         alt="{{ $blog->title }}" 
                         class="w-full h-96 object-cover rounded-lg">
                @endif
            </div>
        @elseif($blog->getFirstMediaUrl('images'))
            <div class="mb-8">
                <img src="{{ $blog->getFirstMediaUrl('images', 'preview') }}" 
                     alt="{{ $blog->title }}" 
                     class="w-full h-96 object-cover rounded-lg">
            </div>
        @endif

        <!-- Blog Content -->
        <div class="prose max-w-none mb-8">
            <div class="text-gray-700 leading-relaxed">
                {!! nl2br(e($blog->content)) !!}
            </div>
        </div>

        <!-- Blog Images -->
        @if($blog->getMedia('images')->count() > 0)
            <div class="mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Hình ảnh</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($blog->getMedia('images') as $image)
                        <a href="{{ $image->getUrl() }}" target="_blank" class="block">
                            <img src="{{ $image->getUrl('preview') }}" 
                                 alt="Blog image" 
                                 class="w-full h-48 object-cover rounded-lg hover:opacity-90 transition-opacity">
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Related Blogs -->
        @if($relatedBlogs->count() > 0)
            <div class="mt-12 pt-8 border-t border-gray-200">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Bài viết liên quan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($relatedBlogs as $relatedBlog)
                        <a href="{{ route('blogs.show', $relatedBlog) }}" 
                           class="group bg-white rounded-lg shadow-sm border hover:shadow-md transition-shadow overflow-hidden">
                            <div class="aspect-w-16 aspect-h-9 w-full overflow-hidden bg-gray-200">
                                @if($relatedBlog->featured_image)
                                    <img src="{{ asset('storage/' . $relatedBlog->featured_image) }}" 
                                         alt="{{ $relatedBlog->title }}" 
                                         class="h-32 w-full object-cover group-hover:scale-105 transition-transform">
                                @elseif($relatedBlog->getFirstMediaUrl('images'))
                                    <img src="{{ $relatedBlog->getFirstMediaUrl('images', 'preview') }}" 
                                         alt="{{ $relatedBlog->title }}" 
                                         class="h-32 w-full object-cover group-hover:scale-105 transition-transform">
                                @else
                                    <div class="h-32 w-full flex items-center justify-center bg-gray-200">
                                        <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-indigo-600 line-clamp-2">
                                    {{ $relatedBlog->title }}
                                </h4>
                                <p class="text-sm text-gray-500">{{ $relatedBlog->created_at->format('d/m/Y') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

