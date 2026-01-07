@extends('layouts.admin')

@section('title', 'Add New Donation')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h4>Add New Donation</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.donations.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="member_id" class="form-label">Member (Optional)</label>
                        <select class="form-select @error('member_id') is-invalid @enderror" id="member_id" name="member_id">
                            <option value="">Anonymous Donation</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->first_name }} {{ $member->last_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('member_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                   id="amount" name="amount" step="0.01" min="0" value="{{ old('amount') }}" required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="donation_type" class="form-label">Donation Type</label>
                        <select class="form-select @error('donation_type') is-invalid @enderror" id="donation_type" name="donation_type" required>
                            <option value="">Select Type</option>
                            <option value="Tithe" {{ old('donation_type') == 'Tithe' ? 'selected' : '' }}>Tithe</option>
                            <option value="Offering" {{ old('donation_type') == 'Offering' ? 'selected' : '' }}>Offering</option>
                            <option value="Project" {{ old('donation_type') == 'Project' ? 'selected' : '' }}>Project</option>
                        </select>
                        @error('donation_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="donated_at" class="form-label">Donation Date</label>
                        <input type="date" class="form-control @error('donated_at') is-invalid @enderror" 
                               id="donated_at" name="donated_at" value="{{ old('donated_at', now()->format('Y-m-d')) }}" required>
                        @error('donated_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Record Donation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection