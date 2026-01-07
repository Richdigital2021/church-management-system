@extends('layouts.admin')

@section('title', 'Donation Details #' . $donation->id)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h4>Donation Information</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Donation ID:</strong> #{{ $donation->id }}</p>
                        <p><strong>Member:</strong> 
                            @if($donation->member)
                                <a href="{{ route('admin.members.show', $donation->member) }}">
                                    {{ $donation->member->first_name }} {{ $donation->member->last_name }}
                                </a>
                            @else
                                Anonymous
                            @endif
                        </p>
                        <p><strong>Amount:</strong> <span class="fs-4 text-success">${{ number_format($donation->amount, 2) }}</span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Donation Type:</strong> <span class="badge bg-primary">{{ $donation->donation_type }}</span></p>
                        <p><strong>Donation Date:</strong> {{ $donation->donated_at->format('l, F j, Y g:i A') }}</p>
                        <p><strong>Recorded:</strong> {{ $donation->created_at->format('M j, Y g:i A') }}</p>
                    </div>
                </div>

                @if($donation->updated_at->gt($donation->created_at))
                    <div class="mt-3">
                        <p><strong>Last Updated:</strong> {{ $donation->updated_at->format('M j, Y g:i A') }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if($donation->member)
            <div class="card mt-4">
                <div class="card-header">
                    <h4>Member Donation History</h4>
                </div>
                <div class="card-body">
                    <p><strong>Member:</strong> {{ $donation->member->first_name }} {{ $donation->member->last_name }}</p>
                    <p><strong>Total Donations:</strong> ${{ number_format($donation->member->donations->sum('amount'), 2) }}</p>
                    <p><strong>Number of Donations:</strong> {{ $donation->member->donations->count() }}</p>
                    
                    @if($donation->member->donations->count() > 1)
                        <div class="mt-3">
                            <h5>Recent Donations</h5>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($donation->member->donations->take(10) as $member_donation)
                                            <tr class="{{ $member_donation->id == $donation->id ? 'table-primary' : '' }}">
                                                <td>{{ $member_donation->donated_at->format('M j, Y') }}</td>
                                                <td>{{ $member_donation->donation_type }}</td>
                                                <td>${{ number_format($member_donation->amount, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.donations.edit', $donation) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>Edit Donation
                    </a>
                    @if($donation->member)
                        <a href="{{ route('admin.members.show', $donation->member) }}" class="btn btn-info">
                            <i class="bi bi-person me-2"></i>View Member
                        </a>
                        <a href="{{ route('admin.donations.create') }}?member_id={{ $donation->member->id }}" class="btn btn-success">
                            <i class="bi bi-plus-circle me-2"></i>Add Another Donation
                        </a>
                    @endif
                    <form action="{{ route('admin.donations.destroy', $donation) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this donation?')">
                            <i class="bi bi-trash me-2"></i>Delete Donation
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Receipt Information</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">This donation has been recorded and is ready for receipt generation.</p>
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Generate Receipt
                    </button>
                    <button class="btn btn-outline-secondary">
                        <i class="bi bi-envelope me-2"></i>Email Receipt
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection