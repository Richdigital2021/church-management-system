@extends('layouts.admin')

@section('title', 'Events Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Events Management</h3>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
        <i class="bi bi-calendar-plus me-2"></i>Add New Event
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Event Title</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>{{ $event->title }}</td>
                            <td>{{ $event->event_date->format('M j, Y') }}</td>
                            <td>{{ $event->event_time->format('g:i A') }}</td>
                            <td>{{ $event->location }}</td>
                            <td>
                                @if($event->event_date->isPast())
                                    <span class="badge bg-secondary">Past</span>
                                @else
                                    <span class="badge bg-success">Upcoming</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.events.show', $event) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No events found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $events->links() }}
    </div>
</div>
@endsection