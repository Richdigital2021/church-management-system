@extends('layouts.admin')

@section('title', 'Edit Ministry')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h4>Edit Ministry: {{ $ministry->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.ministries.update', $ministry) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Ministry Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $ministry->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="leader_name" class="form-label">Leader Name</label>
                        <input type="text" class="form-control @error('leader_name') is-invalid @enderror" 
                               id="leader_name" name="leader_name" value="{{ old('leader_name', $ministry->leader_name) }}" required>
                        @error('leader_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4">{{ old('description', $ministry->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.ministries.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Ministry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection