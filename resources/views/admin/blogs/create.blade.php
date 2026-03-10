@extends('admin.layout')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Thêm bài viết mới</h1>
                    <a href="{{ route('admin.blogs.index') }}" class="text-gray-600 hover:text-gray-900">
                        ← Quay lại danh sách
                    </a>
                </div>

                <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Title -->
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                               class="w-full border rounded-md px-3 py-2 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Excerpt -->
                    <div class="mb-4">
                        <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">Tóm tắt</label>
                        <textarea name="excerpt" id="excerpt" rows="2"
                                  class="w-full border rounded-md px-3 py-2 @error('excerpt') border-red-500 @enderror">{{ old('excerpt') }}</textarea>
                        @error('excerpt')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Content -->
                    <div class="mb-4">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Nội dung <span class="text-red-500">*</span></label>
                        <textarea name="content" id="content" rows="12" required
                                  class="w-full border rounded-md px-3 py-2 @error('content') border-red-500 @enderror">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Featured Image -->
                    <div class="mb-4">
                        <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-1">Ảnh đại diện</label>
                        <input type="file" name="featured_image" id="featured_image" accept="image/*"
                               class="w-full border rounded-md px-3 py-2 @error('featured_image') border-red-500 @enderror">
                        @error('featured_image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Published Status -->
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Xuất bản ngay</span>
                        </label>
                    </div>

                    <!-- SEO Section -->
                    <div class="border-t pt-4 mt-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">SEO</h3>
                        
                        <div class="mb-4">
                            <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title') }}"
                                   class="w-full border rounded-md px-3 py-2">
                        </div>

                        <div class="mb-4">
                            <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" rows="2"
                                      class="w-full border rounded-md px-3 py-2">{{ old('meta_description') }}</textarea>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end gap-3 mt-6">
                        <a href="{{ route('admin.blogs.index') }}" class="px-4 py-2 border rounded-md text-gray-700 hover:bg-gray-50">
                            Hủy
                        </a>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-700">
                            Tạo bài viết
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
