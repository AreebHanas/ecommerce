@extends('layouts.app')
@section('content')
<div class="container py-5">
  <div class="row">
    <div class="col-lg-6">
      {{-- Product Images Carousel --}}
      @if($product->images->count())
        <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            @foreach($product->images as $key => $img)
              <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                <img src="{{ asset('storage/'.$img->image) }}" class="d-block w-100" alt="{{ $product->name }}">
              </div>
            @endforeach
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      @else
        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid w-75" alt="{{ $product->name }}">
      @endif
    </div>

    <div class="col-lg-6">
      <h2>{{ $product->name }}</h2>
      <p>{{ $product->description }}</p>
      <h4 class="text-success">Rs. {{ number_format($product->price, 2) }}</h4>
      <form action="{{ route('cart.add') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <div class="mb-3">
          <label for="quantity" class="form-label">Quantity</label>
          <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control" style="width:100px;">
        </div>
        <button type="submit" class="btn btn-primary">Add to Cart</button>
      </form>
    </div>
  </div>

  <!-- Related Products -->
  @if($relatedProducts->count())
  <div class="row mt-5">
    <h3>Related Products</h3>
    @foreach($relatedProducts as $related)
      <div class="col-md-3 col-6 mb-4">
        <div class="card h-100">
          <a href="{{ route('product.show', $related->slug) }}">
            <img src="{{ asset('storage/' . $related->image) }}" class="card-img-top" alt="{{ $related->name }}">
          </a>
          <div class="card-body">
            <h6 class="card-title">{{ $related->name }}</h6>
            <p class="text-success">Rs. {{ number_format($related->price, 2) }}</p>
            <a href="{{ route('product.show', $related->slug) }}" class="btn btn-sm btn-success">View</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  @endif
</div>
@endsection
