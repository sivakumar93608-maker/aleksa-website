@extends('layouts.admin')

@section('title', 'Blog Management')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="color: #1f2937;">All Blog Posts</h2>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">+ Create New Blog</a>
    </div>

    @if($blogs->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Created</th>
                    <th>Views</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($blogs as $blog)
                    <tr>
                        <td>
                            <strong>{{ Str::limit($blog->title, 50) }}</strong>
                        </td>
                        <td>{{ $blog->category ?? 'Uncategorized' }}</td>
                        <td>{{ $blog->created_at->format('M d, Y') }}</td>
                        <td>{{ $blog->views }}</td>
                        <td>
                            @if($blog->published)
                                <span style="display: inline-block; background: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.85rem;">Published</span>
                            @else
                                <span style="display: inline-block; background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.85rem;">Draft</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm btn-secondary">Edit</a>
                                <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 2rem; display: flex; justify-content: center;">
            {{ $blogs->links() }}
        </div>
    @else
        <p style="text-align: center; color: #6b7280; padding: 2rem;">No blog posts found. <a href="{{ route('admin.blogs.create') }}">Create the first one</a>.</p>
    @endif
@endsection
