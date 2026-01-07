@extends('layouts.admin')

@section('title', 'Event Details: ' . $event->title)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h4>Event Information</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Event Title:</strong> {{ $event->title }}</p>
                        <p><strong>Date:</strong> {{ $event->event_date->format('l, F j, Y') }}</p>
                        <p><strong>Time:</strong> {{ $event->event_time->format('g:i A') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Location:</strong> {{ $event->location }}</p>
                        <p><strong>Status:</strong> 
                            @if($event->event_date->isPast())
                                <span class="badge bg-secondary">Past Event</span>
                            @else
                                <span class="badge bg-success">Upcoming</span>
                            @endif
                        </p>
                        <p><strong>Created:</strong> {{ $event->created_at->format('M j, Y') }}</p>
                    </div>
                </div>
                @if($event->description)
                    <div class="mt-4">
                        <strong>Description:</strong><br>
                        {{ $event->description }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>Edit Event
                    </a>
                    @if(!$event->event_date->isPast())
                        <button class="btn btn-success">
                            <i class="bi bi-bell me-2"></i>Send Reminder
                        </button>
                    @endif
                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this event?')">
                            <i class="bi bi-trash me-2"></i>Delete Event
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @if(!$event->event_date->isPast())
            <div class="card">
                <div class="card-header">
                    <h5>Event Countdown</h5>
                </div>
                <div class="card-body text-center">
                    <h4>{{ $event->event_date->diffInDays(now()) }} days</h4>
                    <p class="text-muted">Until the event</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection