@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Members</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMembers }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Ministries</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMinistries }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-building fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Events</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEvents }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-calendar-event fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Donations</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($totalDonations, 2) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-cash-coin fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Recent Members</h6>
            </div>
            <div class="card-body">
                @if($recentMembers->count() > 0)
                    @foreach($recentMembers as $member)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <div class="bg-primary rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    {{ strtoupper(substr($member->first_name, 0, 1)) . strtoupper(substr($member->last_name, 0, 1)) }}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">{{ $member->first_name }} {{ $member->last_name }}</h6>
                                <div class="text-muted small">{{ $member->email }}</div>
                            </div>
                            <div class="flex-shrink-0">
                                <small class="text-muted">{{ $member->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No recent members found.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <a href="{{ route('admin.members.create') }}" class="btn btn-primary w-100">
                            <i class="bi bi-person-plus me-2"></i>Add Member
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('admin.events.create') }}" class="btn btn-info w-100">
                            <i class="bi bi-calendar-plus me-2"></i>Create Event
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('admin.donations.create') }}" class="btn btn-success w-100">
                            <i class="bi bi-cash-stack me-2"></i>Add Donation
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('admin.ministries.create') }}" class="btn btn-secondary w-100">
                            <i class="bi bi-building-add me-2"></i>Add Ministry
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection