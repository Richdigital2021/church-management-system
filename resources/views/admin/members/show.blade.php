@extends('layouts.admin')

@section('title', 'Member Details: ' . $member->first_name . ' ' . $member->last_name)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h4>Member Information</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Full Name:</strong> {{ $member->first_name }} {{ $member->last_name }}</p>
                        <p><strong>Email:</strong> {{ $member->email }}</p>
                        <p><strong>Phone:</strong> {{ $member->phone ?? 'N/A' }}</p>
                        <p><strong>Gender:</strong> {{ ucfirst($member->gender) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Date of Birth:</strong> {{ $member->date_of_birth->format('M j, Y') }}</p>
                        <p><strong>Age:</strong> {{ $member->date_of_birth->age }} years</p>
                        <p><strong>Ministry:</strong> {{ $member->ministry?->name ?? 'Not Assigned' }}</p>
                        <p><strong>Member Since:</strong> {{ $member->created_at->format('M j, Y') }}</p>
                    </div>
                </div>
                @if($member->address)
                    <div class="mt-3">
                        <strong>Address:</strong><br>
                        {{ nl2br($member->address) }}
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Donation History</h4>
            </div>
            <div class="card-body">
                @if($member->donations->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($member->donations as $donation)
                                    <tr>
                                        <td>{{ $donation->donated_at->format('M j, Y') }}</td>
                                        <td>{{ $donation->donation_type }}</td>
                                        <td>${{ number_format($donation->amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2">Total Donations:</th>
                                    <th>${{ number_format($member->donations->sum('amount'), 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No donations recorded for this member.</p>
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
                    <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>Edit Member
                    </a>
                    <a href="{{ route('admin.donations.create') }}?member_id={{ $member->id }}" class="btn btn-success">
                        <i class="bi bi-cash-stack me-2"></i>Add Donation
                    </a>
                    <form action="{{ route('admin.members.destroy', $member) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this member?')">
                            <i class="bi bi-trash me-2"></i>Delete Member
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @if($member->ministry)
            <div class="card">
                <div class="card-header">
                    <h5>Ministry Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Ministry:</strong> {{ $member->ministry->name }}</p>
                    <p><strong>Leader:</strong> {{ $member->ministry->leader_name }}</p>
                    @if($member->ministry->description)
                        <p><strong>Description:</strong><br>{{ $member->ministry->description }}</p>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection