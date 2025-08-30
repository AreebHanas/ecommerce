@extends('layouts.app')
@section('content')
{{-- Home page based on index.html --}}

<!-- Banner Hero -->
<section class="hero-section position-relative text-white py-5 mb-5">
    <div class="container text-center py-5">
        <h1 class="display-4 fw-bold mb-3">Welcome to Zay Shop 🛒</h1>
        <p class="lead mb-4">Find the best products, categories, and deals every day!</p>
        <a href="{{ route('shop') }}" class="btn btn-light btn-lg rounded-pill fw-bold me-2 hover-grow">Shop Now</a>
        <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg rounded-pill fw-bold hover-grow">Learn More</a>
    </div>
</section>

<!-- Categories of The Month -->
<section class="container py-5">
    <div class="row text-center pt-3">
        <div class="col-lg-6 m-auto">
            <h2 class="h1 fw-bold text-success">Categories of The Month</h2>
            <p class="text-muted">Explore our most popular categories, hand-picked for you.</p>
        </div>
    </div>
    <div class="row text-center">
        @foreach($categories as $category)
        <div class="col-12 col-md-4 p-3 mt-3">
            <a href="{{ route('shop', ['category' => $category->slug]) }}" class="d-block text-decoration-none">
                @if($category->image && file_exists(public_path('storage/' . $category->image)))
                    <div class="category-image mx-auto rounded-circle overflow-hidden shadow-lg">
                        <img src="{{ asset('storage/' . $category->image) }}" 
                             class="img-fluid" 
                             alt="{{ $category->name }}">
                    </div>
                @else
                    <div class="category-image mx-auto rounded-circle overflow-hidden shadow-lg">
                        <img src="{{ asset('assets/img/category-placeholder.png') }}" 
                             class="img-fluid" 
                             alt="No image available">
                    </div>
                @endif
            </a>
            <h5 class="mt-3 mb-2 fw-semibold">{{ $category->name }}</h5>
            <p>
                <a class="btn btn-success px-4 py-2 rounded-pill fw-bold shadow-sm hover-grow" 
                   href="{{ route('shop', ['category' => $category->slug]) }}">
                    🛒 Go Shop
                </a>
            </p>
        </div>
        @endforeach
    </div>
</section>

<!-- Featured Products -->
<section class="bg-light">
    <div class="container py-5">
        <div class="row text-center py-3">
            <div class="col-lg-6 m-auto">
                <h2 class="h1 fw-bold text-success">Featured Products</h2>
                <p class="text-muted">Check out our top products this month ✨</p>
            </div>
        </div>
        <div class="row">
            @foreach($featuredProducts as $product)
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-card">
                    <a href="{{ route('product.show', $product->slug) }}">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 class="card-img-top rounded-top-4" 
                                 alt="{{ $product->name }}">
                        @else
                            <img src="{{ asset('assets/img/placeholder.png') }}" 
                                 class="card-img-top rounded-top-4" 
                                 alt="No image available">
                        @endif
                    </a>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                        <a href="{{ route('product.show', $product->slug) }}" 
                           class="btn btn-outline-success rounded-pill px-4 fw-semibold hover-grow">
                            View Product
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

{{-- Extra Styles --}}
<style>
/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #59ab6e 0%, #87c26a 100%);
    border-radius: 20px;
    transition: all 0.6s ease;
}

/* Button hover effect */
.hover-grow {
    transition: all 0.6s ease-in-out;
}
.hover-grow:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 128, 0, 0.25);
}

/* Category Image Fix */
.category-image {
    width: 180px;
    height: 180px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.category-image img:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/* Hover for cards */
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}

/* Section headings */
h1.h1 {
    font-size: 2.2rem;
    letter-spacing: 0.5px;
}

/* General smooth transition for links/images */
a, img {
    transition: all 0.3s ease;
}
</style>
