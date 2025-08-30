@extends('layouts.app')
@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success">About Us</h2>
        <p class="text-muted">Learn more about our mission, values, and what drives us forward.</p>
    </div>

    <!-- About Content -->
    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <p class="fs-5 text-secondary">
                Welcome to our e-commerce store! We are dedicated to providing the best products at affordable prices.
                Our mission is to combine quality, affordability, and a seamless shopping experience for all our customers.
            </p>
            <p class="fs-5 text-secondary">
                Founded with the goal of simplifying online shopping, we carefully curate our products to ensure customer satisfaction.
                We believe in trust, transparency, and excellence in everything we do.
            </p>
        </div>
        <div class="col-lg-6">
            <img src="{{ asset('assets/img/about-us.jpg') }}" alt="About Us" class="img-fluid rounded-4 shadow-sm">
        </div>
    </div>

    <!-- Our Values Section -->
    <div class="row text-center g-4 mb-5">
        <div class="col-md-4">
            <div class="p-4 border rounded-4 shadow-sm hover-card">
                <i class="fa fa-shipping-fast fa-2x text-success mb-3"></i>
                <h5 class="fw-bold mb-2">Fast Delivery</h5>
                <p class="text-muted small">Get your orders delivered quickly with our reliable logistics partners.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border rounded-4 shadow-sm hover-card">
                <i class="fa fa-lock fa-2x text-success mb-3"></i>
                <h5 class="fw-bold mb-2">Secure Payment</h5>
                <p class="text-muted small">All transactions are encrypted and secure, keeping your data safe.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border rounded-4 shadow-sm hover-card">
                <i class="fa fa-star fa-2x text-success mb-3"></i>
                <h5 class="fw-bold mb-2">Quality Products</h5>
                <p class="text-muted small">We handpick each product to ensure top quality for our customers.</p>
            </div>
        </div>
    </div>

    <!-- Contact / Call to Action -->
    <div class="text-center">
        <h4 class="fw-bold text-success mb-3">Get in Touch</h4>
        <p class="text-secondary mb-4">Have questions or need assistance? Our team is always ready to help you.</p>
        <a href="{{ route('contact') }}" class="btn btn-success btn-lg rounded-pill px-4 hover-grow">Contact Us</a>
    </div>
</div>

@endsection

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
