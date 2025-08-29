@extends('layouts.app')
@section('content')
{{-- Shop page --}}
<div class="container py-5">
    <div class="row">
        <!-- Sidebar Categories -->
        <div class="col-lg-3 mb-4">
            <h1 class="h2 pb-4">Categories</h1>
            <ul class="list-unstyled">
                <li class="pb-2">
                    <a href="{{ route('shop') }}" 
                       class="{{ request('category') ? '' : 'fw-bold text-success' }}">
                        All Products
                    </a>
                </li>
                @foreach($categories as $cat)
                <li class="pb-2">
                    <a href="{{ route('shop', ['category' => $cat->slug]) }}"
                       class="{{ request('category') === $cat->slug ? 'fw-bold text-success' : '' }}">
                        {{ $cat->name }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Products -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4">
                    {{ isset($category) && $category ? $category->name : 'All Products' }}
                </h2>
                <span class="text-muted">{{ $products->total() }} items</span>
            </div>

            <div class="row">
                @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <a href="{{ route('product.show', $product->slug) }}">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $product->name }}">
                            @else
                                <img src="{{ asset('assets/img/placeholder.png') }}" 
                                     class="card-img-top" 
                                     alt="No image available">
                            @endif
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-truncate">{{ $product->description }}</p>
                            <span class="text-success fw-bold">Rs. {{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <a href="{{ route('product.show', $product->slug) }}" class="btn btn-sm btn-outline-success w-100">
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
