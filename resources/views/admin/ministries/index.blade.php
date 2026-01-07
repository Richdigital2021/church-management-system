@extends('layouts.admin')

@section('title', 'Ministries Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Ministries Management</h3>
    <a href="{{ route('admin.ministries.create') }}" class="btn btn-primary">
        <i class="bi bi-building-add me-2"></i>Add New Ministry
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ministry Name</th>
                        <th>Leader</th>
                        <th>Members Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ministries as $ministry)
                        <tr>
                            <td>{{ $ministry->name }}</td>
                            <td>{{ $ministry->leader_name }}</td>
                            <td>{{ $ministry->members_count }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.ministries.show', $ministry) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    <a href="{{ route('admin.ministries.edit', $ministry) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('admin.ministries.destroy', $ministry) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No ministries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $ministries->links() }}
    </div>
</div>
@endsection