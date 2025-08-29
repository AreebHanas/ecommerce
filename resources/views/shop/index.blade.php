@extends('layouts.app')

@section('content')
  <div class="shop-grid">
    <aside class="sidebar">
      <h4>Categories</h4>
      <ul>
        <li><a href="{{ route('shop') }}" @if(!request('category')) class="active" @endif>All</a></li>
        @foreach($categories as $cat)
          <li><a href="{{ route('shop', array_merge(request()->query(), ['category'=>$cat->slug])) }}" @if(request('category') == $cat->slug) class="active" @endif>{{ $cat->name }}</a></li>
        @endforeach
      </ul>
    </aside>

    <section class="products">
      <div class="products-list">
        @foreach($products as $product)
          <div class="product-card">
            <a href="{{ route('product.show', $product->slug) }}">
              <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('assets/images/placeholder.png') }}" alt="{{ $product->name }}">
              <h3>{{ $product->name }}</h3>
            </a>
            <p class="price">Rs. {{ number_format($product->price,2) }}</p>

            <form action="{{ route('cart.add') }}" method="POST">
              @csrf
              <input type="hidden" name="product_id" value="{{ $product->id }}">
              <button type="submit">Add to cart</button>
            </form>
          </div>
        @endforeach
      </div>

      <div class="pagination">
        {{ $products->links() }}
      </div>
    </section>
  </div>
@endsection
