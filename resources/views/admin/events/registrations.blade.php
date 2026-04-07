@extends('layouts.admin')

@section('title', 'Event Registrations')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="color: #1f2937; margin-bottom: 0.5rem;">{{ $event->title }}</h2>
            <p style="color: #6b7280;">{{ $event->event_date->format('F d, Y - H:i A') }} | {{ $event->location }}</p>
        </div>
        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Back to Events</a>
    </div>

    @if($registrations->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registrations as $registration)
                    <tr>
                        <td>{{ $registration->name }}</td>
                        <td><a href="mailto:{{ $registration->email }}">{{ $registration->email }}</a></td>
                        <td>{{ $registration->phone }}</td>
                        <td>{{ $registration->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
            <p style="color: #6b7280;">
                <strong>Total Registrations:</strong> {{ $registrations->total() }}
            </p>
            <div>
                {{ $registrations->links() }}
            </div>
        </div>
    @else
        <p style="text-align: center; color: #6b7280; padding: 2rem;">No registrations yet.</p>
    @endif
@endsection
