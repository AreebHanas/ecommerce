@extends('layouts.app')
@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success">Contact Us</h2>
        <p class="text-muted">Have questions? Reach out to us and we’ll get back to you as soon as possible.</p>
    </div>

    <!-- Contact Info Cards -->
    <div class="row text-center mb-5">
        <div class="col-md-4 mb-3">
            <div class="p-4 border rounded-4 shadow-sm hover-card">
                <i class="fa fa-map-marker-alt fa-2x text-success mb-2"></i>
                <h5 class="fw-bold mb-1">Address</h5>
                <p class="text-muted small">123 Main Street, Colombo, Sri Lanka</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-4 border rounded-4 shadow-sm hover-card">
                <i class="fa fa-envelope fa-2x text-success mb-2"></i>
                <h5 class="fw-bold mb-1">Email</h5>
                <p class="text-muted small">support@yourstore.com</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-4 border rounded-4 shadow-sm hover-card">
                <i class="fa fa-phone fa-2x text-success mb-2"></i>
                <h5 class="fw-bold mb-1">Phone</h5>
                <p class="text-muted small">+94 77 123 4567</p>
            </div>
        </div>
    </div>

    <!-- Contact Form -->
    <div class="row justify-content-center">
        <div class="col-lg-7">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST" class="p-4 border rounded-4 shadow-sm bg-white">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Name</label>
                    <input type="text" class="form-control rounded-pill" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control rounded-pill" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label fw-semibold">Message</label>
                    <textarea class="form-control rounded-4" id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-success rounded-pill px-4 hover-grow">Send Message</button>
            </form>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}

.hover-grow {
    transition: all 0.3s ease-in-out;
}
.hover-grow:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 6px 16px rgba(0,128,0,0.3);
}
</style>
@endsection
