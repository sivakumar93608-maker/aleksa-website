@extends('layouts.admin')

@section('title', 'Create Event')

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="title">Event Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required>
                @error('title')
                    <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Event Description *</label>
                <textarea id="description" name="description" required>{{ old('description') }}</textarea>
                @error('description')
                    <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label for="event_date">Event Date & Time *</label>
                    <input type="datetime-local" id="event_date" name="event_date" value="{{ old('event_date') }}" required>
                    @error('event_date')
                        <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="type">Event Type *</label>
                    <select id="type" name="type" required>
                        <option value="">Select Type</option>
                        <option value="Training" {{ old('type') === 'Training' ? 'selected' : '' }}>Training</option>
                        <option value="Workshop" {{ old('type') === 'Workshop' ? 'selected' : '' }}>Workshop</option>
                        <option value="Internship" {{ old('type') === 'Internship' ? 'selected' : '' }}>Internship</option>
                    </select>
                    @error('type')
                        <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" required>
                    @error('location')
                        <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="capacity">Capacity (Optional)</label>
                    <input type="number" id="capacity" name="capacity" value="{{ old('capacity') }}" min="1">
                    @error('capacity')
                        <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="banner_image">Banner Image</label>
                <input type="file" id="banner_image" name="banner_image" accept="image/*">
                <p style="color: #6b7280; font-size: 0.9rem; margin-top: 0.5rem;">Max 2MB, JPEG/PNG/GIF</p>
                @error('banner_image')
                    <p style="color: #dc2626; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="published" value="1" {{ old('published') ? 'checked' : '' }}>
                    Publish this event
                </label>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Create Event</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
