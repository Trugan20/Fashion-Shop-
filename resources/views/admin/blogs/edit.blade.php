@extends('admin.layout')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Chỉnh sửa bài viết</h1>
                    <a href="{{ route('admin.blogs.index') }}" class="text-gray-600 hover:text-gray-900">
                        ← Quay lại danh sách
                    </a>
                </div>

                <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title', $blog->title) }}" required
                               class="w-full border rounded-md px-3 py-2 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Slug (Read Only) -->
                    <div class="mb-4">
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                        <input type="text" id="slug" value="{{ $blog->slug }}" readonly
                               class="w-full border rounded-md px-3 py-2 bg-gray-100 text-gray-600">
                        <p class="text-sm text-gray-500 mt-1">Slug sẽ tự động cập nhật khi thay đổi tiêu đề.</p>
                    </div>

                    <!-- Excerpt -->
                    <div class="mb-4">
                        <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">Tóm tắt</label>
                        <textarea name="excerpt" id="excerpt" rows="2"
                                  class="w-full border rounded-md px-3 py-2 @error('excerpt') border-red-500 @enderror">{{ old('excerpt', $blog->excerpt) }}</textarea>
                        @error('excerpt')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Content -->
                    <div class="mb-4">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Nội dung <span class="text-red-500">*</span></label>
                        <textarea name="content" id="content" rows="12" required
                                  class="w-full border rounded-md px-3 py-2 @error('content') border-red-500 @enderror">{{ old('content', $blog->content) }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Featured Image -->
                    <div class="mb-4">
                        <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-1">Ảnh đại diện</label>
                        
                        @if($blog->featured_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}" class="h-32 w-auto rounded object-cover">
                            </div>
                        @elseif($blog->getFirstMediaUrl('images'))
                            <div class="mb-2">
                                <img src="{{ $blog->getFirstMediaUrl('images', 'preview') }}" alt="{{ $blog->title }}" class="h-32 w-auto rounded object-cover">
                            </div>
                        @endif
                        
                        <input type="file" name="featured_image" id="featured_image" accept="image/*"
                               class="w-full border rounded-md px-3 py-2 @error('featured_image') border-red-500 @enderror">
                        <p class="text-sm text-gray-500 mt-1">Để trống nếu không muốn thay đổi ảnh.</p>
                        @error('featured_image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Published Status -->
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_published" value="1" {{ old('is_published', $blog->is_published) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Xuất bản</span>
                        </label>
                    </div>

                    <!-- SEO Section -->
                    <div class="border-t pt-4 mt-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">SEO</h3>
                        
                        <div class="mb-4">
                            <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $blog->meta_title) }}"
                                   class="w-full border rounded-md px-3 py-2">
                        </div>

                        <div class="mb-4">
                            <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" rows="2"
                                      class="w-full border rounded-md px-3 py-2">{{ old('meta_description', $blog->meta_description) }}</textarea>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="border-t pt-4 mt-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Thống kê</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Lượt xem:</span>
                                <span class="font-medium">{{ number_format($blog->views_count) }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Ngày tạo:</span>
                                <span class="font-medium">{{ $blog->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Cập nhật lần cuối:</span>
                                <span class="font-medium">{{ $blog->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end gap-3 mt-6">
                        <a href="{{ route('admin.blogs.index') }}" class="px-4 py-2 border rounded-md text-gray-700 hover:bg-gray-50">
                            Hủy
                        </a>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-700">
                            Cập nhật
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
