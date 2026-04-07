@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <section style="padding: 2rem 0; margin-bottom: 2rem; border-bottom: 2px solid #e5e7eb;">
        <div style="display: flex; gap: 1rem; align-items: start; margin-bottom: 1rem;">
            <h1 style="color: #1f2937; margin: 0;">{{ $event->title }}</h1>
            <span style="display: inline-block; background: #2563eb; color: white; padding: 0.5rem 1rem; border-radius: 4px; font-size: 0.9rem; white-space: nowrap;">{{ $event->type }}</span>
        </div>
        <p style="color: #6b7280; font-size: 0.95rem;">
            📅 {{ $event->event_date->format('F d, Y - h:i A') }} | 
            📍 {{ $event->location }} |
            👥 {{ $registrationCount }} Registered
        </p>
    </section>

    <section style="display: grid; grid-template-columns: 1fr 350px; gap: 3rem;">
        <!-- Main Content -->
        <div>
            @if($event->banner_image)
                <img src="{{ asset('storage/' . $event->banner_image) }}" alt="{{ $event->title }}" style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px; margin-bottom: 2rem; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
            @endif

            <div style="background: white; padding: 2rem; border-radius: 8px; line-height: 1.8; color: #333; margin-bottom: 2rem;">
                <h2 style="color: #1f2937; margin-bottom: 1rem;">Event Details</h2>
                {!! nl2br(e($event->description)) !!}
            </div>

            <div style="background: #f9fafb; padding: 2rem; border-radius: 8px; border-left: 4px solid #2563eb;">
                <h2 style="color: #1f2937; margin-bottom: 1rem;">Event Information</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div>
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.25rem;">Date & Time</p>
                        <p style="font-weight: 500; font-size: 1.1rem;">{{ $event->event_date->format('F d, Y') }}</p>
                        <p style="color: #6b7280;">{{ $event->event_date->format('h:i A') }}</p>
                    </div>
                    <div>
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.25rem;">Location</p>
                        <p style="font-weight: 500; font-size: 1.1rem;">{{ $event->location }}</p>
                    </div>
                    @if($event->capacity)
                        <div>
                            <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.25rem;">Capacity</p>
                            <p style="font-weight: 500; font-size: 1.1rem;">{{ $registrationCount }}/{{ $event->capacity }}</p>
                        </div>
                    @endif
                    <div>
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.25rem;">Event Type</p>
                        <p style="font-weight: 500; font-size: 1.1rem;">{{ $event->type }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar - Registration Form -->
        <aside>
            <div class="card" style="position: sticky; top: 20px;">
                <h3 style="margin-bottom: 1.5rem; color: #1f2937;">Register for Event</h3>

                @if(now() > $event->event_date)
                    <div class="alert alert-info">
                        This event has already passed.
                    </div>
                @else
                    @if(session('registration_success'))
                        <div class="alert alert-success">
                            {{ session('registration_success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-error">
                            <ul style="list-style-position: inside;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('events.register', $event) }}" method="POST">
                        @csrf
                        <div style="margin-bottom: 1.5rem;">
                            <label for="name" style="display: block; margin-bottom: 0.5rem; color: #1f2937; font-weight: 500;">Full Name</label>
                            <input type="text" id="name" name="name" required value="{{ old('name') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem;">
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label for="email" style="display: block; margin-bottom: 0.5rem; color: #1f2937; font-weight: 500;">Email Address</label>
                            <input type="email" id="email" name="email" required value="{{ old('email') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem;">
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label for="phone" style="display: block; margin-bottom: 0.5rem; color: #1f2937; font-weight: 500;">Phone Number</label>
                            <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem;">
                        </div>

                        <button type="submit" class="btn" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem;">Register Now</button>
                    </form>

                    <p style="color: #6b7280; font-size: 0.85rem; text-align: center;">
                        ✅ Free registration | 📧 Confirmation email will be sent
                    </p>
                @endif
            </div>

            @auth
                @if(auth()->user()->is_admin)
                    <div class="card" style="margin-top: 1rem; background: #f9fafb;">
                        <p style="margin-bottom: 0.5rem;"><strong>Admin Actions:</strong></p>
                        <a href="{{ route('admin.events.edit', $event) }}" class="btn" style="display: block; margin-bottom: 0.5rem; padding: 0.5rem; text-align: center; font-size: 0.9rem;">Edit Event</a>
                        <a href="{{ route('admin.events.registrations', $event) }}" class="btn btn-secondary" style="display: block; padding: 0.5rem; text-align: center; font-size: 0.9rem;">View Registrations</a>
                    </div>
                @endif
            @endauth

            <div class="card" style="margin-top: 1rem;">
                <h3 style="margin-bottom: 1rem;">Event Duration</h3>
                <p style="color: #6b7280;">Full-day event starting at {{ $event->event_date->format('h:i A') }}</p>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 1rem;">What to Bring</h3>
                <ul style="list-style-position: inside; color: #6b7280;">
                    <li>Laptop/Tablet</li>
                    <li>Notebook</li>
                    <li>ID for verification</li>
                </ul>
            </div>
        </aside>
    </section>

    <section style="margin-top: 3rem; text-align: center;">
        <a href="{{ route('events.index') }}" class="btn btn-secondary">Back to Events</a>
    </section>
@endsection
