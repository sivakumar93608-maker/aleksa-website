@extends('layouts.app')

@section('title', 'Events')

@section('content')
    <section class="hero" style="grid-template-columns: 1fr; text-align: center;">
        <div>
            <h1 style="color: white; margin-bottom: 1rem;">Our Events & Programs</h1>
            <p style="color: var(--text-muted); font-size: 1.1rem;">Join training sessions, workshops, and internship programs designed to elevate your career</p>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section" style="margin-bottom: 2rem;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 2rem;">
            <div style="background: rgba(0, 217, 255, 0.08); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px; padding: 1.5rem; text-align: center;">
                <div style="font-size: 2.5rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.5rem;">{{ $events->total() ?? 0 }}+</div>
                <p style="color: var(--text-muted);">Active Events</p>
            </div>
            <div style="background: rgba(0, 217, 255, 0.08); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px; padding: 1.5rem; text-align: center;">
                <div style="font-size: 2.5rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.5rem;">1000+</div>
                <p style="color: var(--text-muted);">Participants Trained</p>
            </div>
            <div style="background: rgba(0, 217, 255, 0.08); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px; padding: 1.5rem; text-align: center;">
                <div style="font-size: 2.5rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.5rem;">50+</div>
                <p style="color: var(--text-muted);">Expert Mentors</p>
            </div>
            <div style="background: rgba(0, 217, 255, 0.08); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px; padding: 1.5rem; text-align: center;">
                <div style="font-size: 2.5rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.5rem;">95%</div>
                <p style="color: var(--text-muted);">Success Rate</p>
            </div>
        </div>
    </section>

    <!-- Event Type Cards -->
    <section class="section section-light" style="margin-bottom: 3rem;">
        <div class="section-head">
            <span class="section-label">Explore</span>
            <h2>Event Categories</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 2rem;">
            <div style="background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px; padding: 2rem; text-align: center; transition: all 0.3s; cursor: pointer;" onmouseover="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 30px rgba(0, 217, 255, 0.2)'" onmouseout="this.style.borderColor='rgba(0, 217, 255, 0.2)'; this.style.boxShadow='none'">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🎓</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Training Programs</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">Hands-on training sessions to master new technologies and skills</p>
                <div style="color: var(--cyan); font-weight: 600;">15+ Programs</div>
            </div>
            <div style="background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px; padding: 2rem; text-align: center; transition: all 0.3s; cursor: pointer;" onmouseover="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 30px rgba(0, 217, 255, 0.2)'" onmouseout="this.style.borderColor='rgba(0, 217, 255, 0.2)'; this.style.boxShadow='none'">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🛠️</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Workshops</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">Interactive workshops covering industry best practices and tools</p>
                <div style="color: var(--cyan); font-weight: 600;">8+ Workshops</div>
            </div>
            <div style="background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px; padding: 2rem; text-align: center; transition: all 0.3s; cursor: pointer;" onmouseover="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 30px rgba(0, 217, 255, 0.2)'" onmouseout="this.style.borderColor='rgba(0, 217, 255, 0.2)'; this.style.boxShadow='none'">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">💼</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Internships</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">Real-world internship opportunities to jumpstart your career</p>
                <div style="color: var(--cyan); font-weight: 600;">12+ Available</div>
            </div>
        </div>
    </section>

    <!-- Main Content & Sidebar -->
    <section style="display: grid; grid-template-columns: 1fr 300px; gap: 3rem;">
        <!-- Main Events List -->
        <div>
            <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="color: white; margin: 0;">Upcoming Events</h2>
                <div style="display: flex; gap: 1rem;">
                    <button style="background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); color: var(--cyan); padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-weight: 500; transition: all 0.3s;" onmouseover="this.style.background='rgba(0, 217, 255, 0.2)'" onmouseout="this.style.background='rgba(0, 217, 255, 0.1)'">📅 Calendar</button>
                    <button style="background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); color: var(--cyan); padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-weight: 500; transition: all 0.3s;" onmouseover="this.style.background='rgba(0, 217, 255, 0.2)'" onmouseout="this.style.background='rgba(0, 217, 255, 0.1)'">⬇️ Sort</button>
                </div>
            </div>

            @if($events->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 2rem;">
                    @foreach($events as $event)
                        <div class="card" style="border-left: 4px solid var(--cyan); overflow: hidden;">
                            <div style="display: grid; grid-template-columns: 200px 1fr; gap: 2rem; align-items: start;">
                                @if($event->banner_image)
                                    <img src="{{ asset('storage/' . $event->banner_image) }}" alt="{{ $event->title }}" style="width: 100%; height: 160px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <div style="width: 100%; height: 160px; background: linear-gradient(135deg, rgba(0, 217, 255, 0.1) 0%, rgba(0, 184, 212, 0.05) 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--cyan); font-size: 2rem;">
                                        📅
                                    </div>
                                @endif
                                <div>
                                    <div style="display: flex; gap: 0.75rem; margin-bottom: 1rem;">
                                        <span style="display: inline-block; background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); padding: 0.35rem 0.75rem; border-radius: 6px; font-size: 0.8rem; font-weight: 600;">{{ $event->type }}</span>
                                        <span style="display: inline-block; background: rgba(0, 217, 255, 0.1); color: var(--cyan); padding: 0.35rem 0.75rem; border-radius: 6px; font-size: 0.8rem;">{{ $event->capacity }} Seats</span>
                                    </div>
                                    <h3 style="color: white; margin-bottom: 0.75rem; font-size: 1.3rem;">{{ $event->title }}</h3>
                                    <div style="color: var(--text-muted); margin-bottom: 1rem; display: flex; flex-direction: column; gap: 0.5rem;">
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <span style="color: var(--cyan);">📅</span>
                                            <span>{{ $event->event_date->format('F d, Y - H:i A') }}</span>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <span style="color: var(--cyan);">📍</span>
                                            <span>{{ $event->location }}</span>
                                        </div>
                                    </div>
                                    <p style="color: var(--text-muted); margin-bottom: 1rem; line-height: 1.6;">{{ Str::limit($event->description, 180) }}</p>
                                    <div style="display: flex; gap: 1rem;">
                                        <a href="{{ route('events.show', $event) }}" class="btn" style="padding: 0.6rem 1.5rem; font-size: 0.9rem;">View Details →</a>
                                        <a href="{{ route('events.show', $event) }}" style="display: inline-flex; align-items: center; gap: 0.5rem; color: var(--cyan); font-weight: 600; transition: all 0.3s;" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform='translateX(0)'">
                                            Register Now ✓
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="margin-top: 3rem; display: flex; justify-content: center;">
                    {{ $events->links() }}
                </div>
            @else
                <div style="background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px; padding: 3rem; text-align: center;">
                    <p style="color: var(--text-muted); font-size: 1.1rem;">No upcoming events at the moment. Check back soon! 🎯</p>
                </div>
            @endif

            @if($pastEvents->count() > 0)
                <div style="margin-top: 4rem;">
                    <h2 style="color: white; margin-bottom: 2rem;">Past Events</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem;">
                        @foreach($pastEvents as $event)
                            <div class="card" style="opacity: 0.7; text-align: center;">
                                <div style="font-size: 2rem; margin-bottom: 0.75rem;">✓</div>
                                <h3 style="color: white; margin-bottom: 0.5rem; text-decoration: line-through;">{{ Str::limit($event->title, 25) }}</h3>
                                <p style="color: var(--text-muted); font-size: 0.9rem;">{{ $event->event_date->format('M d, Y') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Enhanced Sidebar -->
        <aside style="display: flex; flex-direction: column; gap: 2rem;">
            <!-- Filter Section -->
            <div class="card" style="border-top: 3px solid var(--cyan);">
                <h3 style="color: white; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="color: var(--cyan);">🔍</span> Filter by Type
                </h3>
                @php
                    $types = ['Training', 'Workshop', 'Internship'];
                @endphp
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @foreach($types as $type)
                        <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; transition: all 0.3s;">
                            <input type="checkbox" style="cursor: pointer; accent-color: var(--cyan);">
                            <span style="color: var(--text-muted); font-weight: 500;">{{ $type }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Upcoming Dates Section -->
            <div class="card" style="border-top: 3px solid var(--cyan);">
                <h3 style="color: white; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="color: var(--cyan);">📅</span> Upcoming Dates
                </h3>
                @php
                    $upcomingDates = \App\Models\Event::where('published', true)
                        ->where('event_date', '>=', now())
                        ->orderBy('event_date')
                        ->limit(5)
                        ->get();
                @endphp
                @foreach($upcomingDates as $upcomingEvent)
                    <div style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                        <a href="{{ route('events.show', $upcomingEvent) }}" style="font-weight: 600; color: white; display: block; margin-bottom: 0.5rem; transition: color 0.3s; text-decoration: none;" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='white'">
                            {{ Str::limit($upcomingEvent->title, 28) }}
                        </a>
                        <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--cyan); font-size: 0.85rem;">
                            <span>📅</span>
                            <span>{{ $upcomingEvent->event_date->format('M d') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Call to Action -->
            <div style="background: linear-gradient(135deg, rgba(0, 217, 255, 0.15) 0%, rgba(0, 184, 212, 0.08) 100%); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 12px; padding: 2rem; text-align: center;">
                <div style="font-size: 2rem; margin-bottom: 1rem;">🚀</div>
                <h3 style="color: white; margin-bottom: 1rem;">We're Hiring!</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; line-height: 1.6;">Join our exciting internship programs and launch your tech career with us.</p>
                <a href="{{ route('contact') }}" class="btn" style="width: 100%; padding: 0.75rem;">Apply Now</a>
                <p style="color: var(--text-muted); font-size: 0.8rem; margin-top: 1rem;">Limited spots available ⭐</p>
            </div>

            <!-- Quick Stats -->
            <div class="card">
                <h3 style="color: white; margin-bottom: 1rem;">Quick Stats</h3>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                        <span style="color: var(--text-muted);">Active Events</span>
                        <span style="color: var(--cyan); font-weight: 700;">{{ $events->total() ?? 0 }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                        <span style="color: var(--text-muted);">This Month</span>
                        <span style="color: var(--cyan); font-weight: 700;">{{ $events->count() }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: var(--text-muted);">Participants</span>
                        <span style="color: var(--cyan); font-weight: 700;">1000+</span>
                    </div>
                </div>
            </div>
        </aside>
    </section>
@endsection
