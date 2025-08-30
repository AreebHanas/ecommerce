@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Page Title -->
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color:#59ab6e;">👤 My Profile</h2>
        <p class="text-muted">Manage your account details, security, and preferences</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            <!-- Profile Info -->
            <div class="card shadow-lg border-0 mb-4 rounded-4">
                <div class="card-header bg-white border-0 d-flex align-items-center">
                    <i class="fa fa-id-card me-2 text-success"></i>
                    <h5 class="mb-0 fw-bold">Profile Information</h5>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Password Update -->
            <div class="card shadow-lg border-0 mb-4 rounded-4">
                <div class="card-header bg-white border-0 d-flex align-items-center">
                    <i class="fa fa-lock me-2 text-primary"></i>
                    <h5 class="mb-0 fw-bold">Update Password</h5>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            <div class="card shadow-lg border-0 mb-4 rounded-4">
                <div class="card-header bg-white border-0 d-flex align-items-center">
                    <i class="fa fa-user-slash me-2 text-danger"></i>
                    <h5 class="mb-0 fw-bold text-danger">Delete Account</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning small mb-3">
                        <i class="fa fa-exclamation-triangle me-1"></i>
                        <strong>Warning:</strong> Once you delete your account, there is no going back. Please be sure.
                    </div>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Custom Styling -->
<style>
    .card {
        transition: all 0.3s ease-in-out;
    }
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .card-header h5 {
        font-size: 1.1rem;
    }
    .btn {
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 500;
    }
</style>
@endsection
