@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow">🚀 Premium Software Solutions</span>
            <h1>Excellence Without <strong>Compromise</strong></h1>
            <p>Premium development and strategic consulting for MacBooks, iMacs, and high-performance technical systems. Aleksa's elite service destination.</p>
            <div class="hero-actions">
                <a href="{{ route('services') }}" class="btn btn-primary">Start Consultation →</a>
                <a href="{{ route('events.index') }}" class="btn btn-secondary">View Our Portfolio</a>
            </div>
        </div>
        <div class="hero-image">
            <div style="width: 100%; height: 450px; background: linear-gradient(135deg, rgba(0, 217, 255, 0.15) 0%, rgba(0, 184, 212, 0.08) 100%); border: 2px solid rgba(0, 217, 255, 0.3); border-radius: 20px; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; overflow: hidden; box-shadow: 0 0 50px rgba(0, 217, 255, 0.2), inset 0 0 50px rgba(0, 217, 255, 0.05);">
                <!-- Animated background -->
                <div style="position: absolute; inset: 0; background: radial-gradient(circle at 50% 50%, rgba(0, 217, 255, 0.1) 0%, transparent 70%); pointer-events: none;"></div>
                
                <!-- Aleksa System Display -->
                <div style="position: relative; z-index: 2; text-align: center;">
                    <!-- Screen -->
                    <div style="width: 320px; height: 220px; background: linear-gradient(135deg, #0a1520 0%, #0f1b2e 100%); border: 3px solid rgba(0, 217, 255, 0.5); border-radius: 12px 12px 0 0; margin-bottom: 0; box-shadow: 0 20px 60px rgba(0, 217, 255, 0.25), inset 0 0 30px rgba(0, 217, 255, 0.1); display: flex; align-items: center; justify-content: center; position: relative;">
                        <!-- Screen content -->
                        <div style="flex: 1; padding: 1.5rem; text-align: center;">
                            <div style="font-size: 2.5rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.5rem;">ALEKSA</div>
                            <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">Premium Software Solutions</div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                                <div style="padding: 0.5rem; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 6px; font-size: 0.7rem; color: var(--cyan);">▁▂▃▄▅</div>
                                <div style="padding: 0.5rem; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 6px; font-size: 0.7rem; color: var(--cyan);">●●●●●</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Laptop base/stand -->
                    <div style="width: 340px; height: 30px; background: linear-gradient(to bottom, rgba(0, 217, 255, 0.4), rgba(0, 217, 255, 0.2)); border: 2px solid rgba(0, 217, 255, 0.5); border-top: none; border-radius: 0 0 16px 16px; box-shadow: 0 10px 30px rgba(0, 217, 255, 0.2);"></div>
                    
                    <!-- Center stand/leg -->
                    <div style="width: 60px; height: 35px; background: linear-gradient(135deg, rgba(0, 217, 255, 0.3), rgba(0, 217, 255, 0.15)); border-radius: 8px; margin-top: -5px; margin-bottom: 1.5rem; box-shadow: 0 8px 20px rgba(0, 217, 255, 0.15);">
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--cyan); font-size: 0.9rem;">A</div>
                    </div>
                </div>
                
                <!-- Decorative elements -->
                <div style="position: absolute; bottom: 30px; left: 20px; width: 60px; height: 60px; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px;"></div>
                <div style="position: absolute; top: 30px; right: 20px; width: 80px; height: 80px; background: rgba(0, 217, 255, 0.03); border: 1px solid rgba(0, 217, 255, 0.15); border-radius: 16px;"></div>
            </div>
        </div>
    </section>

    <section class="section section-light">
        <div class="section-head">
            <span class="section-label">Why Choose Us?</span>
            <h2>Trusted technology partners for growing teams.</h2>
        </div>
        <div class="section-grid">
            <article class="card">
                <div class="card-icon">🚀</div>
                <h3>Innovation</h3>
                <p>We build modern software solutions using the latest tools, so your business stays ahead and scales with confidence.</p>
            </article>
            <article class="card">
                <div class="card-icon">👥</div>
                <h3>Experienced Team</h3>
                <p>Our developers, designers, and consultants work together to deliver polished applications and smooth project delivery.</p>
            </article>
            <article class="card">
                <div class="card-icon">⏱️</div>
                <h3>On-Time Delivery</h3>
                <p>We combine clear planning with strong execution so your projects launch on schedule without sacrificing quality.</p>
            </article>
        </div>
    </section>

    @if($featuredBlogs->count() > 0)
        <section class="section">
            <div class="section-head">
                <span class="section-label">Insights</span>
                <h2>Featured Blog Posts</h2>
            </div>
            <div class="section-grid">
                @foreach($featuredBlogs as $blog)
                    <article class="card">
                        @if($blog->image)
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="card-image" style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px; margin-bottom: 1rem;">
                        @endif
                        <p class="badge">{{ $blog->created_at->format('M d, Y') }}@if($blog->category) · {{ $blog->category }}@endif</p>
                        <h3>{{ $blog->title }}</h3>
                        <p>{{ Str::limit($blog->content, 150) }}</p>
                        <a href="{{ route('blogs.show', $blog) }}" class="btn btn-secondary">Read More</a>
                    </article>
                @endforeach
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('blogs.index') }}" class="btn">View All Blogs</a>
            </div>
        </section>
    @endif

    <!-- Professional Stats Section -->
    <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem; margin: 3rem 0; padding: 2rem; background: linear-gradient(135deg, rgba(0, 217, 255, 0.1) 0%, rgba(0, 217, 255, 0.05) 100%); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px;">
        <div style="text-align: center; padding: 1rem;">
            <div style="font-size: 2.5rem; font-weight: 700; color: var(--cyan); margin-bottom: 0.5rem;">1000+</div>
            <p style="color: var(--text-muted); margin: 0;">Professionals Trained</p>
        </div>
        <div style="text-align: center; padding: 1rem;">
            <div style="font-size: 2.5rem; font-weight: 700; color: var(--cyan); margin-bottom: 0.5rem;">500+</div>
            <p style="color: var(--text-muted); margin: 0;">Projects Completed</p>
        </div>
        <div style="text-align: center; padding: 1rem;">
            <div style="font-size: 2.5rem; font-weight: 700; color: var(--cyan); margin-bottom: 0.5rem;">95%</div>
            <p style="color: var(--text-muted); margin: 0;">Placement Success Rate</p>
        </div>
        <div style="text-align: center; padding: 1rem;">
            <div style="font-size: 2.5rem; font-weight: 700; color: var(--cyan); margin-bottom: 0.5rem;">8+</div>
            <p style="color: var(--text-muted); margin: 0;">Years of Excellence</p>
        </div>
    </section>

    <!-- Why Choose Section Expanded -->
    <section class="section" style="background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.1); border-radius: 12px; padding: 3rem 2rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="margin-bottom: 1rem; color: white;">Why Companies Choose Aleksa</h2>
            <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto;">Join hundreds of organizations that trust us for training, development, and innovative software solutions.</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div style="padding: 1.5rem; background: rgba(0, 217, 255, 0.02); border: 1px solid rgba(0, 217, 255, 0.15); border-radius: 8px;">
                <div style="font-size: 2rem; margin-bottom: 0.75rem;">🎓</div>
                <h4 style="color: white; margin-bottom: 0.75rem;">Industry Experts</h4>
                <p style="color: var(--text-muted); margin: 0; line-height: 1.6;">Learn from experienced professionals with 10+ years in the industry.</p>
            </div>
            <div style="padding: 1.5rem; background: rgba(0, 217, 255, 0.02); border: 1px solid rgba(0, 217, 255, 0.15); border-radius: 8px;">
                <div style="font-size: 2rem; margin-bottom: 0.75rem;">💼</div>
                <h4 style="color: white; margin-bottom: 0.75rem;">Real-World Projects</h4>
                <p style="color: var(--text-muted); margin: 0; line-height: 1.6;">Work on actual projects and build a strong portfolio.</p>
            </div>
            <div style="padding: 1.5rem; background: rgba(0, 217, 255, 0.02); border: 1px solid rgba(0, 217, 255, 0.15); border-radius: 8px;">
                <div style="font-size: 2rem; margin-bottom: 0.75rem;">🚀</div>
                <h4 style="color: white; margin-bottom: 0.75rem;">Career Support</h4>
                <p style="color: var(--text-muted); margin: 0; line-height: 1.6;">Get placement assistance and career guidance after completion.</p>
            </div>
            <div style="padding: 1.5rem; background: rgba(0, 217, 255, 0.02); border: 1px solid rgba(0, 217, 255, 0.15); border-radius: 8px;">
                <div style="font-size: 2rem; margin-bottom: 0.75rem;">🔄</div>
                <h4 style="color: white; margin-bottom: 0.75rem;">Flexible Learning</h4>
                <p style="color: var(--text-muted); margin: 0; line-height: 1.6;">Online and offline classes tailored to your schedule.</p>
            </div>
            <div style="padding: 1.5rem; background: rgba(0, 217, 255, 0.02); border: 1px solid rgba(0, 217, 255, 0.15); border-radius: 8px;">
                <div style="font-size: 2rem; margin-bottom: 0.75rem;">🏆</div>
                <h4 style="color: white; margin-bottom: 0.75rem;">Certified Programs</h4>
                <p style="color: var(--text-muted); margin: 0; line-height: 1.6;">Recognized certifications valued by top companies.</p>
            </div>
            <div style="padding: 1.5rem; background: rgba(0, 217, 255, 0.02); border: 1px solid rgba(0, 217, 255, 0.15); border-radius: 8px;">
                <div style="font-size: 2rem; margin-bottom: 0.75rem;">👥</div>
                <h4 style="color: white; margin-bottom: 0.75rem;">Community Access</h4>
                <p style="color: var(--text-muted); margin: 0; line-height: 1.6;">Lifetime access to our alumni network and resources.</p>
            </div>
        </div>
    </section>

    @if($upcomingEvents->count() > 0)
        <section class="section section-light">
            <div class="section-head">
                <span class="section-label">Events</span>
                <h2>Upcoming Events & Experiences</h2>
            </div>
            <div class="section-grid">
                @foreach($upcomingEvents as $event)
                    <article class="card">
                        @if($event->banner_image)
                            <img src="{{ asset('storage/' . $event->banner_image) }}" alt="{{ $event->title }}" class="card-image" style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px; margin-bottom: 1rem;">
                        @endif
                        <p class="badge">{{ $event->type }}</p>
                        <h3>{{ $event->title }}</h3>
                        <p>{{ Str::limit($event->description, 110) }}</p>
                        <p style="color: var(--text-muted); margin: 1rem 0 0.5rem; line-height: 1.8;">📅 {{ $event->event_date->format('M d, Y') }} · 📍 {{ $event->location }}</p>
                        <a href="{{ route('events.show', $event) }}" class="btn btn-secondary">View Details</a>
                    </article>
                @endforeach
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('events.index') }}" class="btn">View All Events</a>
            </div>
        </section>
    @endif

    <section class="section section-cta">
        <h2>Ready to start your next project?</h2>
        <p>Let’s collaborate on software that drives results, improves efficiency, and gives your business a competitive edge.</p>
        <a href="{{ route('contact') }}" class="btn">Contact Us Today</a>
    </section>
@endsection
