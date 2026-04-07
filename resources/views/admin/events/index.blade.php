@extends('layouts.admin')

@section('title', 'Event Management')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="color: #1f2937;">All Events</h2>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">+ Create New Event</a>
    </div>

    @if($events->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Registrations</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                    <tr>
                        <td><strong>{{ Str::limit($event->title, 40) }}</strong></td>
                        <td>{{ $event->event_date->format('M d, Y H:i') }}</td>
                        <td>{{ Str::limit($event->location, 30) }}</td>
                        <td>
                            <span style="display: inline-block; background: #2563eb; color: white; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.85rem;">{{ $event->type }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.events.registrations', $event) }}" style="color: #2563eb; font-weight: 500;">
                                {{ $event->registrations()->count() }} {{ $event->capacity ? '/' . $event->capacity : '' }}
                            </a>
                        </td>
                        <td>
                            @if($event->published)
                                @if($event->event_date >= now())
                                    <span style="display: inline-block; background: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.85rem;">Upcoming</span>
                                @else
                                    <span style="display: inline-block; background: #e5e7eb; color: #374151; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.85rem;">Past</span>
                                @endif
                            @else
                                <span style="display: inline-block; background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.85rem;">Draft</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('admin.events.registrations', $event) }}" class="btn btn-sm btn-primary">Registrations</a>
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-secondary">Edit</a>
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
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
            {{ $events->links() }}
        </div>
    @else
        <p style="text-align: center; color: #6b7280; padding: 2rem;">No events found. <a href="{{ route('admin.events.create') }}">Create the first one</a>.</p>
    @endif
@endsection
