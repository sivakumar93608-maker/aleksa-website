@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="stats">
        <div class="stat-card">
            <div class="stat-value">{{ $totalBlogs }}</div>
            <div class="stat-label">Blog Posts</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $totalEvents }}</div>
            <div class="stat-label">Events</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $totalRegistrations }}</div>
            <div class="stat-label">Event Registrations</div>
        </div>
    </div>

    <h2 style="margin-top: 2rem; margin-bottom: 1rem; color: #1f2937;">Upcoming Events</h2>
    @if($upcomingEvents->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Event Title</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Registrations</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($upcomingEvents as $event)
                    <tr>
                        <td>{{ $event->title }}</td>
                        <td>{{ $event->event_date->format('M d, Y H:i') }}</td>
                        <td>{{ $event->location }}</td>
                        <td>
                            <span style="display: inline-block; background: #2563eb; color: white; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.85rem;">{{ $event->type }}</span>
                        </td>
                        <td>{{ $event->registrations()->count() }}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('admin.events.registrations', $event) }}" class="btn btn-sm btn-primary">View Registrations</a>
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-secondary">Edit</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #6b7280;">No upcoming events.</p>
    @endif

    <div style="margin-top: 2rem; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <h2 style="margin-bottom: 1rem; color: #1f2937;">Quick Actions</h2>
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary" style="display: inline-block; text-align: center; padding: 0.75rem;">+ Create New Blog Post</a>
                <a href="{{ route('admin.events.create') }}" class="btn btn-primary" style="display: inline-block; text-align: center; padding: 0.75rem;">+ Create New Event</a>
            </div>
        </div>

        <div>
            <h2 style="margin-bottom: 1rem; color: #1f2937;">Recent Changes</h2>
            <p style="color: #6b7280;">All changes are automatically saved and synced across the platform.</p>
        </div>
    </div>
@endsection
