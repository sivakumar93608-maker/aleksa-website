@extends('layouts.admin')

@section('title', 'Edit Blog Post')

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Blog Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $blog->title) }}" required>
                @error('title')
                    <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" value="{{ old('category', $blog->category) }}" placeholder="e.g., Technology, Business, etc.">
                @error('category')
                    <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="content">Blog Content *</label>
                <textarea id="content" name="content" required>{{ old('content', $blog->content) }}</textarea>
                @error('content')
                    <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Featured Image</label>
                @if($blog->image)
                    <p style="margin-bottom: 0.5rem; font-size: 0.9rem;">
                        <strong>Current image:</strong><br>
                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" style="max-height: 150px; margin-top: 0.5rem; border-radius: 4px;">
                    </p>
                @endif
                <input type="file" id="image" name="image" accept="image/*">
                <p style="color: #6b7280; font-size: 0.9rem; margin-top: 0.5rem;">Max 2MB, JPEG/PNG/GIF (leave blank to keep current image)</p>
                @error('image')
                    <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="published" value="1" {{ old('published', $blog->published) ? 'checked' : '' }}>
                    Publish this blog post
                </label>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Update Blog Post</button>
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
