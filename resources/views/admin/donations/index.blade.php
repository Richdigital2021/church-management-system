@extends('layouts.admin')

@section('title', 'Donations Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Donations Management</h3>
    <a href="{{ route('admin.donations.create') }}" class="btn btn-primary">
        <i class="bi bi-cash-stack me-2"></i>Add New Donation
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <div class="text-center">
                    <h4 class="text-primary">${{ number_format($donations->sum('amount'), 2) }}</h4>
                    <small class="text-muted">Total Donations</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <h4 class="text-success">{{ $donations->where('donation_type', 'Tithe')->sum('amount') > 0 ? '$' . number_format($donations->where('donation_type', 'Tithe')->sum('amount'), 2) : '$0' }}</h4>
                    <small class="text-muted">Total Tithes</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <h4 class="text-info">{{ $donations->where('donation_type', 'Offering')->sum('amount') > 0 ? '$' . number_format($donations->where('donation_type', 'Offering')->sum('amount'), 2) : '$0' }}</h4>
                    <small class="text-muted">Total Offerings</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <h4 class="text-warning">{{ $donations->where('donation_type', 'Project')->sum('amount') > 0 ? '$' . number_format($donations->where('donation_type', 'Project')->sum('amount'), 2) : '$0' }}</h4>
                    <small class="text-muted">Project Funds</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Member</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donations->items() as $donation)
                        <tr>
                            <td>{{ $donation->donated_at->format('M j, Y') }}</td>
                            <td>
                                @if($donation->member)
                                    <a href="{{ route('admin.members.show', $donation->member) }}">
                                        {{ $donation->member->first_name }} {{ $donation->member->last_name }}
                                    </a>
                                @else
                                    Anonymous
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $donation->donation_type }}</span>
                            </td>
                            <td><strong>${{ number_format($donation->amount, 2) }}</strong></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.donations.show', $donation) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    <a href="{{ route('admin.donations.edit', $donation) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('admin.donations.destroy', $donation) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No donations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $donations->links() }}
    </div>
</div>
@endsection