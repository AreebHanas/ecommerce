@extends('layouts.app')
@section('content')
{{-- Home page based on index.html --}}

<!-- Banner Hero -->
<div id="template-mo-zay-hero-carousel" class="carousel slide" data-bs-ride="carousel">
    {{-- Dynamic carousel content can be added here --}}
</div>

<!-- Categories of The Month -->
<section class="container py-5">
    <div class="row text-center pt-3">
        <div class="col-lg-6 m-auto">
            <h1 class="h1">Categories of The Month</h1>
            <p></p>
        </div>
    </div>
    <div class="row">
        @foreach($categories as $category)
        <div class="col-12 col-md-4 p-5 mt-3">
            <a href="{{ route('shop', ['category' => $category->slug]) }}">
                @if($category->image && file_exists(public_path('storage/' . $category->image)))
                    <img src="{{ asset('storage/' . $category->image) }}" 
                         class="rounded-circle img-fluid border" 
                         alt="{{ $category->name }}">
                @else
                    <img src="{{ asset('assets/img/category-placeholder.png') }}" 
                         class="rounded-circle img-fluid border" 
                         alt="No image available">
                @endif
            </a>
            <h5 class="text-center mt-3 mb-3">{{ $category->name }}</h5>
            <p class="text-center">
                <a class="btn btn-success" href="{{ route('shop', ['category' => $category->slug]) }}">
                    Go Shop
                </a>
            </p>
        </div>
        @endforeach
    </div>
</section>


<!-- Featured Product -->
<section class="bg-light">
    <div class="container py-5">
        <div class="row text-center py-3">
            <div class="col-lg-6 m-auto">
                <h1 class="h1">Featured Products</h1>
            </div>
        </div>
        <div class="row">
            @foreach($featuredProducts as $product)
            <div class="col-12 col-md-4 mb-4">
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
                        <p class="card-text">{{ $product->description }}</p>
                        <a href="{{ route('product.show', $product->slug) }}" class="btn btn-success">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Footer -->
@endsection
