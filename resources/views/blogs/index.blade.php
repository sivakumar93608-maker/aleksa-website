@extends('layouts.app')

@section('title', 'Blog - Aleksa Software Technologies')

@section('content')
    <!-- Hero Section -->
    <section class="hero" style="padding: 3rem 1.5rem; margin-bottom: 2rem;">
        <div class="hero-content" style="grid-column: 1 / -1;">
            <span class="hero .eyebrow">INSIGHTS & KNOWLEDGE</span>
            <h1>Our <strong>Blog</strong></h1>
            <p>Stay updated with latest trends, tips, and insights in software development, training, and technology.</p>
        </div>
    </section>

    <!-- Category Filter Section -->
    <section class="section">
        <h2 style="text-align: center; margin-bottom: 2rem; color: white;">Browse by Category</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 3rem;">
            <a href="{{ route('blogs.index') }}" style="padding: 1rem; text-align: center; background: {{ request('category') ? 'rgba(0, 217, 255, 0.1)' : 'linear-gradient(135deg, var(--cyan), #00b8d4)' }}; border: 1px solid {{ request('category') ? 'rgba(0, 217, 255, 0.2)' : 'var(--cyan)' }}; border-radius: 8px; color: {{ request('category') ? 'var(--cyan)' : 'var(--primary-dark)' }}; font-weight: 600; text-decoration: none; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0, 217, 255, 0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                📌 All Posts
            </a>
            @php
                $categories = \App\Models\Blog::where('published', true)->distinct()->pluck('category')->filter()->unique()->values();
            @endphp
            @forelse($categories as $cat)
                <a href="{{ route('blogs.index', ['category' => $cat]) }}" style="padding: 1rem; text-align: center; background: {{ request('category') === $cat ? 'linear-gradient(135deg, var(--cyan), #00b8d4)' : 'rgba(0, 217, 255, 0.1)' }}; border: 1px solid {{ request('category') === $cat ? 'var(--cyan)' : 'rgba(0, 217, 255, 0.2)' }}; border-radius: 8px; color: {{ request('category') === $cat ? 'var(--primary-dark)' : 'var(--cyan)' }}; font-weight: 600; text-decoration: none; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0, 217, 255, 0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                    📂 {{ $cat ?? 'Uncategorized' }}
                </a>
            @empty
            @endforelse
        </div>
    </section>

    @php
        $filteredBlogs = request('category') 
            ? $blogs->filter(function($blog) { return $blog->category === request('category'); })
            : $blogs;
    @endphp

    @if($blogs->count() > 0)
        <section style="padding: 2rem 0;">
            <div style="display: grid; grid-template-columns: 1fr 320px; gap: 2.5rem;">
                <!-- Main Content -->
                <div>
                    @if($filteredBlogs->count() > 0)
                        <div style="display: grid; gap: 2rem;">
                            @foreach($filteredBlogs as $blog)
                                <article class="card" style="border-left: 4px solid var(--cyan); overflow: hidden;">
                                    <div style="display: grid; grid-template-columns: 260px 1fr; gap: 2rem; align-items: start;">
                                        <!-- Featured Image -->
                                        @if($blog->image)
                                            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
                                        @else
                                            <div style="width: 100%; height: 200px; background: linear-gradient(135deg, rgba(0, 217, 255, 0.1), rgba(0, 217, 255, 0.05)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--cyan);">
                                                📝
                                            </div>
                                        @endif
                                        
                                        <!-- Content -->
                                        <div>
                                            <div style="display: flex; gap: 0.75rem; margin-bottom: 0.75rem; flex-wrap: wrap;">
                                                @if($blog->category)
                                                    <span style="display: inline-block; padding: 0.35rem 0.75rem; background: rgba(0, 217, 255, 0.15); border: 1px solid rgba(0, 217, 255, 0.3); color: var(--cyan); font-size: 0.8rem; font-weight: 600; border-radius: 20px;">
                                                        📚 {{ $blog->category }}
                                                    </span>
                                                @endif
                                                <span style="display: inline-block; padding: 0.35rem 0.75rem; background: rgba(0, 217, 255, 0.08); border: 1px solid rgba(0, 217, 255, 0.2); color: var(--text-muted); font-size: 0.8rem; border-radius: 20px;">
                                                    👁️ {{ $blog->views }} views
                                                </span>
                                            </div>
                                            
                                            <h3 style="color: white; margin: 0 0 0.75rem; line-height: 1.4;">{{ $blog->title }}</h3>
                                            
                                            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0 0 1rem;">
                                                📅 {{ $blog->created_at->format('M d, Y') }}
                                                @if($blog->user)
                                                    · ✍️ {{ $blog->user->name }}
                                                @endif
                                            </p>
                                            
                                            <p style="color: var(--text-muted); margin: 0 0 1.5rem; line-height: 1.6;">{{ Str::limit($blog->content, 200) }}</p>
                                            
                                            <a href="{{ route('blogs.show', $blog) }}" class="btn" style="background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); box-shadow: 0 8px 20px rgba(0, 217, 255, 0.2); padding: 0.6rem 1.2rem; font-size: 0.9rem;">
                                                Read Full Article →
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($blogs->hasPages())
                            <div style="margin-top: 2rem; display: flex; justify-content: center;">
                                {{ $blogs->links() }}
                            </div>
                        @endif
                    @else
                        <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            <p style="font-size: 1.1rem;">No posts found in this category yet.</p>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <aside>
                    <!-- Search Box -->
                    <div class="card" style="margin-bottom: 1.5rem;">
                        <h4 style="color: white; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>🔍</span> Search Posts
                        </h4>
                        <form style="display: flex; gap: 0.5rem;">
                            <input type="text" placeholder="Search..." name="search" value="{{ request('search') }}" style="flex: 1; padding: 0.75rem; background: rgba(255, 255, 255, 0.05); color: white; border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 6px; font-size: 0.9rem;">
                            <button type="submit" class="btn" style="padding: 0.75rem 1rem; font-size: 0.85rem; background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark);">Go</button>
                        </form>
                    </div>

                    <!-- Recent Posts -->
                    <div class="card" style="margin-bottom: 1.5rem;">
                        <h4 style="color: white; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>📌</span> Recent Posts
                        </h4>
                        @php
                            $recentBlogs = \App\Models\Blog::where('published', true)->latest()->limit(5)->get();
                        @endphp
                        @foreach($recentBlogs as $recentBlog)
                            <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                                <a href="{{ route('blogs.show', $recentBlog) }}" style="font-weight: 600; color: var(--cyan); text-decoration: none; line-height: 1.4; display: block;">{{ Str::limit($recentBlog->title, 35) }}</a>
                                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.3rem;">{{ $recentBlog->created_at->format('M d, Y') }}</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Categories Widget -->
                    <div class="card">
                        <h4 style="color: white; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>📂</span> Categories
                        </h4>
                        @php
                            $allCategories = \App\Models\Blog::where('published', true)->distinct()->pluck('category')->filter()->unique();
                            $categoryCounts = \App\Models\Blog::where('published', true)
                                ->selectRaw('category, COUNT(*) as count')
                                ->groupBy('category')
                                ->pluck('count', 'category');
                        @endphp
                        @foreach($allCategories as $category)
                            <a href="{{ route('blogs.index', ['category' => $category]) }}" style="display: block; padding: 0.6rem; margin-bottom: 0.5rem; background: {{ request('category') === $category ? 'rgba(0, 217, 255, 0.2)' : 'rgba(0, 217, 255, 0.05)' }}; border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 6px; color: var(--cyan); font-size: 0.9rem; text-decoration: none; transition: all 0.3s;">
                                <span style="font-weight: 600;">{{ $category }}</span>
                                <span style="float: right; background: rgba(0, 217, 255, 0.2); padding: 0.1rem 0.4rem; border-radius: 3px; font-size: 0.75rem;">({{ $categoryCounts[$category] ?? 0 }})</span>
                            </a>
                        @endforeach
                    </div>
                </aside>
            </div>
        </section>
    @else
        <section style="text-align: center; padding: 4rem 1.5rem;">
            <p style="font-size: 1.1rem; color: var(--text-muted);">📝 No blog posts available yet. Check back soon!</p>
        </section>
    @endif

    <!-- CTA Section -->
    <section class="section" style="text-align: center; padding: 3rem 1.5rem; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px; margin-top: 3rem;">
        <h2 style="margin-bottom: 1rem; color: white;">Stay Updated with Fresh Content</h2>
        <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Subscribe to get the latest articles delivered to your email.</p>
        <form style="display: flex; gap: 0.5rem; max-width: 500px; margin: 0 auto;">
            <input type="email" placeholder="Enter your email" required style="flex: 1; padding: 0.85rem; background: rgba(255, 255, 255, 0.05); color: white; border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 6px; font-size: 0.9rem;">
            <button type="submit" class="btn" style="background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); padding: 0.85rem 1.5rem; font-weight: 600;">Subscribe</button>
        </form>
    </section>
@endsection
