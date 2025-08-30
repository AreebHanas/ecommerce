@extends('layouts.app')
@section('content')
{{-- Shop page --}}
<div class="container py-5">
    <div class="row">
        <!-- Sidebar Categories -->
        <div class="col-lg-3 mb-4">
            <h2 class="h3 pb-4 fw-bold text-success">Categories</h2>
            <ul class="list-unstyled category-list">
                <li class="mb-2">
                    <a href="{{ route('shop') }}" 
                       class="category-link {{ request('category') ? '' : 'active' }}">
                        All Products
                    </a>
                </li>
                @foreach($categories as $cat)
                <li class="mb-2">
                    <a href="{{ route('shop', ['category' => $cat->slug]) }}"
                       class="category-link {{ request('category') === $cat->slug ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Products -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 fw-bold">
                    {{ isset($category) && $category ? $category->name : 'All Products' }}
                </h2>
                <span class="text-muted">{{ $products->total() }} items</span>
            </div>

            <div class="row">
                @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm hover-card">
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
                            <span class="text-success fw-bold">Rs. {{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <a href="{{ route('product.show', $product->slug) }}" 
                               class="btn btn-outline-success w-100 rounded-pill hover-grow">
                                View
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted">No products found in this category.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="row">
                <div class="d-flex justify-content-end">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Extra Styles --}}
<style>
/* Sidebar categories */
.category-list {
    padding-left: 0;
}
.category-link {
    display: block;
    padding: 10px 15px;
    border-radius: 10px;
    text-decoration: none;
    color: #333;
    font-weight: 500;
    transition: all 0.3s ease;
}
.category-link:hover {
    background-color: #d9f2e6;
    color: #2a7f4d;
    transform: translateX(3px);
}
.category-link.active {
    background-color: #59ab6e;
    color: #fff;
    font-weight: 600;
}

/* Card hover */
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}

/* Button hover effect */
.hover-grow {
    transition: all 0.3s ease-in-out;
}
.hover-grow:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 6px 16px rgba(0, 128, 0, 0.3);
}

/* Text truncate */
.card-text {
    min-height: 40px;
}

/* Rounded product images */
.card-img-top {
    object-fit: cover;
    height: 200px;
}
</style>
