@extends('layouts.app')

@section('title', $blog->title . ' - Aleksa Blog')

@section('content')
    <!-- Breadcrumb & Header -->
    <section style="padding: 2rem 0; margin-bottom: 2rem; border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
        <div style="margin-bottom: 1rem;">
            <a href="{{ route('blogs.index') }}" style="color: var(--cyan); text-decoration: none; font-size: 0.9rem;">← Back to Blog</a>
        </div>
        <h1 style="margin-bottom: 1rem; color: white; font-size: 2.5rem; line-height: 1.2;">{{ $blog->title }}</h1>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted);">
                <span>📅</span>
                <span>{{ $blog->created_at->format('F d, Y') }}</span>
            </div>
            @if($blog->user)
                <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted);">
                    <span>✍️</span>
                    <span>{{ $blog->user->name }}</span>
                </div>
            @endif
            @if($blog->category)
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="display: inline-block; padding: 0.35rem 0.75rem; background: rgba(0, 217, 255, 0.15); border: 1px solid rgba(0, 217, 255, 0.3); color: var(--cyan); font-size: 0.85rem; font-weight: 600; border-radius: 20px;">
                        📚 {{ $blog->category }}
                    </span>
                </div>
            @endif
            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); margin-left: auto;">
                <span>👁️</span>
                <span>{{ $blog->views }} views</span>
            </div>
        </div>
    </section>

    <section style="display: grid; grid-template-columns: 1fr 320px; gap: 2.5rem;">
        <!-- Main Content -->
        <div>
            <!-- Featured Image -->
            @if($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" style="width: 100%; height: 400px; object-fit: cover; border-radius: 12px; margin-bottom: 2rem; border: 1px solid rgba(0, 217, 255, 0.2); box-shadow: 0 10px 40px rgba(0, 217, 255, 0.15);">
            @else
                <div style="width: 100%; height: 400px; background: linear-gradient(135deg, rgba(0, 217, 255, 0.1), rgba(0, 217, 255, 0.05)); border-radius: 12px; margin-bottom: 2rem; border: 1px solid rgba(0, 217, 255, 0.2); display: flex; align-items: center; justify-content: center; font-size: 4rem; color: var(--cyan);">
                    📝
                </div>
            @endif

            <!-- Blog Content -->
            <article style="padding: 2rem; background: rgba(0, 217, 255, 0.02); border: 1px solid rgba(0, 217, 255, 0.1); border-radius: 12px;">
                <div style="color: var(--text-light); line-height: 1.8; font-size: 1rem;">
                    {!! nl2br(e($blog->content)) !!}
                </div>
            </article>

            <!-- Blog Footer Actions -->
            <div style="margin-top: 3rem; padding: 2rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.1); border-radius: 12px;">
                <h4 style="color: white; margin-bottom: 1rem;">Share This Article</h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" class="btn" style="background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); text-align: center; padding: 0.75rem;">📘 Facebook</a>
                    <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ urlencode($blog->title) }}" target="_blank" class="btn" style="background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); text-align: center; padding: 0.75rem;">🐦 Twitter</a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ url()->current() }}" target="_blank" class="btn" style="background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); text-align: center; padding: 0.75rem;">💼 LinkedIn</a>
                    <a href="mailto:?subject={{ urlencode($blog->title) }}&body={{ urlencode(url()->current()) }}" class="btn" style="background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); text-align: center; padding: 0.75rem;">📧 Email</a>
                </div>

                @auth
                    @if(auth()->user()->is_admin)
                        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(0, 217, 255, 0.2);">
                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn" style="background: rgba(0, 217, 255, 0.1); color: var(--cyan); border: 1px solid rgba(0, 217, 255, 0.3); padding: 0.75rem 1.5rem; margin-right: 1rem;">✏️ Edit Post</a>
                        </div>
                    @endif
                @endauth
            </div>
        </div>

        <!-- Sidebar -->
        <aside>
            <!-- Author Card -->
            @if($blog->user)
                <div class="card" style="margin-bottom: 1.5rem; text-align: center;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background: linear-gradient(135deg, var(--cyan), #00b8d4); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary-dark); font-size: 2rem; font-weight: 700;">
                        {{ strtoupper(substr($blog->user->name, 0, 1)) }}
                    </div>
                    <h4 style="color: white; margin-bottom: 0.5rem;">{{ $blog->user->name }}</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">Expert writer and technology enthusiast at Aleksa</p>
                </div>
            @endif

            <!-- Related Posts -->
            @if($relatedBlogs->count() > 0)
                <div class="card" style="margin-bottom: 1.5rem;">
                    <h4 style="color: white; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span>📌</span> Related Posts
                    </h4>
                    @foreach($relatedBlogs as $relatedBlog)
                        <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                            <a href="{{ route('blogs.show', $relatedBlog) }}" style="font-weight: 600; color: var(--cyan); text-decoration: none; display: block; line-height: 1.4; margin-bottom: 0.3rem;">{{ Str::limit($relatedBlog->title, 45) }}</a>
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">{{ $relatedBlog->created_at->format('M d, Y') }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Categories -->
            <div class="card">
                <h4 style="color: white; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>📂</span> All Categories
                </h4>
                @php
                    $allCategories = \App\Models\Blog::where('published', true)->distinct()->pluck('category')->filter()->unique();
                    $categoryCounts = \App\Models\Blog::where('published', true)
                        ->selectRaw('category, COUNT(*) as count')
                        ->groupBy('category')
                        ->pluck('count', 'category');
                @endphp
                @foreach($allCategories as $category)
                    <a href="{{ route('blogs.index', ['category' => $category]) }}" style="display: block; padding: 0.6rem; margin-bottom: 0.5rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 6px; color: var(--cyan); font-size: 0.9rem; text-decoration: none; transition: all 0.3s;" onmouseover="this.style.background='rgba(0, 217, 255, 0.1)'; this.style.borderColor='rgba(0, 217, 255, 0.3)'" onmouseout="this.style.background='rgba(0, 217, 255, 0.05)'; this.style.borderColor='rgba(0, 217, 255, 0.2)'">
                        <span style="font-weight: 600;">{{ $category }}</span>
                        <span style="float: right; background: rgba(0, 217, 255, 0.2); padding: 0.1rem 0.4rem; border-radius: 3px; font-size: 0.75rem;">({{ $categoryCounts[$category] ?? 0 }})</span>
                    </a>
                @endforeach
            </div>
        </aside>
    </section>

    <!-- CTA Section -->
    <section style="margin-top: 4rem; padding: 2rem; text-align: center; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px;">
        <h3 style="color: white; margin-bottom: 1rem;">Looking for More Insights?</h3>
        <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Explore more articles and stay updated with our latest content.</p>
        <a href="{{ route('blogs.index') }}" class="btn" style="background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); padding: 0.75rem 1.5rem;">
            Explore All Articles
        </a>
    </section>
@endsection
