@extends('layouts.admin')

@section('title', 'Edit Event')

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Event Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}" required>
                @error('title')
                    <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Event Description *</label>
                <textarea id="description" name="description" required>{{ old('description', $event->description) }}</textarea>
                @error('description')
                    <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label for="event_date">Event Date & Time *</label>
                    <input type="datetime-local" id="event_date" name="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d\TH:i')) }}" required>
                    @error('event_date')
                        <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="type">Event Type *</label>
                    <select id="type" name="type" required>
                        <option value="">Select Type</option>
                        <option value="Training" {{ old('type', $event->type) === 'Training' ? 'selected' : '' }}>Training</option>
                        <option value="Workshop" {{ old('type', $event->type) === 'Workshop' ? 'selected' : '' }}>Workshop</option>
                        <option value="Internship" {{ old('type', $event->type) === 'Internship' ? 'selected' : '' }}>Internship</option>
                    </select>
                    @error('type')
                        <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $event->location) }}" required>
                    @error('location')
                        <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="capacity">Capacity (Optional)</label>
                    <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $event->capacity) }}" min="1">
                    @error('capacity')
                        <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="banner_image">Banner Image</label>
                @if($event->banner_image)
                    <p style="margin-bottom: 0.5rem; font-size: 0.9rem;">
                        <strong>Current image:</strong><br>
                        <img src="{{ asset('storage/' . $event->banner_image) }}" alt="{{ $event->title }}" style="max-height: 150px; margin-top: 0.5rem; border-radius: 4px;">
                    </p>
                @endif
                <input type="file" id="banner_image" name="banner_image" accept="image/*">
                <p style="color: #6b7280; font-size: 0.9rem; margin-top: 0.5rem;">Max 2MB, JPEG/PNG/GIF (leave blank to keep current image)</p>
                @error('banner_image')
                    <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="published" value="1" {{ old('published', $event->published) ? 'checked' : '' }}>
                    Publish this event
                </label>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Update Event</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
