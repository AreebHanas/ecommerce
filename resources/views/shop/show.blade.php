@extends('layouts.app')
@section('content')
<div class="container py-5">
  <div class="row g-5">
    <!-- Product Images -->
    <div class="col-lg-6">
      @if($product->images->count())
        <div id="productCarousel" class="carousel slide">
          <div class="carousel-inner">
            @foreach($product->images as $key => $img)
              <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                <img src="{{ asset('storage/'.$img->image) }}" 
                     class="d-block w-100 main-carousel-image" 
                     alt="{{ $product->name }}">
              </div>
            @endforeach
          </div>
        </div>

        <!-- Thumbnails -->
        <div class="d-flex gap-2 mt-3 overflow-auto">
          @foreach($product->images as $key => $img)
            <img src="{{ asset('storage/'.$img->image) }}" 
                 class="img-thumbnail thumb-image" 
                 data-bs-target="#productCarousel"
                 data-bs-slide-to="{{ $key }}"
                 alt="{{ $product->name }}">
          @endforeach
        </div>
      @else
        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid main-carousel-image" alt="{{ $product->name }}">
      @endif
    </div>

    <!-- Product Info -->
    <div class="col-lg-6">
      <h2 class="fw-bold">{{ $product->name }}</h2>
      <p class="text-muted">{{ $product->description }}</p>
      <h4 class="text-success fw-bold mb-4">Rs. {{ number_format($product->price, 2) }}</h4>

      <form action="{{ route('cart.add') }}" method="POST" class="d-flex flex-column gap-3">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <div class="d-flex align-items-center gap-3">
          <label for="quantity" class="form-label mb-0">Quantity</label>
          <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control" style="width:100px;">
        </div>
        <button type="submit" class="btn btn-success btn-lg fw-bold rounded-pill hover-grow">Add to Cart</button>
      </form>
    </div>
  </div>

  <!-- Related Products -->
  @if($relatedProducts->count())
  <div class="mt-5">
    <h3 class="fw-bold mb-4">Related Products</h3>
    <div class="row">
      @foreach($relatedProducts as $related)
      <div class="col-md-3 col-6 mb-4">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <a href="{{ route('product.show', $related->slug) }}">
            <img src="{{ asset('storage/' . $related->image) }}" class="card-img-top rounded-top-3" alt="{{ $related->name }}">
          </a>
          <div class="card-body text-center">
            <h6 class="card-title">{{ $related->name }}</h6>
            <p class="text-success fw-bold">Rs. {{ number_format($related->price, 2) }}</p>
            <a href="{{ route('product.show', $related->slug) }}" class="btn btn-sm btn-outline-success rounded-pill hover-grow">View</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
  @endif
</div>

@endsection

<style>
.main-carousel-image {
  width: 100%;
  height: 500px; /* Fixed height */
  object-fit: cover; /* Keep aspect ratio and crop */
  border-radius: 12px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.main-carousel-image:hover {
  transform: scale(1.02);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.thumb-image {
  width: 80px;
  height: 80px;
  object-fit: cover;
  cursor: pointer;
  border-radius: 8px;
  border: 2px solid transparent;
  transition: transform 0.3s ease, border 0.3s ease;
}
.thumb-image:hover {
  transform: scale(1.1);
  border: 2px solid #59ab6e;
}

.hover-grow {
  transition: all 0.3s ease-in-out;
}
.hover-grow:hover {
  transform: translateY(-2px) scale(1.05);
  box-shadow: 0 6px 16px rgba(0,128,0,0.3);
}

.hover-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}
</style>
