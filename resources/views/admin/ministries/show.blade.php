@extends('layouts.admin')

@section('title', 'Ministry Details: ' . $ministry->name)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h4>Ministry Information</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Ministry Name:</strong> {{ $ministry->name }}</p>
                        <p><strong>Leader:</strong> {{ $ministry->leader_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Total Members:</strong> {{ $ministry->members->count() }}</p>
                        <p><strong>Created:</strong> {{ $ministry->created_at->format('M j, Y') }}</p>
                    </div>
                </div>
                @if($ministry->description)
                    <div class="mt-3">
                        <strong>Description:</strong><br>
                        {{ $ministry->description }}
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Ministry Members ({{ $ministry->members->count() }})</h4>
            </div>
            <div class="card-body">
                @if($ministry->members->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ministry->members as $member)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.members.show', $member) }}">
                                                {{ $member->first_name }} {{ $member->last_name }}
                                            </a>
                                        </td>
                                        <td>{{ $member->email }}</td>
                                        <td>{{ $member->phone ?? 'N/A' }}</td>
                                        <td>{{ $member->created_at->format('M j, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No members assigned to this ministry yet.</p>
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
                    <a href="{{ route('admin.ministries.edit', $ministry) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>Edit Ministry
                    </a>
                    <a href="{{ route('admin.members.create') }}?ministry_id={{ $ministry->id }}" class="btn btn-success">
                        <i class="bi bi-person-plus me-2"></i>Add Member
                    </a>
                    <form action="{{ route('admin.ministries.destroy', $ministry) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this ministry?')">
                            <i class="bi bi-trash me-2"></i>Delete Ministry
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <h4>{{ $ministry->members->count() }}</h4>
                        <small class="text-muted">Total Members</small>
                    </div>
                    <div class="col-6 mb-3">
                        <h4>{{ $ministry->members->where('gender', 'male')->count() }}</h4>
                        <small class="text-muted">Male</small>
                    </div>
                    <div class="col-6">
                        <h4>{{ $ministry->members->where('gender', 'female')->count() }}</h4>
                        <small class="text-muted">Female</small>
                    </div>
                    <div class="col-6">
                        <h4>{{ $ministry->members->sum(function($m) { return $m->donations->sum('amount'); }) > 0 ? '$' . number_format($ministry->members->sum(function($m) { return $m->donations->sum('amount'); }), 2) : '$0' }}</h4>
                        <small class="text-muted">Total Donations</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection