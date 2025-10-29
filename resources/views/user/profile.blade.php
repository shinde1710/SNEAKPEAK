@extends('layouts.app')

@section('title', 'My Profile - SneakPeak')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">My Profile</h2>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-user-circle fa-5x text-primary"></i>
                    </div>
                    <h5 class="fw-bold">{{ $user->name }}</h5>
                    <p class="text-muted">{{ $user->email }}</p>
                    
                    <div class="mt-3">
                        <span class="badge bg-{{ $user->tier === 'platinum' ? 'dark' : ($user->tier === 'gold' ? 'warning' : ($user->tier === 'silver' ? 'secondary' : 'primary')) }} mb-2">
                            {{ ucfirst($user->tier) }} Member
                        </span>
                        <p class="mb-0"><strong>{{ $user->loyalty_points }}</strong> Loyalty Points</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Profile Information -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Profile Information</h5>
                    
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-control" value="{{ $user->phone }}">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary mt-3">Update Profile</button>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Change Password</h5>
                    
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Change Password</button>
                    </form>
                </div>
            </div>

            <!-- Saved Addresses -->
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Saved Addresses</h5>
                    
                    @forelse($addresses as $address)
                        <div class="border rounded p-3 mb-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-bold">{{ $address->full_name }}</h6>
                                    <p class="mb-0">{{ $address->address_line_1 }}, {{ $address->address_line_2 }}</p>
                                    <p class="mb-0">{{ $address->city }}, {{ $address->state }} - {{ $address->pincode }}</p>
                                    <p class="text-muted mb-0">{{ $address->phone }}</p>
                                    @if($address->is_default)
                                        <span class="badge bg-primary mt-1">Default</span>
                                    @endif
                                </div>
                                <div>
                                    <button class="btn btn-link text-primary p-0">Edit</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No saved addresses</p>
                    @endforelse
                    
                    <button class="btn btn-outline-primary mt-2">Add New Address</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
